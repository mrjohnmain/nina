<?php

/*
|--------------------------------------------------------------------------
| Defaults for settings a site has not defined
|--------------------------------------------------------------------------
| Laravel supplies everything else. Each setting is added only when the site's
| configuration does not already define it.
*/
return [
    'auth' => [
        'providers.users.model' => class_exists(\App\User::class) ? \App\User::class : \MrJohnMain\Nina\Models\User::class,
        'passwords.users.table' => 'password_reset_tokens',
    ],
    'cache' => [
        'default' => env('CACHE_STORE', env('CACHE_DRIVER', 'file')),
    ],
    'database' => [
        'default' => env('DB_CONNECTION', 'mysql'),
    ],
    'feed' => [
        'feeds' => [],
    ],
    'mail' => [
        'default' => env('MAIL_MAILER', env('MAIL_DRIVER', 'log')),
    ],
    'queue' => [
        'default' => env('QUEUE_CONNECTION', 'sync'),

        'cache' => env('QUEUE_CONNECTION_CACHE', 'sync'),
        'notification' => env('QUEUE_CONNECTION_NOTIFICATION', 'sync'),
        'render' => env('QUEUE_CONNECTION_RENDER', 'sync'),

        'queues' => [
            'cache' => env('SQS_QUEUE_CACHE', 'cache'),
            'notification' => env('SQS_QUEUE_NOTIFICATION', 'notifications'),
            'render' => env('SQS_QUEUE_RENDER', 'render'),
        ],

        'connections.background' => [
            'driver' => 'database',
            'table' => 'jobs',
            'queue' => 'background',
            'retry_after' => 360,
        ],
    ],
    'session' => [
        'driver' => env('SESSION_DRIVER', 'file'),
    ],
];
