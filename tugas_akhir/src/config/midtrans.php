<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Configuration
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for Midtrans payment gateway.
    | You can find your API key and other credentials in your Midtrans account.
    |
    */

    'server_key' => env('MIDTRANS_SERVER_KEY', 'Mid-server-EhA_rytB-BsoqlTDDmN9pb6j'),
    'client_key' => env('MIDTRANS_CLIENT_KEY', 'Mid-client-KcJfiiJe677QlK7G'),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds' => env('MIDTRANS_IS_3DS', true),
];