<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Screening;
use App\Models\ScreeningHistory;
use App\Services\ApiService;
use Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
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
            $builder = Screening::where('status', Screening::PENDING)->sortable();
        } elseif ($request->get('state') === 'second') {
            $builder = Screening::where('status', Screening::PENDING)->sortable();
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
        $screening = Screening::findOrFail($id);

        $oldState = $screening->status;
        $newState = $request->get('new_state', '');

        if ($newState && $screening->isValidStateTransform($newState)) {
            $screening->status = $newState;
            $screening->save();

            ScreeningHistory::create([
                'screening_id' => $screening->id,
                'user_id' => Auth::user()->id ?? null,
                'action' => 'Transfered from ' . $oldState . ' to ' . $newState,
                'remark' => $request->get('remark') ?? '',
            ]);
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
            decryptionCertPath: base_path() . '/yubi.pem',
            decryptionKeyPath: base_path() . '/yubi.key'
        );

        $requests = $this->apiService->fetchAccountRequests();
        foreach ($requests as $request) {
            $screening = Screening::where('request_id', $request->id)->first();
            if ($screening) {
                // Screening already exists
                continue;
            }

            try {
                $result = $crypto->decrypt($request->registration);
                $result = json_decode($result, true);
                if (!$result) {
                    continue;
                }

                dump($result);

                Screening::create([
                    'name' => $result['name'],
                    'email' => $result['email'],
                    'organisation' => $result['organisations'][0]['practice_name'] ?? '',
                    'status' => Screening::PENDING,
                    'request_id' => $request->id,
                    'request_data' => $result,
                ]);
            } catch (\Exception $e) {
                continue;
            }
        }
    }
}
