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

    'school' => [
        'base_url' => env('SCHOOL_API_BASE_URL'),
        'token' => env('SCHOOL_API_TOKEN'),
        'sync_enabled' => env('SCHOOL_SYNC_ENABLED', false),
        'batch_size' => (int) env('SCHOOL_SYNC_BATCH_SIZE', 200),
        'timeout' => (int) env('SCHOOL_API_TIMEOUT', 10),
    ],

    'dapodik' => [
        'host' => env('DAPODIK_HOST', '127.0.0.1'),
        'port' => env('DAPODIK_PORT', '5774'),
        'token' => env('DAPODIK_API_TOKEN', ''),
        'npsn' => env('DAPODIK_API_NPSN', ''),
        'default_password' => env('DAPODIK_DEFAULT_PASSWORD', '123123'),
    ],

];
