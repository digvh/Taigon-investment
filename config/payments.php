<?php

return [
    'currency' => env('PAYMENT_CURRENCY', 'TZS'),

    'default_gateway' => env('PAYMENT_GATEWAY', 'unconfigured'),

    'cod' => [
        'enabled' => filter_var(env('PAYMENT_COD_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'max_amount' => env('PAYMENT_COD_MAX_AMOUNT', 2000000),
    ],

    'bank_transfer' => [
        'bank_name' => env('PAYMENT_BANK_NAME', ''),
        'account_name' => env('PAYMENT_BANK_ACCOUNT_NAME', 'Taigon Investments'),
        'account_number' => env('PAYMENT_BANK_ACCOUNT_NUMBER', ''),
        'branch' => env('PAYMENT_BANK_BRANCH', 'Arusha'),
    ],

    'providers' => [
        'azampay' => [
            'app_name' => env('AZAMPAY_APP_NAME'),
            'client_id' => env('AZAMPAY_CLIENT_ID'),
            'client_secret' => env('AZAMPAY_CLIENT_SECRET'),
            'api_key' => env('AZAMPAY_API_KEY'),
            'webhook_secret' => env('AZAMPAY_WEBHOOK_SECRET'),
            'sandbox' => filter_var(env('AZAMPAY_SANDBOX', true), FILTER_VALIDATE_BOOLEAN),
        ],
        'selcom' => [
            'vendor_id' => env('SELCOM_VENDOR_ID'),
            'api_key' => env('SELCOM_API_KEY'),
            'api_secret' => env('SELCOM_API_SECRET'),
            'webhook_secret' => env('SELCOM_WEBHOOK_SECRET'),
        ],
        'pesapal' => [
            'consumer_key' => env('PESAPAL_CONSUMER_KEY'),
            'consumer_secret' => env('PESAPAL_CONSUMER_SECRET'),
            'webhook_secret' => env('PESAPAL_WEBHOOK_SECRET'),
        ],
        'mobile_money' => [
            'webhook_secret' => env('PAYMENT_WEBHOOK_SECRET'),
        ],
        'card' => [
            'webhook_secret' => env('PAYMENT_WEBHOOK_SECRET'),
        ],
    ],
];
