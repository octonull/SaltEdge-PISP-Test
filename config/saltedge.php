<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Salt Edge API Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL for Salt Edge v6 API.
    |
    */
    'api_url' => env('SALTEDGE_API_URL', 'https://www.saltedge.com/api/v6'),

    /*
    |--------------------------------------------------------------------------
    | Application Credentials
    |--------------------------------------------------------------------------
    |
    | Your Salt Edge application ID and secret for authentication.
    |
    */
    'app_id' => env('SALTEDGE_APP_ID'),
    'secret' => env('SALTEDGE_SECRET'),

    /*
    |--------------------------------------------------------------------------
    | Private Key Path
    |--------------------------------------------------------------------------
    |
    | Path to your private key file for request signing (LIVE mode).
    |
    */
    'private_key_path' => env('SALTEDGE_PRIVATE_KEY_PATH', storage_path('saltedge_private.pem')),

    /*
    |--------------------------------------------------------------------------
    | Public Key Path
    |--------------------------------------------------------------------------
    |
    | Path to Salt Edge public key v6.0 for callback verification.
    |
    */
    'public_key_path' => env('SALTEDGE_PUBLIC_KEY_PATH', storage_path('saltedge_public.pem')),

    /*
    |--------------------------------------------------------------------------
    | Signature Expiration
    |--------------------------------------------------------------------------
    |
    | Request signature expiration time in seconds.
    |
    */
    'signature_expires_in' => env('SALTEDGE_SIGNATURE_EXPIRES_IN', 60),

    /*
    |--------------------------------------------------------------------------
    | Return URL
    |--------------------------------------------------------------------------
    |
    | URL where users are redirected after completing payment in widget.
    |
    */
    'return_url' => env('SALTEDGE_RETURN_URL', env('APP_URL').'/payments/return'),
];
