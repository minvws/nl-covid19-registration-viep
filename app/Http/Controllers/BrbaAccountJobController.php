<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\LogEvents\AccountJob;
use App\Models\User;
use App\Services\Api\ApiServiceInterface;
use App\Services\UserService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use MinVWS\Logging\Laravel\Events\Logging\GeneralLogEvent;
use MinVWS\Logging\Laravel\LogService;

class BrbaAccountJobController extends BaseController
{
    protected ApiServiceInterface $apiService;
    protected UserService $userService;
    protected LogService $logService;

    public function __construct(
        ApiServiceInterface $apiService,
        UserService $userService,
        LogService $logService
    ) {
        $this->apiService = $apiService;
        $this->userService = $userService;
        $this->logService = $logService;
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

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log(new AccountJob(
            actor: $loggedInUser,
            target: null,
            data: [
                'accepted' => true,
                'id' => $job?->id,
                'type' => $job?->job_type,
            ],
            piiData: [],
            actionCode: GeneralLogEvent::AC_UPDATE,
            allowedAdminView: false,
            failed: true,
            source: config('app.name')
        ));

        return redirect()->route('brba.accountjob.overview');
    }

    public function reject(string $jobId): \Illuminate\Http\RedirectResponse
    {
        $user = Auth::user();
        $job = $this->apiService->fetchAccountJob($jobId);
        $this->apiService->rejectAccountJob($jobId, $user?->email ?? '');

        // Basically do nothing with the request, just reject it.

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log(new AccountJob(
            actor: $loggedInUser,
            target: null,
            data: [
                'rejected' => true,
                'id' => $job?->id,
                'type' => $job?->job_type,
            ],
            piiData: [],
            actionCode: GeneralLogEvent::AC_UPDATE,
            allowedAdminView: false,
            failed: true,
            source: config('app.name')
        ));

        return redirect()->route('brba.accountjob.overview');
    }
}
