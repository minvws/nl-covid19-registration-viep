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
        /** @var Collection $hpkCodes */
        $hpkCodes = collect($this->hpkCodeService->getHpkCodes());

        /** @var Collection $succeeded */
        $succeeded = collect([]);
        /** @var Collection $failed */
        $failed = collect([]);
        foreach ($request->get('hpk_codes') as $postedHpkCode) {
            if (data_get($postedHpkCode, 'checked', false)) {
                $hpkCode = $hpkCodes->where('lot_number', data_get($postedHpkCode, 'lot_number'))
                    ->where('hpk_code', data_get($postedHpkCode, 'hpk_code'))->first();

                $result = $this->apiService->createVaccineBatch($hpkCode);
                if ($result) {
                    $succeeded->push($hpkCode);
                } else {
                    $failed->push($hpkCode);
                }
            }
        }

        if ($request->ajax()) {
            return response()->json(['succeeded' => $succeeded, 'failed' => $failed]);
        } else {
            if ($succeeded->count()) {
                Session::flash('message', __('New vaccine batch(es) created'));
            }
            if ($failed->count()) {
                Session::flash('message', __('Error creating vaccine batch(es)'));
                Session::flash('class', 'error');
            }
            if ($succeeded->count() && $failed->count()) {
                Session::flash(
                    'message',
                    __('Succeeded: :succeededCount vaccine batch(es). Failed: :failedCount vaccine batch(es).', [
                        'succeededCount' => $succeeded->count(),
                        'failedCount'    => $failed->count(),
                    ])
                );
                Session::flash('class', 'warning');
            }
            return back();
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
