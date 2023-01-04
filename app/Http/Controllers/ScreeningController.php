<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Screening;
use App\Models\ScreeningHistory;
use App\Services\ApiService;
use Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Log;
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

        if ($request->get('state') === 'pending') {
            $builder = Screening::where('status', Screening::PENDING)->sortable();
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
        $counts['pending'] = Screening::where('status', Screening::PENDING)->count();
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

        if ($request->has('prop_update')) {
            $this->updateProps($request, $screening);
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
            case Screening::PENDING:
                $view = 'screening.pending';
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
                'status' => Screening::PENDING,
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

    protected function updateProps(Request $request, Screening $screening): void
    {
        $props = $request->all();
        unset($props['prop_update']);
        unset($props['_token']);
        $remark = $props['remark'] ?? '';
        unset($props['remark']);

        $diff = array_diff_assoc($props, $screening->response_data ?? []);
        if (count($diff)) {
            $propdiff = "";
            foreach ($diff as $k => $v) {
                $propdiff .= "$k: $v\n";
            }

            ScreeningHistory::create([
                'screening_id' => $screening->id,
                'user_id' => Auth::user()->id ?? null,
                'action' => 'Prop change',
                'remark' => $propdiff,
            ]);
        }

        $screening->response_data = $props;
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
