<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\ApiService;
use GuzzleHttp\Client;
use Illuminate\Support\ServiceProvider;

class ApiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Nothing to register
    }

    public function boot(): void
    {
        $this->app->singleton(ApiService::class, function () {
            $client = new Client([
                'base_uri' => config('api.url'),
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ],
                'verify' => config('api.verify'),
                'cert' => config('api.cert'),
                'ssl_key' => config('api.ssl_key'),
            ]);

            return new ApiService($client);
        });
    }
}
