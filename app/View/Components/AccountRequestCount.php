<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Services\Api\ApiServiceInterface;
use Illuminate\View\Component;

class AccountRequestCount extends Component
{
    protected ApiServiceInterface $apiService;

    public function __construct(ApiServiceInterface $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * @return string
     * @throws \JsonException
     */
    public function render()
    {
        // Ugh, this is a bit of a hack. We need to fetch the jobs to get the count,
        // but we don't need the jobs. At least the API result is cached.
        $jobs = $this->apiService->fetchAccountJobs();

        return strval(count($jobs));
    }
}
