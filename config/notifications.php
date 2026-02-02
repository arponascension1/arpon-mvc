<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Notification Channel
    |--------------------------------------------------------------------------
    |
    | This option defines the default notification channel that will be used
    | to send notifications when no specific channel is provided.
    |
    | Supported: "database", "mail"
    |
    */

    'default' => env('NOTIFICATION_CHANNEL', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Notification Channels
    |--------------------------------------------------------------------------
    |
    | Here you may configure the notification channels available to your
    | application. Out of the box, Arpon supports "database" and "mail"
    | notification channels.
    |
    */

    'channels' => [

        'database' => [
            'table' => 'notifications',
        ],

        'mail' => [
            'from' => [
                'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
                'name' => env('MAIL_FROM_NAME', 'Example'),
            ],
        ],

    ],

];
