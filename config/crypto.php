<?php

declare(strict_types=1);

return [
    // 32 byte cryptographically random key used for at-rest encryption of fields in the database
    // (not send to other systems)
    'local_key' => base64_decode(env('LOCAL_KEY', '')),

    'account_request' => [
        'cert_path' => env('ACCOUNT_REQUEST_CERT_PATH', ''),
        'key_path' => env('ACCOUNT_REQUEST_KEY_PATH', ''),
    ],
];
