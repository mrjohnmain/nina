<?php

/*
|--------------------------------------------------------------------------
| Defaults for a site with no config file of its own
|--------------------------------------------------------------------------
| Laravel supplies everything else. Each of these is only used if the site has
| no file of that name, so a site's own file always wins outright.
*/
return [
    'auth' => [
        'providers.users.model' => class_exists(\App\User::class) ? \App\User::class : \MrJohnMain\Nina\Models\User::class,
        'passwords.users.table' => 'password_resets',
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
        'connections.background' => ['driver' => 'database', 'table' => 'jobs', 'queue' => 'background', 'retry_after' => 360],
    ],
    'session' => [
        'driver' => env('SESSION_DRIVER', 'file'),
    ],
];
