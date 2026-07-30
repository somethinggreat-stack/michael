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
    /*
    |--------------------------------------------------------------------------
    | DisputeFox / DisputeSuite web form
    |--------------------------------------------------------------------------
    |
    | The consultation form on /contact is our own branded markup posting to
    | our own route. The server then forwards the submission to DisputeFox so
    | the lead still lands in the CRM. These identifiers come from the
    | "Option #3 - Custom Install" snippet in the DisputeFox portal; if the
    | form is regenerated there, update tab_info_id and agreement_ids.
    |
    */
    'disputefox' => [
        'enabled'       => filter_var(env('DISPUTEFOX_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'url'           => env('DISPUTEFOX_URL', 'https://www.disputeprocess.com/CustumFieldController'),
        'company_id'    => env('DISPUTEFOX_COMPANY_ID', '9498'),
        'tab_info_id'   => env('DISPUTEFOX_TAB_INFO_ID', '30198'),
        'agreement_ids' => env('DISPUTEFOX_AGREEMENT_IDS', '14405'),

        // Pipeline defaults copied from the generated snippet.
        'workflow_statusid' => env('DISPUTEFOX_WORKFLOW_STATUS', '30'),
        'folder_statusid'   => env('DISPUTEFOX_FOLDER_STATUS', '5'),
        'cust_type'         => env('DISPUTEFOX_CUST_TYPE', '1'),
        'portal_access'     => env('DISPUTEFOX_PORTAL_ACCESS', '1'),
    ],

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
