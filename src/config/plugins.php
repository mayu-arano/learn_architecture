<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Plugin Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for the Micro Kernel plugin system.
    | You can enable/disable plugins and configure their settings here.
    |
    */

    'enabled_plugins' => [
        'book' => true,
        // Add more plugins here as they are developed
    ],

    'plugin_paths' => [
        'LibraSys\\Plugins\\' => base_path('LibraSys/Plugins/'),
    ],

    'auto_discovery' => true,

    'plugin_cache' => [
        'enabled' => env('PLUGIN_CACHE_ENABLED', false),
        'ttl' => env('PLUGIN_CACHE_TTL', 3600),
    ],
];

