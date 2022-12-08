<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\PdfService;
use Illuminate\Support\ServiceProvider;

class PdfServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Nothing to register
    }

    public function boot(): void
    {
        $this->app->singleton(PdfService::class, function () {
            return new PdfService();
        });
    }
}
