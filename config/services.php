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

    /*
    |--------------------------------------------------------------------------
    | Authorize.Net
    |--------------------------------------------------------------------------
    |
    | Production only — there is no sandbox path in this build. Read through
    | config() rather than env() directly so the values survive
    | `php artisan config:cache`, where env() returns null.
    |
    */
    'authorize_net' => [
        'environment'               => env('AUTHORIZE_NET_ENV', 'production'),
        'api_login_id'              => env('AUTHORIZE_NET_API_LOGIN_ID'),
        'transaction_key'           => env('AUTHORIZE_NET_TRANSACTION_KEY'),
        'client_key'                => env('AUTHORIZE_NET_PUBLIC_CLIENT_KEY'),
        'signature_key'             => env('AUTHORIZE_NET_SIGNATURE_KEY'),
        'webhook_enforce_signature' => filter_var(
            env('AUTHORIZE_NET_WEBHOOK_ENFORCE_SIGNATURE', true),
            FILTER_VALIDATE_BOOLEAN
        ),
    ],

];
