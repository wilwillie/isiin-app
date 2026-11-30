<?php

$s3Options = [
    'driver' => 's3',
    'key' => env('SUPABASE_S3_ACCESS_KEY'),
    'secret' => env('SUPABASE_S3_SECRET_KEY'),
    'region' => env('AWS_DEFAULT_REGION', 'auto'),
    'endpoint' => env('AWS_ENDPOINT'),
    'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', true),
    'throw' => true,
    'report' => false,
];

return [
    'default' => env('FILESYSTEM_DISK', 'local'),

    'disks' => [
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => env('PUBLIC_FILESYSTEM_DRIVER', 'local') === 's3'
            ? array_merge($s3Options, [
                'bucket' => env('AWS_BUCKET'),
                'url' => env('AWS_URL'),
            ])
            : [
                'driver' => 'local',
                'root' => storage_path('app/public'),
                'url' => env('APP_URL') . '/storage',
                'visibility' => 'public',
                'throw' => true,
                'report' => false,
            ],

        'private' => env('PRIVATE_FILESYSTEM_DRIVER', 'local') === 's3'
            ? array_merge($s3Options, [
                'bucket' => env('AWS_PRIVATE_BUCKET'),
            ])
            : [
                'driver' => 'local',
                'root' => storage_path('app/private'),
                'throw' => true,
                'report' => false,
            ],
    ],

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],
];
