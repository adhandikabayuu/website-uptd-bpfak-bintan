<?php

return [
    'default' => env('FILESYSTEM_DISK', 'local'),

    'disks' => [
        'local' => ['driver' => 'local', 'root' => storage_path('app/private'), 'throw' => false],

        // Unggahan publik disimpan langsung di public/uploads (tanpa symlink, aman untuk WAMP).
        'uploads' => ['driver' => 'local', 'root' => public_path('uploads'), 'visibility' => 'public', 'throw' => true],
    ],
];
