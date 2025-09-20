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
    | Service-Based Architecture Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the Service-Based Architecture implementation.
    |
    */

    'service_based' => [
        'gateway' => [
            'timeout' => env('SERVICE_GATEWAY_TIMEOUT', 30),
            'retry_attempts' => env('SERVICE_GATEWAY_RETRY_ATTEMPTS', 3),
        ],
        
        'services' => [
            'book-service' => [
                'enabled' => env('BOOK_SERVICE_ENABLED', true),
                'version' => '2.0.0',
            ],
            // 将来的に他のサービスを追加
        ],
        
        'registry' => [
            'cache_enabled' => env('SERVICE_REGISTRY_CACHE_ENABLED', false),
            'cache_ttl' => env('SERVICE_REGISTRY_CACHE_TTL', 3600),
        ],
    ],

];