<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_CLIENT_REDIRECT'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Gateways
    |--------------------------------------------------------------------------
    */

    'duitku' => [
        'api_key'       => env('DUITKU_APIKEY'),
        'merchant_id'   => env('DUITKU_MERCHANTID'),
        'callback'      => env('DUITKU_CALLBACK'),
        'sandbox_mode'  => env('DUITKU_SANDBOX_MODE'),
    ],

    'ipaymu' => [
        'va'            => env('IPAYMU_VA'),
        'api_key'       => env('IPAYMU_APIKEY'),
        'is_production' => env('IPAYMU_ISPRODUCTION'),
        'callback'      => env('IPAYMU_CALLBACK'),
    ],

    'tripay' => [
        'private_key'   => env('TRIPAY_PRIVATEKEY'),
        'api_key'       => env('TRIPAY_APIKEY'),
        'merchant_code' => env('TRIPAY_KODEMERCHANT'),
        'is_production' => env('TRIPAY_ISPRODUCTION'),
        'callback'      => env('TRIPAY_CALLBACK'),
    ],

    'monitoring' => [
        'token' => env('MONITORING_API_TOKEN', 'utbk_mon_sec_99a8b7c6d5e4f321'),
    ],

    'aitraining' => [
        'api_key' => env('API_KEY_AI_TRAINING'),
    ],

];

