<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Screening;
use App\Models\ScreeningHistory;
use App\Services\ApiService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use MinVWS\Crypto\Laravel\Exceptions\CryptoException;
use MinVWS\Crypto\Laravel\Factory;

class ScreeningController extends BaseController
{
    protected ApiService $apiService;

    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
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
        } else {
            $builder = Screening::query()->sortable();
        }

        /** @var string|null $filter */
        $filter = $request->request->get('filter');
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
        $counts['all'] = Screening::query()->count();

        return view('screening.overview')
            ->with('screenings', $screenings)
            ->with('counts', $counts)
        ;
    }

    /**
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, int $id)
    {
        /** @var Screening $screening */
        $screening = Screening::findOrFail($id);

        if ($request->has('check_update')) {
            $this->updateFieldChecks($request, $screening);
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
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function view(Request $request, int $id)
    {
        $screen = Screening::findOrFail($id);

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
                Log::info("A screening for request-id {$request->id} already exists");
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

        $screening->status = $newState;
        $screening->save();

        ScreeningHistory::create([
            'screening_id' => $screening->id,
            'user_id' => Auth::user()->id ?? null,
            'action' => 'Transfered from ' . $oldState . ' to ' . $newState,
            'remark' => $request->get('remark') ?? '',
        ]);
    }

    protected function updateTodoChecks(Request $request, Screening $screening): void
    {
        $checks = $request->all();
        unset($checks['todo_update']);
        unset($checks['_token']);

        $oldChecks = $screening->todo_checks ?? [];
        $diff = array_diff_assoc($checks, $oldChecks);
        if (count($diff)) {
            $checkDiff = "";
            foreach ($diff as $k => $v) {
                // Values that were set, and now set to nothing, will be shown as 'empty'
                if ($v == '' && isset($oldChecks[$k]) && $oldChecks[$k] != '') {
                    $v = 'empty';
                }

                // No need to log empty values that were not set before
                if ($v == '' && !isset($oldChecks[$k])) {
                    continue;
                }

                $checkDiff .= "$k: $v\n";
            }

            ScreeningHistory::create([
                'screening_id' => $screening->id,
                'user_id' => Auth::user()->id ?? null,
                'action' => 'Todo change',
                'remark' => $checkDiff,
            ]);
        }

        $screening->todo_checks = $checks;
        $screening->save();
    }

    protected function updateFieldChecks(Request $request, Screening $screening): void
    {
        $checks = $request->all();
        unset($checks['check_update']);
        unset($checks['_token']);
        $remark = $checks['remark'] ?? '';
        unset($checks['remark']);

        $oldChecks = $screening->field_checks ?? [];
        $diff = array_diff_assoc($checks, $oldChecks);
        if (count($diff)) {
            $checkDiff = "";
            foreach ($diff as $k => $v) {
                // Values that were set, and now set to nothing, will be shown as 'empty'
                if ($v == '' && isset($oldChecks[$k]) && $oldChecks[$k] != '') {
                    $v = 'empty';
                }

                // No need to log empty values that were not set before
                if ($v == '' && !isset($oldChecks[$k])) {
                    continue;
                }

                $checkDiff .= "$k: $v\n";
            }

            ScreeningHistory::create([
                'screening_id' => $screening->id,
                'user_id' => Auth::user()->id ?? null,
                'action' => 'Check change',
                'remark' => $checkDiff,
            ]);
        }

        $screening->field_checks = $checks;
        $screening->save();

        if ($remark) {
            ScreeningHistory::create([
                'screening_id' => $screening->id,
                'user_id' => Auth::user()->id ?? null,
                'action' => 'Remark',
                'remark' => $remark,
            ]);
        }
    }
}
