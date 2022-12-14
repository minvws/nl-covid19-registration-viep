<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\ApiService;
use App\Services\UserService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class BrbaAccountJobController extends BaseController
{
    protected ApiService $apiService;
    protected UserService $userService;

    public function __construct(
        ApiService $apiService,
        UserService $userService
    ) {
        $this->apiService = $apiService;
        $this->userService = $userService;
    }

    /**
     * @return Application|Factory|View
     */
    public function overview()
    {
        $jobs = $this->apiService->fetchAccountJobs();
        $history = $this->apiService->fetchAccountJobsHistory();

        return view('brba.accountjob.overview')
            ->with('jobs', $jobs)
            ->with('history', $history)
        ;
    }

    public function accept(string $jobId): \Illuminate\Http\RedirectResponse
    {
        $job = $this->apiService->fetchAccountJob($jobId);
        switch ($job->job_type ?? '') {
            case 'reset_credentials':
                $this->userService->resetPassword($job->email ?? '', true, true, true);
                break;
            case 'deactivate':
                $this->userService->deactivateUser($job->email ?? '');
                break;
        }

        $user = Auth::user();
        $this->apiService->acceptAccountJob($jobId, $user?->email ?? '');

        return redirect()->route('brba.accountjob.overview');
    }

    public function reject(string $jobId): \Illuminate\Http\RedirectResponse
    {
        $user = Auth::user();
        $this->apiService->rejectAccountJob($jobId, $user?->email ?? '');

        // Basically do nothing with the request, just reject it.

        return redirect()->route('brba.accountjob.overview');
    }
}
