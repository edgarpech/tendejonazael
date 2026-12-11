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

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    // Traducción automática del contenido a inglés (php artisan content:translate).
    'minimax' => [
        'key' => env('MINIMAX_API_KEY'),
        'base_url' => env('MINIMAX_BASE_URL', 'https://api.minimax.io/v1'),
        'model' => env('MINIMAX_MODEL', 'MiniMax-M3'),
    ],

    // API para automatizaciones (n8n): token Bearer. Genera uno con: php -r "echo bin2hex(random_bytes(32));"
    'n8n' => [
        'token' => env('N8N_API_TOKEN'),
    ],

    // Token de la PC del punto de venta que manda existencias y cambios de Eleventa (solo esa ruta).
    'eleventa' => [
        'token' => env('ELEVENTA_SYNC_TOKEN'),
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

];
