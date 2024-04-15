<?php

declare(strict_types=1);

return [
    'brba_screening_enabled' => env('FEAT_BRBA_SCREENING_ENABLED') ?? true,
    'brba_requests_enabled' => env('FEAT_BRBA_REQUESTS_ENABLED') ?? true,
    'amp_upload_enabled' => env('FEAT_AMP_UPLOAD') ?? true,
];
