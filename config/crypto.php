<?php

declare(strict_types=1);

return [
    // 32 byte cryptographically random key used for at-rest encryption of fields in the database
    // (not send to other systems)
    'local_key' => base64_decode(env('LOCAL_KEY', '')),
];
