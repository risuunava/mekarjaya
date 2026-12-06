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

    // Menyimpan kredensial awal seeder admin yang dibaca dari environment variable tanpa menulis password di kode
    'admin_seed' => [
        // Nama lengkap akun admin desa bawaan
        'name' => env('ADMIN_SEED_NAME', 'Admin Desa Mekarjaya'),
        // Alamat email untuk masuk ke panel admin
        'email' => env('ADMIN_SEED_EMAIL', 'admin@mekarjaya.desa.id'),
        // Password awal admin dari .env (kosongkan di kode demi keamanan)
        'password' => env('ADMIN_SEED_PASSWORD'),
    ],

];
