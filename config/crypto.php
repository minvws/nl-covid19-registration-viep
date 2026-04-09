<?php

declare(strict_types=1);

return [
    // 32 byte cryptographically random key used for at-rest encryption of fields in the database
    // (not send to other systems)
    'database_at_rest_key' => base64_decode((string) env('DATABASE_AT_REST_KEY', '')),

    'account_request' => [
        'cert_path' => env('ACCOUNT_REQUEST_CERT_PATH', ''),
        'key_path' => env('ACCOUNT_REQUEST_KEY_PATH', ''),
    ],

    'sealbox' => [
        'private_key' => env('CMS_SEAL_PRIVKEY'),
        'recipient_public_key' => env('CMS_SEAL_RECIPIENT_PUBKEY'),
    ],
];
