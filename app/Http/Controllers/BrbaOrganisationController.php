<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\OrganisationEditRequest;
use App\Services\ApiService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class BrbaOrganisationController extends BaseController
{
    protected ApiService $apiService;

    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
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
        if ($this->apiService->createOrganisation($request->get('agb_code'), $request->get('name'))) {
            Session::flash('message', 'Created organisation');
            Session::flash('class', 'confirmation');
        } else {
            Session::flash('message', 'An error occurred while creating organisation');
            Session::flash('class', 'error');
        }

        return redirect()->route('brba.organisation.overview');
    }


    /**
     * @return Application|Factory|View|\Illuminate\Http\RedirectResponse
     */
    public function update(OrganisationEditRequest $request, string $id)
    {
        if ($this->apiService->updateOrganisation($id, $request->get('agb_code'), $request->get('name'))) {
            Session::flash('message', 'Updated organisation');
            Session::flash('class', 'confirmation');
        } else {
            Session::flash('message', 'An error occurred while updating organisation');
            Session::flash('class', 'error');
        }

        return redirect()->route('brba.organisation.overview');
    }
}
