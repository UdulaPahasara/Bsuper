<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'directpay' => [
        'merchant_id' => env('DIRECTPAY_MERCHANT_ID'),
        'api_key' => env('DIRECTPAY_API_KEY'),
        'webhook_secret' => env('DIRECTPAY_WEBHOOK_SECRET'),
        'sandbox_mode' => filter_var(env('DIRECTPAY_SANDBOX_MODE', true), FILTER_VALIDATE_BOOLEAN),
        'allow_unsigned_local' => filter_var(env('DIRECTPAY_ALLOW_UNSIGNED_LOCAL', false), FILTER_VALIDATE_BOOLEAN),
    ],

];
