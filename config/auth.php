<?php

use App\Models\Admin;
use App\Models\Penyewa;
use App\Models\User;

return [

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
<<<<<<< HEAD

        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],

        'penyewa' => [
            'driver' => 'session',
            'provider' => 'penyewas',
        ],
    ],
=======
>>>>>>> main

        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],

        'penyewa' => [
            'driver' => 'session',
            'provider' => 'penyewas',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', App\Models\User::class),
        ],

        'admins' => [
            'driver' => 'eloquent',
<<<<<<< HEAD
            'model' => App\Models\Admin::class,
        ],

        'penyewas' => [
            'driver' => 'eloquent',
            'model' => App\Models\Penyewa::class,
        ],
    ],
=======
            'model' => Admin::class,
        ],
>>>>>>> main

        'penyewas' => [
            'driver' => 'eloquent',
            'model' => Penyewa::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];