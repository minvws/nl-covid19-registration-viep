<?php

declare(strict_types=1);

use App\Models\BrbaUser;
use App\Models\User;

return [
    'sites' => [
        BrbaUser::class => env('PDF_SITE_BRBA', ''),
        User::class => env('PDF_SITE_VIEP', ''),
    ]
];
