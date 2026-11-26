<?php

namespace App\Services\OrangeMoney;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Orange Money Burkina "API Connect":
 *  - POST /auth/v2                       OAuth 2.0 client credentials → Bearer token
 *  - POST /gate/v1/api/payment/otp       debit the customer with the OTP they generated
 *  - POST /gate/v1/api/payment/enquiry   status of a transaction (by our externalId)
 *
 * The OTP and every credential are sent to Orange only: they are never stored,
 * logged, nor kept in the saved response payload.
 */
class OrangeMoneyClient
{
    private const TOKEN_CACHE_KEY = 'orange_money.access_token';

    private const COUNTRY_CODE = '226';

    // Response fields are not documented yet: look for the usual names.
    private const STATUS_KEYS = ['status', 'transactionStatus', 'data.status', 'data.transactionStatus', 'result.status'];
    private const REFERENCE_KEYS = ['referenceId', 'data.referenceId', 'transactionId', 'data.transactionId', 'reference', 'data.reference'];
    private const CODE_KEYS = ['code', 'errorCode', 'statusCode', 'data.code', 'error.code'];
    private const MESSAGE_KEYS = ['message', 'statusMessage', 'errorMessage', 'description', 'data.message', 'error.message', 'error_description'];

    public function __construct(private readonly array $config) {}

    public static function fromConfig(): self
    {
        return new self(config('services.orange_money'));
    }

    public function isConfigured(): bool
    {
        foreach (['base_url', 'client_id', 'client_secret', 'api_key', 'api_key_header', 'organization_id', 'merchant_msisdn', 'api_username', 'api_password'] as $key) {
            if (blank($this->config[$key] ?? null)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Debit the customer. A timeout or a server error gives a PENDING result:
     * the debit may have happened, so it must be confirmed with enquire().
     */
    public function pay(Payment $payment, string $otp, string $description): OrangeMoneyResult
    {
        try {
            $response = $this->authorizedPost('/gate/v1/api/payment/otp', [
                'organizationId' => (string) $this->config['organization_id'],
                'externalId' => $payment->transaction_id,
                'amount' => $payment->amount,
                'phoneNumber' => $this->msisdn($payment->payer_phone),
                'merchantMsisdn' => $this->msisdn((string) $this->config['merchant_msisdn']),
                'otpCode' => $otp,
                'description' => $description,
                'apiUsername' => (string) $this->config['api_username'],
                'apiPassword' => (string) $this->config['api_password'],
            ]);
        } catch (ConnectionException $e) {
            Log::warning('Orange Money payment: no response', ['payment' => $payment->id, 'error' => $e->getMessage()]);

            return new OrangeMoneyResult(PaymentStatus::PENDING, code: 'NO_RESPONSE');
        }

        return $this->toResult($response, $payment, 'payment');
    }

    public function enquire(Payment $payment): OrangeMoneyResult
    {
        $body = array_filter([
            'externalReferenceId' => $payment->transaction_id,
            'referenceId' => $payment->provider_reference,
        ]);

        try {
            $response = $this->authorizedPost('/gate/v1/api/payment/enquiry', $body);
        } catch (ConnectionException $e) {
            Log::warning('Orange Money enquiry: no response', ['payment' => $payment->id, 'error' => $e->getMessage()]);

            return new OrangeMoneyResult(PaymentStatus::PENDING, code: 'NO_RESPONSE');
        }

        // During an enquiry, an error answer doesn't prove the debit failed: stay pending.
        if (! $response->successful()) {
            $this->logUnexpected($response, $payment, 'enquiry');

            return new OrangeMoneyResult(PaymentStatus::PENDING, code: (string) $response->status(), payload: $this->sanitize($response->json()));
        }

        return $this->toResult($response, $payment, 'enquiry');
    }

    private function toResult(Response $response, Payment $payment, string $operation): OrangeMoneyResult
    {
        $json = $response->json();
        $json = is_array($json) ? $json : null;

        $status = $this->first($json, self::STATUS_KEYS);
        $reference = $this->first($json, self::REFERENCE_KEYS);
        $code = $this->first($json, self::CODE_KEYS) ?? (string) $response->status();
        $message = $this->first($json, self::MESSAGE_KEYS);
        $payload = $this->sanitize($json);

        if ($response->successful()) {
            $normalized = strtoupper(trim((string) $status));

            $mapped = match (true) {
                $normalized !== '' && in_array($normalized, $this->statuses('success_statuses'), true) => PaymentStatus::SUCCESS,
                $normalized !== '' && in_array($normalized, $this->statuses('failed_statuses'), true) => PaymentStatus::FAILED,
                default => PaymentStatus::PENDING,
            };

            if ($mapped === PaymentStatus::PENDING) {
                // Unknown or "in progress" status: keep the raw answer to adjust the mapping.
                $this->logUnexpected($response, $payment, $operation);
            }

            return new OrangeMoneyResult($mapped, $reference, $code, $message, $payload);
        }

        $this->logUnexpected($response, $payment, $operation);

        // 5xx: the platform may have processed the debit, the outcome is unknown.
        if ($response->serverError()) {
            return new OrangeMoneyResult(PaymentStatus::PENDING, $reference, $code, $message, $payload);
        }

        // 4xx: the transaction was refused (wrong OTP, insufficient balance, bad credentials…).
        return new OrangeMoneyResult(PaymentStatus::FAILED, $reference, $code, $message, $payload);
    }

    /**
     * POST JSON with the Bearer token; on 401 the cached token is renewed once.
     */
    private function authorizedPost(string $path, array $body): Response
    {
        $response = $this->request()->withToken($this->token())->post($path, $body);

        if ($response->status() === 401) {
            Cache::forget(self::TOKEN_CACHE_KEY);
            $response = $this->request()->withToken($this->token())->post($path, $body);
        }

        return $response;
    }

    private function token(): string
    {
        return Cache::get(self::TOKEN_CACHE_KEY) ?? $this->requestToken();
    }

    private function requestToken(): string
    {
        $response = $this->request()->asForm()->post('/auth/v2', [
            'client_id' => (string) $this->config['client_id'],
            'client_secret' => (string) $this->config['client_secret'],
        ]);

        $token = $response->json('access_token');

        if (! $response->successful() || ! is_string($token) || $token === '') {
            Log::error('Orange Money: unable to get an access token', ['status' => $response->status()]);

            throw new RuntimeException('Orange Money authentication failed (HTTP ' . $response->status() . ').');
        }

        // Renew a little before expiry so a token never expires mid-request.
        $ttl = max(60, (int) $response->json('expires_in', 3600) - 120);
        Cache::put(self::TOKEN_CACHE_KEY, $token, $ttl);

        return $token;
    }

    private function request(): PendingRequest
    {
        $request = Http::baseUrl(rtrim((string) $this->config['base_url'], '/'))
            ->timeout($this->config['timeout'] ?? 45)
            ->acceptJson();

        if (filled($this->config['api_key'] ?? null) && filled($this->config['api_key_header'] ?? null)) {
            $request->withHeaders([$this->config['api_key_header'] => $this->config['api_key']]);
        }

        return $request;
    }

    /**
     * Burkina MSISDN as Orange expects it: 226 then the 8-digit number, no "+".
     * Accepts "54132104", "+226 54 13 21 04", "0022654132104" or "22654132104".
     */
    private function msisdn(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        return strlen($digits) === 8 ? self::COUNTRY_CODE . $digits : $digits;
    }

    private function statuses(string $key): array
    {
        return array_map(fn ($s) => strtoupper(trim($s)), $this->config[$key] ?? []);
    }

    private function first(?array $json, array $keys): ?string
    {
        foreach ($keys as $key) {
            $value = data_get($json, $key);
            if (is_scalar($value) && $value !== '') {
                return (string) $value;
            }
        }

        return null;
    }

    /**
     * Drop anything secret-looking before the payload is saved or logged.
     */
    private function sanitize(mixed $data): ?array
    {
        if (! is_array($data)) {
            return null;
        }

        $clean = [];
        foreach ($data as $key => $value) {
            if (is_string($key) && preg_match('/otp|password|secret|token|api_?key/i', $key)) {
                continue;
            }
            $clean[$key] = is_array($value) ? $this->sanitize($value) : $value;
        }

        return $clean;
    }

    private function logUnexpected(Response $response, Payment $payment, string $operation): void
    {
        Log::warning("Orange Money {$operation}: response to review", [
            'payment' => $payment->id,
            'http_status' => $response->status(),
            'body' => $this->sanitize($response->json()),
        ]);
    }
}
