<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\Kvk\KvkClient;
use App\Services\Kvk\KvkClientInterface;
use App\Services\Kvk\KvkClientMock;
use GuzzleHttp\Client;
use Illuminate\Support\ServiceProvider;

class KvkServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        $this->app->singleton(KvkClientInterface::class, function () {
            if (config('kvk.mock') === true) {
                return new KvkClientMock();
            }

            $options = [
                'base_uri' => config('kvk.endpoint'),
                'headers' => [
                    'apikey' => config('kvk.apikey'),
                ],
                'verify' => config('kvk.cert'),
            ];

            return new KvkClient(new Client($options));
        });
    }
}
