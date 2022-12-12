<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\HpkCodeService;
use GuzzleHttp\Client;
use Illuminate\Support\ServiceProvider;

class HpkCodeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Nothing to register
    }

    public function boot(): void
    {
        $this->app->singleton(HpkCodeService::class, function () {
            $client = new Client([
                'base_uri' => config('hpk-code.url'),
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
            ]);

            return new HpkCodeService($client);
        });
    }
}
