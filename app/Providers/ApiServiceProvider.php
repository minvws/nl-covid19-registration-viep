<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\Api\ApiService;
use App\Services\Api\ApiServiceInterface;
use App\Services\Api\MockService;
use GuzzleHttp\Client;
use Illuminate\Support\ServiceProvider;

class ApiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ApiServiceInterface::class, function () {
            $fakeH4 = env('FAKE_H4', false);

            if ($fakeH4) {
                return new MockService();
            } else {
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
            }
        });
    }
}
