<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'orange_money' => [
        // USSD code the customer dials to generate a payment OTP; {montant} is replaced by the order total.
        'otp_ussd' => env('ORANGE_MONEY_OTP_USSD', '*144*4*6*{montant}#'),

        'base_url' => env('ORANGE_MONEY_BASE_URL', 'https://api-connect.orange.bf'),
        'timeout' => (int) env('ORANGE_MONEY_TIMEOUT', 45),

        // OAuth 2.0 client credentials (POST /auth/v2)
        'client_id' => env('ORANGE_MONEY_CLIENT_ID'),
        'client_secret' => env('ORANGE_MONEY_CLIENT_SECRET'),

        // Project API key, required by Orange on every request (401 "x-api-key manquant" without it).
        'api_key' => env('ORANGE_MONEY_API_KEY'),
        'api_key_header' => env('ORANGE_MONEY_API_KEY_HEADER', 'x-api-key'),

        // Merchant account (body of /gate/v1/api/payment/otp)
        'organization_id' => env('ORANGE_MONEY_ORGANIZATION_ID'),
        'merchant_msisdn' => env('ORANGE_MONEY_MERCHANT_MSISDN'),
        'api_username' => env('ORANGE_MONEY_API_USERNAME'),
        'api_password' => env('ORANGE_MONEY_API_PASSWORD'),

        // The documentation doesn't list the response statuses yet. Only these values
        // (case-insensitive) mark a payment as paid or failed; anything else stays pending
        // and is checked again with the enquiry endpoint.
        'success_statuses' => array_filter(explode(',', env('ORANGE_MONEY_SUCCESS_STATUSES', 'SUCCESS,SUCCESSFUL,SUCCEEDED,COMPLETED,DONE,APPROVED'))),
        'failed_statuses' => array_filter(explode(',', env('ORANGE_MONEY_FAILED_STATUSES', 'FAILED,FAILURE,REJECTED,DECLINED,CANCELLED,CANCELED,EXPIRED,ERROR'))),
    ],

];
