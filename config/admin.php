<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin Dashboard Credentials
    |--------------------------------------------------------------------------
    |
    | The dashboard has no public registration — the single operator account is
    | defined here and seeded into the users table on first login.
    |
    | These are read through config() rather than env() directly so they keep
    | working after `php artisan config:cache`, where env() returns null.
    |
    */

    'email'    => env('ADMIN_EMAIL'),
    'name'     => env('ADMIN_NAME', 'Administrator'),
    'password' => env('ADMIN_PASSWORD'),

    /*
    | URL prefix for the dashboard. Changing this changes every admin route.
    */
    'prefix' => env('ADMIN_PREFIX', 'gcb-admin'),

];
