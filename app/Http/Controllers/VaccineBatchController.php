<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\ApiService;
use App\Services\HpkCodeService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class VaccineBatchController extends BaseController
{
    protected ApiService $apiService;
    protected HpkCodeService $hpkCodeService;

    public function __construct(
        ApiService $apiService,
        HpkCodeService $hpkCodeService,
    ) {
        $this->apiService = $apiService;
        $this->hpkCodeService = $hpkCodeService;
    }

    /**
     * @param Request $request
     *
     * @return Application|Factory|View
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \JsonException
     */
    public function overview(Request $request)
    {
        $vaccineBatches = collect($this->apiService->getVaccineBatches());
        $hpkCodes = collect($this->hpkCodeService->getHpkCodes());

        /** @var Collection $hpkCodes */
        $hpkCodes = $hpkCodes->map(function ($hpkCode) use ($vaccineBatches) {
            $hpkCode = (object)$hpkCode;

            $vaccineBatch = $vaccineBatches->where('lot_number', $hpkCode->lot_number)
                ->where('hpk_code', $hpkCode->hpk_code)->first();
            $hpkCode->is_synchronised = $vaccineBatch ? true : false;

            return $hpkCode;
        });

        /** @var string|null $filter */
        $filter = $request->get('filter');
        if (!is_null($filter)) {
            $hpkCodes = $this->addSearchFilter($hpkCodes, $filter);
        }

        $pagelength = $request->get('pagelength', 50);
        $hpkCodes = $hpkCodes->sortBy('is_synchronised')->paginate((int)$pagelength);

        return view('vaccine-batches.overview')
            ->with([
                'hpkCodes' => $hpkCodes,
            ]);
    }

    /**
     * @param Request $request
     *
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \JsonException
     */
    public function create(Request $request)
    {
        $hpkCodes = collect($this->hpkCodeService->getHpkCodes());

        $hpkCode = $hpkCodes->where('lot_number', $request->get('lot_number'))
            ->where('hpk_code', $request->get('hpk_code'))->first();

        $result = $this->apiService->createVaccineBatch($hpkCode);

        if ($request->ajax()) {
            if ($result) {
                return response()->json(['message' => __('New vaccine batch created')]);
            } else {
                return response()->json(['message' => __('Error creating vaccine batch')], 400);
            }
        } else {
            if ($result) {
                Session::flash('message', __('New vaccine batch created'));
                return back();
            } else {
                Session::flash('message', __('Error creating vaccine batch'));
                Session::flash('class', 'error');
                return back();
            }
        }
    }

    /**
     * @param Collection $collection
     * @param string     $filter
     *
     * @return Collection
     */
    public function addSearchFilter(Collection $collection, string $filter): Collection
    {
        return $collection
            ->filter(function ($value) use ($filter) {
                if (stripos($value->lot_number, $filter) !== false) {
                    return $value;
                }
                if (stripos($value->hpk_code, $filter) !== false) {
                    return $value;
                }
                if (stripos($value->product_name, $filter) !== false) {
                    return $value;
                }
                return false;
            });
    }
}
