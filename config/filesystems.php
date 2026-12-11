<?php
return [
    'default' => env('FILESYSTEM_DISK', 'public'),
    'disks' => [
        'local' => ['driver' => 'local', 'root' => storage_path('app'), 'throw' => false],
        'public' => ['driver' => 'local', 'root' => storage_path('app/public'), 'url' => '/storage', 'throw' => false],
        'backups' => ['driver' => 'local', 'root' => storage_path('app/backups'), 'throw' => false],
    ],
];
