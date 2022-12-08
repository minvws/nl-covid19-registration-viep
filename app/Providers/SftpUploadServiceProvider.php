<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\SftpUploadService;
use Illuminate\Support\ServiceProvider;
use phpseclib3\Net\SFTP;

class SftpUploadServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Nothing to register
    }

    public function boot(): void
    {
        $this->app->singleton(SftpUploadService::class, function () {
            $client = null;
            if (config('amp.sftp.enabled', false)) {
                $client = new SFTP(config('amp.sftp.host'), config('amp.sftp.port', 22));
            }

            return new SftpUploadService(
                $client,
                config('amp.sftp.username'),
                config('amp.sftp.password'),
                config('amp.sftp.remote_dir', '')
            );
        });
    }
}
