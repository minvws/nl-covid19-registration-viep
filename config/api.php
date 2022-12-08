<?php

declare(strict_types=1);

return [
    // Base URL of the API
    'url' => env('H4_API_URL', ''),

    // Client certificate to use for authentication
    'cert' => env('H4_API_CERT', false),

    // Verify the API's SSL certificate
    'verify' => false,
];
