<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\VaccineBatchRequest;
use App\Models\History;
use App\Services\Api\ApiServiceInterface;
use App\Services\HpkCodeService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class VaccineBatchController extends BaseController
{
    protected ApiServiceInterface $apiService;
    protected HpkCodeService $hpkCodeService;

    public function __construct(
        ApiServiceInterface $apiService,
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
        try {
            /** @var Collection<int, array<string, mixed>> $vaccineBatches */
            $vaccineBatches = collect($this->apiService->getVaccineBatches());
        } catch (\GuzzleHttp\Exception\GuzzleException) {
            /** @var Collection<int, array<string, mixed>> $vaccineBatches */
            $vaccineBatches = collect([]);
            $apiError = true;
        }
        try {
            $hpkCodes = collect($this->hpkCodeService->getHpkCodes());
        } catch (\GuzzleHttp\Exception\GuzzleException) {
            $hpkCodes = collect([]);
            $hpkCodeApiError = true;
        }

        /** @var Collection $hpkCodes */
        $hpkCodes = $hpkCodes->map(function ($hpkCode) use ($vaccineBatches) {
            $hpkCode = (object)$hpkCode;
            $hpkCode->is_synchronised = false;

            $matchingBatches = $vaccineBatches->where('lot_number', $hpkCode->lot_number)
                ->where('hpk_code', $hpkCode->hpk_code);

            if ($matchingBatches->isNotEmpty()) {
                foreach ($matchingBatches as $key => $vaccineBatch) {
                    if (is_array($vaccineBatch)) {
                        $vaccineBatch['is_synchronised'] = true;
                        $vaccineBatches->put($key, $vaccineBatch);

                        $hpkCode->is_synchronised = true;
                    }
                    break; // Only process the first match
                }
            }

            return $hpkCode;
        });

        $vaccineBatches->where('is_synchronised', false)->map(function ($vaccineBatch) use ($hpkCodes) {
            // Vaccine batches present in Frontend DB but not in HPKCode.nl
            $vaccineBatch = (object)$vaccineBatch;

            // Mark them as synchronised because these are manually created vaccineBatches
            $vaccineBatch->is_synchronised = true;

            // Add them to the overview
            $hpkCodes->push($vaccineBatch);
        });

        /** @var string|null $filter */
        $filter = $request->get('filter');
        if (!is_null($filter)) {
            $hpkCodes = $this->addSearchFilter($hpkCodes, $filter);
        }

        $pagelength = $request->get('pagelength', 50);
        $hpkCodes = $hpkCodes->sortBy('is_synchronised')->paginate((int)$pagelength);

        $histories = History::where('historable_type', 'App\Models\VaccineBatch')->get();

        return view('vaccine-batches.overview')
            ->with([
                'hpkCodes' => $hpkCodes,
                'histories' => $histories,
                'apiError' => $apiError ?? false,
                'hpkCodeApiError' => $hpkCodeApiError ?? false,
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
                if ($result === true) {
                    $succeeded->push($hpkCode);

                    $history = History::create([
                        'user_id' => auth()->user()->id ?? null,
                        'action' => 'Vaccine batch ('
                            . data_get($postedHpkCode, 'lot_number') . ','
                            . data_get($postedHpkCode, 'hpk_code') . ') synchronized',
                        'remark' => $request->get('remark')
                    ]);
                    $history->historable_type = 'App\Models\VaccineBatch';
                    $history->save();
                } else {
                    $failed->push($hpkCode);
                }
            }
        }

        if ($request->ajax()) {
            return response()->json(['succeeded' => $succeeded, 'failed' => $failed]);
        }

        if ($succeeded->count() && $failed->count()) {
            return back()->with(
                'message',
                __('Succeeded: :succeededCount vaccine batch(es). Failed: :failedCount vaccine batch(es).', [
                    'succeededCount' => $succeeded->count(),
                    'failedCount'    => $failed->count(),
                ])
            )->with('class', 'warning');
        }
        if ($succeeded->count()) {
            return back()->with('message', __('New vaccine batch(es) created'));
        }
        if ($failed->count()) {
            return back()->with('message', __('Error creating vaccine batch(es)'))->with('class', 'error');
        }
        return back();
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

    /**
     * @param Request $request
     *
     * @return Application|Factory|View|\Illuminate\Http\RedirectResponse
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \JsonException
     *
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     */
    public function importCsv(Request $request)
    {
        if ($request->hasFile('file')) {
            $vaccineBatches = $this->handleFile($request);

            /** @var Collection $succeeded */
            $succeeded = collect([]);
            /** @var Collection $failed */
            $failed = collect([]);

            $apiValidationErrors = [];
            foreach ($vaccineBatches as $lineNumber => $vaccineBatch) {
                try {
                    $result = $this->apiService->createVaccineBatch($vaccineBatch);
                } catch (\GuzzleHttp\Exception\GuzzleException) {
                    $result = false;
                }

                if ($result === true) {
                    $succeeded->push($vaccineBatch);

                    $history = History::create([
                        'user_id' => auth()->user()->id ?? null,
                        'action'  => 'Vaccine batch ('
                            . data_get($vaccineBatch, 'hpk_code') . ','
                            . data_get($vaccineBatch, 'lot_number') . ') created (CSV import)',
                        'remark'  => $request->get('remark')
                    ]);
                    $history->historable_type = 'App\Models\VaccineBatch';
                    $history->save();
                } elseif (is_array($result)) {
                    // Api validation error
                    $apiValidationErrors[$lineNumber] = collect(array($result))->flatten();
                    $failed->push($vaccineBatch);
                } else {
                    $failed->push($vaccineBatch);
                }
            }

            if ($succeeded->count()) {
                session()->flash('message', __('New vaccine batch(es) created'));
            }
            if ($failed->count()) {
                session()->flash('message', __('Error creating vaccine batch(es)'));
                session()->flash('class', 'error');
            }
            if ($succeeded->count() && $failed->count()) {
                session()->flash(
                    'message',
                    __('Succeeded: :succeededCount vaccine batch(es). Failed: :failedCount vaccine batch(es).', [
                        'succeededCount' => $succeeded->count(),
                        'failedCount'    => $failed->count(),
                    ])
                );
                session()->flash('class', 'warning');
            }

            if ($apiValidationErrors) {
                $this->returnWithErrors($apiValidationErrors);
            }
            return back();
        }
        return view('vaccine-batches.import-csv');
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    private function handleFile(Request $request): array
    {
        /** @var resource $csvFile */
        $csvFile = fopen($request->file->getRealPath(), 'r');

        $vaccineBatches = [];
        $validationErrors  = [];
        $lineNumber = 0;
        while (($vaccineBatch = fgetcsv($csvFile, 0, ';')) !== false) {
            // Set the correct keys
            $keyMap = ['hpk_code', 'product_name', 'lot_number', 'entry_date', 'expiration_date'];
            $vaccineBatches[] = $vaccineBatch = array_combine($keyMap, $vaccineBatch);

            $vaccineBatchErrors = \Validator::make(
                $vaccineBatch,
                (new VaccineBatchRequest())->rules(),
                (new VaccineBatchRequest())->messages(),
                (new VaccineBatchRequest())->attributes()
            )->errors();

            if ($vaccineBatchErrors->any()) {
                $validationErrors[$lineNumber] = $vaccineBatchErrors->all();
            }

            $lineNumber++;
        }
        fclose($csvFile);

        if ($validationErrors) {
            $this->returnWithErrors($validationErrors);
        }

        return $vaccineBatches;
    }

    /**
     * @param array $validationErrors
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    private function returnWithErrors(array $validationErrors): \Illuminate\Http\RedirectResponse
    {
        return back()->withErrors($validationErrors, 'importValidation');
    }
}
