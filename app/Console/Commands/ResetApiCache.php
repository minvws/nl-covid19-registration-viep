<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Api\ApiService;
use Illuminate\Console\Command;

class ResetApiCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:api:reset {key}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset the API cache so all elements are synced again';

    protected ApiService $apiService;


    public function __construct(ApiService $apiService)
    {
        parent::__construct();

        $this->apiService = $apiService;
    }


    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->apiService->resetCacheKeys(strval($this->argument('key')));

        $key = $this->argument('key') ?? "all keys";
        if (is_array($key)) {
            $key = "";
        }

        $this->info("Api cache reset for " . $key);

        return 0;
    }
}
