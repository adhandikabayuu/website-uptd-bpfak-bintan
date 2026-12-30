
<?php

return [
    'default' => env('FILESYSTEM_DISK', 'local'),

    'disks' => [
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'throw' => false,
        ],

        'uploads' => [
            'driver' => 'local',
            'root' => storage_path('app/public/uploads'),
            'url' => rtrim(env('APP_URL'), '/') . '/storage/uploads',
            'visibility' => 'public',
            'throw' => true,
        ],
    ],
];
