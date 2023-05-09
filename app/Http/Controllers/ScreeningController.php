<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\LogEvents\ScreeningFlowEvent;
use App\Models\Screening;
use App\Models\User;
use App\Services\Api\ApiServiceInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use MinVWS\Crypto\Laravel\Exceptions\CryptoException;
use MinVWS\Crypto\Laravel\Factory;
use MinVWS\Logging\Laravel\LogService;

/**
 * @SuppressWarnings(PHPMD.ExcessiveClassComplexity)
 */
class ScreeningController extends BaseController
{
    protected ApiServiceInterface $apiService;
    protected LogService $logService;

    public function __construct(ApiServiceInterface $apiService, LogService $logService)
    {
        $this->apiService = $apiService;
        $this->logService = $logService;
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function overview(Request $request)
    {
        $this->syncScreenings();

        if ($request->get('state') === 'new') {
            $builder = Screening::where('status', Screening::NEW)->sortable();
        } elseif ($request->get('state') === 'first') {
            $builder = Screening::where('status', Screening::FIRST)->sortable();
        } elseif ($request->get('state') === 'second') {
            $builder = Screening::where('status', Screening::SECOND)->sortable();
        } elseif ($request->get('state') === 'approved') {
            $builder = Screening::where('status', Screening::APPROVED)->sortable();
        } elseif ($request->get('state') === 'rejected') {
            $builder = Screening::where('status', Screening::REJECTED)->sortable();
        } elseif ($request->get('state') === 'rescreen') {
            $builder = Screening::where('status', Screening::RESCREEN)->sortable();
        } else {
            $builder = Screening::query()->sortable();
        }

        /** @var string|null $filter */
        $filter = $request->get('filter');
        if (!is_null($filter)) {
            $builder = $this->addSearchFilter($builder, $filter);
        }

        $pagelength = $request->get('pagelength', 50);
        $screenings = $builder->paginate((int)$pagelength);

        $counts = [];
        $counts['new'] = Screening::where('status', Screening::NEW)->count();
        $counts['first'] = Screening::where('status', Screening::FIRST)->count();
        $counts['second'] = Screening::where('status', Screening::SECOND)->count();
        $counts['rejected'] = Screening::where('status', Screening::REJECTED)->count();
        $counts['approved'] = Screening::where('status', Screening::APPROVED)->count();
        $counts['rescreen'] = Screening::where('status', Screening::RESCREEN)->count();
        $counts['all'] = Screening::query()->count();

        return view('screening.overview')
            ->with('screenings', $screenings)
            ->with('counts', $counts)
        ;
    }

    /**
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, string $id)
    {
        /** @var Screening $screening */
        $screening = Screening::findOrFail((int)$id);

        if ($request->has('check_update')) {
            $this->updateFieldChecks($request, $screening);
            $this->updateFields($request, $screening);
        }
        if ($request->has('todo_update')) {
            $this->updateTodoChecks($request, $screening);
        }
        if ($request->has('new_state')) {
            $this->changeState($request, $screening);
        }

        return redirect()->route('screening.view', ['id' => $screening->id]);
    }

    /**
     * @param Request $request
     * @param string $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function view(Request $request, string $id)
    {
        /** @var Screening $screen */
        $screen = Screening::findOrFail((int)$id);

        switch ($screen->status) {
            default:
            case Screening::NEW:
                $view = 'screening.new';
                break;
            case Screening::FIRST:
                $view = 'screening.first';
                break;
            case Screening::SECOND:
                $view = 'screening.second';
                break;
            case Screening::REJECTED:
            case Screening::APPROVED:
                $view = 'screening.closed';
                break;
        }

        return view($view)
            ->with('screening', $screen)
        ;
    }

    public function addSearchFilter(Builder $builder, string $filter): Builder
    {
        $wildcardFilter = '%' . strtolower($filter) . '%';

        return $builder
            ->select('screening.*')
            ->whereRaw('LOWER(screening.email) LIKE ? ', [ $wildcardFilter ])
            ->orWhereRaw('LOWER(screening.name) LIKE ? ', [ $wildcardFilter ])
            ->orWhereRaw('LOWER(screening.status) LIKE ? ', [ $wildcardFilter ])
        ;
    }

    protected function syncScreenings(): void
    {
        $crypto = Factory::createCmsCryptoService(
            [],
            decryptionCertPath: config('crypto.account_request.cert_path'),
            decryptionKeyPath: config('crypto.account_request.key_path'),
        );

        $requests = $this->apiService->fetchAccountRequests();
        foreach ($requests as $request) {
            $screening = Screening::where('request_id', $request->id)->first();
            if ($screening) {
                // Log::info("A screening for request-id {$request->id} already exists");
                // Screening already exists
                continue;
            }

            try {
                $result = $crypto->decrypt($request->registration);
            } catch (CryptoException $e) {
                Log::error("Cannot decrypt request-id {$request->id}: " . $e->getMessage());
                continue;
            }

            $result = json_decode($result, true);
            if (!$result) {
                Log::info("Cannot decode request-id {$request->id}");
                continue;
            }

            Screening::create([
                'name' => $result['name'],
                'email' => $result['email'],
                'organisation' => $result['organisations'][0]['practice_name'] ?? '',
                'status' => Screening::NEW,
                'request_id' => $request->id,
                'request_data' => $result,
            ]);
        }
    }

    protected function changeState(Request $request, Screening $screening): void
    {
        $oldState = $screening->status;
        $newState = $request->get('new_state', '');

        if (! $newState || ! $screening->isValidStateTransform($newState)) {
            $request->session()->flash('error', 'You cannot move the screening to this state');

            /** @var User $loggedInUser */
            $loggedInUser = Auth::user();
            $this->logService->log((new ScreeningFlowEvent())
                ->asUpdate()
                ->withActor($loggedInUser)
                ->withSource(config('app.name'))
                ->withFailed(true)
                ->withData([
                    'screening_id' => $screening->id,
                    'old_state' => $oldState,
                    'new_state' => $newState,
                ]));

            return;
        }

        if ($newState === Screening::APPROVED && !$screening->allChecksPassed()) {
            $request->session()->flash(
                'error',
                'Make sure you have checked all the boxes and set ' .
                'all fields to either "Approved" or "Not Checked" before approving.'
            );
            return;
        }

        if ($newState === Screening::APPROVED || $newState === Screening::REJECTED) {
            $screening->removeKvkInfo();
        } else {
            $screening->addKvkInfo();
        }

        $screening->status = $newState;
        $screening->save();

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log((new ScreeningFlowEvent())
            ->asUpdate()
            ->withActor($loggedInUser)
            ->withSource(config('app.name'))
            ->withData([
                'screening_id' => $screening->id,
                'old_state' => $oldState,
                'new_state' => $newState,
            ]));

        $screening->histories()->create([
            'user_id' => Auth::user()->id ?? null,
            'action' => 'Transfered from ' . $oldState . ' to ' . $newState,
            'remark' => $request->get('remark') ?? '',
        ]);
    }

    protected function updateTodoChecks(Request $request, Screening $screening): void
    {
        $todos = $request->all()['todos'] ?? [];
        $oldTodos = $screening->todo_checks ?? [];

        $values = $this->checkDiffToString($todos, $oldTodos);
        if ($values) {
            $screening->histories()->create([
                'user_id' => Auth::user()->id ?? null,
                'action' => 'Todo change',
                'remark' => $values,
            ]);
        }

        $screening->todo_checks = $todos;
        $screening->save();
    }

    protected function updateFieldChecks(Request $request, Screening $screening): void
    {
        $checks = $request->all()['checks'] ?? [];
        $oldChecks = $screening->field_checks ?? [];

        $values = $this->checkDiffToString($checks, $oldChecks);
        if ($values) {
            $screening->histories()->create([
                'user_id' => Auth::user()->id ?? null,
                'action' => 'Check change',
                'remark' => $values,
            ]);
        }

        $screening->field_checks = $checks;
        $screening->save();

        if (!empty($request->get('remark'))) {
            $screening->histories()->create([
                'user_id' => Auth::user()->id ?? null,
                'action' => 'Remark',
                'remark' => $request->get('remark'),
            ]);
        }
    }

    /**
     * @param Request $request
     * @param Screening $screening
     * @return void
     *
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
     */
    protected function updateFields(Request $request, Screening $screening): void
    {
        // We check and update each field manually

        $fields = $request->all()['fields'] ?? [];

        $changes = "";
        $requestData = $screening->request_data ?? [];

        if ($fields['name'] != $screening->name) {
            $changes .= "Name changed from {$screening->name} to {$fields['name']}\n";
            $screening->name = $fields['name'];
            $requestData['name'] = $fields['name'];
        }

        if ($fields['email'] != $screening->email) {
            $changes .= "Email changed from {$screening->email} to {$fields['email']}\n";
            $screening->email = $fields['email'];
            $requestData['email'] = $fields['email'];
        }

        if ($fields['req_phone'] != ($requestData['phone'] ?? '')) {
            $changes .= "Phone changed from {$requestData['phone']} to {$fields['req_phone']}\n";
            $requestData['phone'] = $fields['req_phone'];
        }

        if ($fields['req_delivery_name'] != ($requestData['delivery_name'] ?? '')) {
            $changes .= sprintf(
                "Delivery name changed from %s to %s\n",
                $requestData['delivery_name'],
                $fields['req_delivery_name']
            );

            $requestData['delivery_name'] = $fields['req_delivery_name'];
        }

        if ($fields['req_delivery_zipcode'] != ($requestData['delivery_zipcode'] ?? '')) {
            $changes .= sprintf(
                "Delivery zipcode changed from %s to %s\n",
                $requestData['delivery_zipcode'],
                $fields['req_delivery_zipcode']
            );

            $requestData['delivery_zipcode'] = $fields['req_delivery_zipcode'] ?? '';
        }

        if ($fields['req_delivery_house_number'] != ($requestData['delivery_house_number'] ?? '')) {
            $changes .= sprintf(
                "Delivery house number changed from %s to %s\n",
                $requestData['delivery_house_number'],
                $fields['req_delivery_house_number']
            );

            $requestData['delivery_house_number'] = $fields['req_delivery_house_number'] ?? '';
        }

        foreach (array_keys($fields['org']) as $idx) {
            $org = $screening->request_data['organisations'][$idx] ?? [];

            if ($fields['org'][$idx]['practice_name'] != ($org['practice_name'] ?? '')) {
                $changes .= sprintf(
                    "Organisation name changed from %s to %s\n",
                    $org['practice_name'] ?? '',
                    $fields['org'][$idx]['practice_name'] ?? ''
                );

                // Store the name of the first organisation directly in the screening
                if ($idx == 0) {
                    $screening->organisation = $fields['org'][$idx]['practice_name'] ?? '';
                }
                $requestData['organisations'][$idx]['practice_name'] = $fields['org'][$idx]['practice_name'] ?? '';
            }

            if ($fields['org'][$idx]['practice_phone'] != ($org['practice_phone'] ?? '')) {
                $changes .= sprintf(
                    "Organisation phone changed from %s to %s\n",
                    $org['practice_phone'],
                    $fields['org'][$idx]['practice_phone']
                );

                $requestData['organisations'][$idx]['practice_phone'] = $fields['org'][$idx]['practice_phone'] ?? '';
            }

            if ($fields['org'][$idx]['zipcode'] != ($org['zipcode'] ?? '')) {
                $changes .= sprintf(
                    "Organisation zipcode changed from %s to %s\n",
                    $org['zipcode'],
                    $fields['org'][$idx]['zipcode']
                );

                $requestData['organisations'][$idx]['zipcode'] = $fields['org'][$idx]['zipcode'] ?? '';
            }

            if ($fields['org'][$idx]['house_number'] != ($org['house_number'] ?? '')) {
                $changes .= sprintf(
                    "Organisation house_number changed from %s to %s\n",
                    $org['house_number'],
                    $fields['org'][$idx]['house_number']
                );

                $requestData['organisations'][$idx]['house_number'] = $fields['org'][$idx]['house_number'] ?? '';
            }

            if ($fields['org'][$idx]['commerce_number'] != ($org['commerce_number'] ?? '')) {
                $changes .= sprintf(
                    "Organisation commerce_number changed from %s to %s\n",
                    $org['commerce_number'],
                    $fields['org'][$idx]['commerce_number']
                );

                $requestData['organisations'][$idx]['commerce_number'] = $fields['org'][$idx]['commerce_number'] ?? '';
            }
        }

        if ($changes) {
            $screening->request_data = $requestData;
            $screening->save();

            $screening->histories()->create([
                'user_id' => Auth::user()->id ?? null,
                'action' => 'Field changes',
                'remark' => $changes,
            ]);
        }
    }

    protected function recursiveArrayDiffAssoc(array $array1, array $array2): array
    {
        $difference = [];
        foreach ($array1 as $key => $value) {
            if (is_array($value)) {
                if (!isset($array2[$key])) {
                    $difference[$key] = $value;
                } elseif (!is_array($array2[$key])) {
                    $difference[$key] = $value;
                } else {
                    $newDiff = $this->recursiveArrayDiffAssoc($value, $array2[$key]);
                    if ($newDiff) {
                        $difference[$key] = $newDiff;
                    }
                }
            } elseif (!isset($array2[$key]) || $array2[$key] != $value) {
                $difference[$key] = $value;
            }
        }

        return $difference;
    }

    protected function checkDiffToString(array $checks, array $oldChecks): string
    {
        $diff = $this->recursiveArrayDiffAssoc($checks, $oldChecks);
        if (! count($diff)) {
            return "";
        }

        $ret = "";
        foreach ($diff as $k => $v) {
            if (is_array($v)) {
                $ret .= $this->checkDiffToString($v, $oldChecks[$k] ?? []);
                continue;
            }

            // Values that were set, and now set to nothing, will be shown as 'empty'
            if ($v == '' && isset($oldChecks[$k]) && $oldChecks[$k] != '') {
                $v = 'empty';
            }

            // No need to log empty values that were not set before
            if ($v == '' && !isset($oldChecks[$k])) {
                continue;
            }

            $ret .= "$k: $v\n";
        }

        return $ret;
    }
}
