<?php

namespace App\Services\OrangeMoney;

use App\Enums\PaymentStatus;

/**
 * Outcome of an Orange Money call, already mapped to our payment statuses.
 * PENDING means "unknown for now": never treat it as paid or failed.
 */
final class OrangeMoneyResult
{
    public function __construct(
        public readonly PaymentStatus $status,
        public readonly ?string $reference = null,
        public readonly ?string $code = null,
        public readonly ?string $message = null,
        public readonly ?array $payload = null,
    ) {}

    public function isSuccessful(): bool
    {
        return $this->status === PaymentStatus::SUCCESS;
    }

    public function isFailed(): bool
    {
        return $this->status === PaymentStatus::FAILED;
    }

    public function isPending(): bool
    {
        return $this->status === PaymentStatus::PENDING;
    }
}
