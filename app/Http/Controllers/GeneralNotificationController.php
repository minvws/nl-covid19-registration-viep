<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\GeneralNotificationPatchRequest;
use App\Http\Requests\GeneralNotificationRequest;
use App\Http\Requests\MarkNotificationsResolved;
use App\Models\GeneralNotification;
use App\Models\User;
use App\Services\ApiService;
use App\Services\GeneralNotificationService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class GeneralNotificationController
{
    protected GeneralNotificationService $generalNotificationService;
    protected ApiService $apiService;

    public function __construct(GeneralNotificationService $generalNotificationService, ApiService $apiService)
    {
        $this->generalNotificationService = $generalNotificationService;
        $this->apiService = $apiService;
    }

    /**
     * @return Application|Factory|View
     */
    public function overview(Request $request)
    {
        $builder = GeneralNotification::query()->sortable();

        /** @var array|null $filters */
        $filters = $request->get('filters');
        if (!is_null($filters)) {
            $builder = $this->addSearchFilters($builder, $filters);
        }

        // Sort
        $builder->orderByDesc('is_enabled')->orderByDesc('end_date');

        $pagelength = $request->get('pagelength', 50);
        $generalNotifications = $builder->paginate((int)$pagelength);

        return view('general-notifications.overview')
            ->with('generalNotifications', $generalNotifications)
            ;
    }

    /**
     * @return View|Factory
     */
    public function create(): Factory|View
    {
        return view('general-notifications.create')
            ->with([
                'notification' => null,
            ]);
    }

    public function store(GeneralNotificationRequest $request): RedirectResponse
    {
        $generalNotification = GeneralNotification::create($request->validated());
        $this->apiService->createGeneralNotification($generalNotification);

        return redirect()
            ->route('general-notifications.overview')
            ->with('success', __('Notification created.'));
    }

    public function edit(GeneralNotification $notification): Factory|View
    {
        return view('general-notifications.create')
            ->with([
                'notification' => $notification,
                'enabledNotifications' => GeneralNotification::enabled()->get(),
                'disabledNotifications' => GeneralNotification::disabled()->get(),
            ]);
    }

    public function update(GeneralNotificationRequest $request, GeneralNotification $notification): RedirectResponse
    {
        $notification->update($request->validated());
        if ($notification = $notification->fresh()) {
            $this->apiService->updateGeneralNotification($notification);
        }

        return redirect()
            ->route('general-notifications.overview')
            ->with('success', __('Notification updated.'));
    }

    public function patch(GeneralNotificationPatchRequest $request, GeneralNotification $notification): RedirectResponse
    {
        $notification->update($request->validated());
        if ($notification = $notification->fresh()) {
            $this->apiService->updateGeneralNotification($notification);
        }

        return redirect()
            ->route('general-notifications.overview')
            ->with('success', __('Notification updated'));
    }

    public function destroy(GeneralNotification $notification): RedirectResponse
    {
        $this->apiService->deleteGeneralNotification($notification);
        $notification->delete();

        return redirect()
            ->route('general-notifications.overview')
            ->with('success', __('Notification deleted.'));
    }

    public function markRead(MarkNotificationsResolved $request): Response
    {
        /** @var User $user */
        $user = Auth::user();

        $this->generalNotificationService->markReadFromRequest($user, $request);

        return response()->noContent();
    }

    public function addSearchFilters(Builder $builder, array $filters): Builder
    {
        if (data_get($filters, 'keyword')) {
            $wildcardFilter = '%' . strtolower(data_get($filters, 'keyword')) . '%';

            $builder->whereRaw('LOWER(general_notifications.title) LIKE ? ', [ $wildcardFilter ])
                ->orWhereRaw('LOWER(general_notifications.description) LIKE ? ', [ $wildcardFilter ]);
        }

        if (data_get($filters, 'is_enabled') === "1") {
            $builder->where('is_enabled', '=', true);
        }

        if (data_get($filters, 'is_disabled') === "1") {
            $builder->where('is_enabled', '=', false);
        }

        if (data_get($filters, 'is_deleted') === "1") {
            /** @phpstan-ignore-next-line  */
            $builder->withTrashed()->whereNotNull('deleted_at');
        }

        return $builder;
    }
}
