<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Log Channel
    |--------------------------------------------------------------------------
    */

    'default' => env('LOG_CHANNEL', 'single'),

    /*
    |--------------------------------------------------------------------------
    | Log Channels
    |--------------------------------------------------------------------------
    |
    | Supported drivers: "single", "daily"
    |
    */

    'channels' => [

        'single' => [
            'driver' => 'single',
            'path' => storage_path('logs/arpon.log'),
            'level' => env('LOG_LEVEL', 'debug'),
        ],

        'daily' => [
            'driver' => 'daily',
            'path' => storage_path('logs/arpon.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'days' => 14,
        ],

    ],

];
