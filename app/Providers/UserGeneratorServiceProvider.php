<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\AmpService;
use App\Services\CsvService;
use App\Services\Google2FA;
use App\Services\SftpUploadService;
use App\Services\UserGeneratorService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\ServiceProvider;
use Minvws\HorseBattery\HorseBattery;
use MinVWS\Logging\Laravel\LogService;

class UserGeneratorServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Nothing to register
    }

    public function boot(): void
    {
        $this->app->singleton(AmpService::class, function () {
            return new AmpService(
                App::make(SftpUploadService::class),
                App::make(CsvService::class),
                App::make(LogService::class),
                config('amp.code', '')
            );
        });

        $this->app->singleton(UserGeneratorService::class, function () {
            return new UserGeneratorService(
                App::make(HorseBattery::class),
                App::make(Google2FA::class),
                App::make(AmpService::class)
            );
        });
    }
}
