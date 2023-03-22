<?php

declare(strict_types=1);

return [
    'code' => env('AMP_CODE', 'xxxx'),
    'sftp' => [
        'mock' => env('AMP_SFTP_MOCK', false),
        'enabled' => env('AMP_SFTP_ENABLED', false),
        'host' => env('AMP_SFTP_HOST', ''),
        'port' => env('AMP_SFTP_PORT', 22),
        'remote_dir' => env('AMP_SFTP_REMOTE_DIR', ''),
        'username' => env('AMP_SFTP_USERNAME', ''),
        'password' => env('AMP_SFTP_PASSWORD', ''),
    ]
];
