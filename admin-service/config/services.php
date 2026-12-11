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
        'order'       => ['url' => env('ORDER_SERVICE_URL', 'http://127.0.0.1:8002')],
        'reservation' => ['url' => env('RESERVATION_SERVICE_URL', 'http://127.0.0.1:8003')],
        'billing'     => ['url' => env('BILLING_SERVICE_URL', 'http://127.0.0.1:8004')],
        'dashboard'   => ['use_mock' => env('DASHBOARD_USE_MOCK', false)],
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

];
