<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\OrganisationEditRequest;
use App\Models\User;
use App\Services\Api\ApiServiceInterface;
use Auth;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;
use MinVWS\Logging\Laravel\Events\Logging\GeneralLogEvent;
use MinVWS\Logging\Laravel\Events\Logging\OrganisationChangeLogEvent;
use MinVWS\Logging\Laravel\Events\Logging\OrganisationCreatedLogEvent;
use MinVWS\Logging\Laravel\LogService;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class BrbaOrganisationController extends BaseController
{
    protected ApiServiceInterface $apiService;
    protected LogService $logService;

    public function __construct(ApiServiceInterface $apiService, LogService $logService)
    {
        $this->apiService = $apiService;
        $this->logService = $logService;
    }

    /**
     * @return Application|Factory|View
     */
    public function overview(Request $request)
    {
        $page = $request->get('page', 1);
        $pagelength = $request->get('pagelength', 50);

        $items = Collection::make($this->apiService->getOrganisations());
        $organisations = new LengthAwarePaginator(
            $items->forPage($page, $pagelength),
            $items->count(),
            $pagelength,
            $page
        );

        return view('brba.organisation.overview')
            ->with('organisations', $organisations)
        ;
    }

    /**
     * @return Application|Factory|View|\Illuminate\Http\RedirectResponse
     */
    public function edit(string $id)
    {
        $organisation = null;
        foreach ($this->apiService->getOrganisations() as $entry) {
            if ($entry->id === $id) {
                $organisation = $entry;
                break;
            }
        }

        if ($organisation === null) {
            throw new NotFoundHttpException();
        }

        return view('brba.organisation.edit')
            ->with('organisation', $organisation)
        ;
    }

    /**
     * @return Application|Factory|View|\Illuminate\Http\RedirectResponse
     */
    public function new()
    {
        return view('brba.organisation.create');
    }

    /**
     * @return Application|Factory|View|\Illuminate\Http\RedirectResponse
     */
    public function create(OrganisationEditRequest $request)
    {
        $result = true;

        if ($this->apiService->createOrganisation($request->get('agb_code'), $request->get('name'))) {
            Session::flash('message', 'Created organisation');
            Session::flash('class', 'confirmation');
        } else {
            Session::flash('message', 'An error occurred while creating organisation');
            Session::flash('class', 'error');

            $result = false;
        }

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log(new OrganisationCreatedLogEvent(
            actor: $loggedInUser,
            target: null,
            data: [],
            piiData: [
                'name' => $request->get('name'),
                'agb_code' => $request->get('agb_code'),
            ],
            actionCode: GeneralLogEvent::AC_CREATE,
            allowedAdminView: false,
            failed: !$result,
            source: config('app.name')
        ));


        return redirect()->route('brba.organisation.overview');
    }


    /**
     * @return Application|Factory|View|\Illuminate\Http\RedirectResponse
     */
    public function update(OrganisationEditRequest $request, string $id)
    {
        $result = true;
        if ($this->apiService->updateOrganisation($id, $request->get('agb_code'), $request->get('name'))) {
            Session::flash('message', 'Updated organisation');
            Session::flash('class', 'confirmation');
        } else {
            Session::flash('message', 'An error occurred while updating organisation');
            Session::flash('class', 'error');

            $result = false;
        }

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log(new OrganisationChangeLogEvent(
            actor: $loggedInUser,
            target: null,
            data: [
                'organisation_id' => $id,
            ],
            piiData: [
                'name' => $request->get('name'),
                'agb_code' => $request->get('agb_code'),
            ],
            actionCode: GeneralLogEvent::AC_UPDATE,
            allowedAdminView: false,
            failed: !$result,
            source: config('app.name')
        ));

        return redirect()->route('brba.organisation.overview');
    }
}
