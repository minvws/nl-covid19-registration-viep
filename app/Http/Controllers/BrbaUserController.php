<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\BrbaUserAddressRequest;
use App\Http\Requests\BrbaUserRequest;
use App\Http\Requests\BrbaUserRolesRequest;
use App\Http\Requests\BrbaUserUpdateRequest;
use App\Models\BrbaUser;
use App\Services\ApiService;
use App\Services\SftpUploadService;
use App\Services\UserService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class BrbaUserController extends BaseController
{
    protected SftpUploadService $sftpUploadService;
    protected ApiService $apiService;
    protected UserService $userService;

    public function __construct(
        SftpUploadService $sftpUploadService,
        ApiService $apiService,
        UserService $userService
    ) {
        $this->sftpUploadService = $sftpUploadService;
        $this->apiService = $apiService;
        $this->userService = $userService;
    }

    /**
     * @return Application|Factory|View
     */
    public function overview(Request $request)
    {
        $this->apiService->syncNewBrbaUpdates();

        $builder = BrbaUser::query()->sortable();

        /** @var string|null $filter */
        $filter = $request->request->get('filter');
        if (!is_null($filter)) {
            $builder = $this->addSearchFilter($builder, $filter);
        }

        $pagelength = $request->get('pagelength', 50);
        $users = $builder->paginate((int)$pagelength);

        return view('users.brba.overview')
            ->with('users', $users)
        ;
    }

    /**
     * @return Application|Factory|View
     */
    public function create()
    {
        return view('users.brba.create')
            ->with('hasDeliveryInformation', !empty($this->hasDeliveryInformation))
            ->with('availableRoles', BrbaUser::$availableRoles)
            ->with('organisations', $this->apiService->getOrganisations())
            ->with('ampUploadEnabled', $this->sftpUploadService->isEnabled())
        ;
    }

    /**
     * @return Application|Factory|View|RedirectResponse
     */
    public function store(BrbaUserRequest $request)
    {
        try {
            list($user, $plainTextPassword) = $this->userService->createUser(
                $request,
                $request->request->getBoolean('upload_amp')
            );
        } catch (\Exception $e) {
            Session::flash('message', $e->getMessage());
            Session::flash('class', 'error');

            return back()->withInput();
        }

        if ($request->request->getBoolean('upload_amp', false)) {
            Session::flash('message', __('New user created and uploaded to AMP'));
        } else {
            Session::flash('message', __('New user created'));
        }
        Session::flash('class', 'confirmation');

        return view('users.brba.created')
            ->with('user', $user)
            ->with('password', $plainTextPassword);
    }

    /**
     * @psalm-suppress InvalidPropertyFetch
     * @return Application|Factory|View
     */
    public function edit(string $id)
    {
        /** @var BrbaUser $user */
        $user = BrbaUser::findOrFail($id);

        // synchronize user data from BRBA, in case it has change in the meantime
        $this->apiService->syncBrbaUser($user);

        return view('users.brba.edit')
            ->with('availableRoles', BrbaUser::$availableRoles)
            ->with('hasDeliveryInformation', !empty($this->hasDeliveryInformation))
            ->with('organisations', $this->apiService->getOrganisations())
            ->with('user', $user)
            ->with('ampUploadEnabled', $this->sftpUploadService->isEnabled())
        ;
    }

    public function address(BrbaUserAddressRequest $request, string $id): RedirectResponse
    {
        $this->userService->updateAddress($id, $request->get('address'));

//        /** @var User $loggedInUser */
//        $loggedInUser = Auth::user();
//        $this->logService->log(new AccountChangeLogEvent(
//            $loggedInUser,
//            $user,
//            [
//                'user_id' => $user->id,
//                'address_changed' => 1,
//            ],
//            [],
//            GeneralLogEvent::AC_UPDATE,
//            false,
//            false,
//            config('app.name')
//        ));

        Session::flash('message', __('Location modified'));
        Session::flash('class', 'confirmation');

        return back()->withInput();
    }

    public function activate(string $id): RedirectResponse
    {
        $user = BrbaUser::findOrFail($id);

        $this->userService->activateUser($user->email);

//        /** @var User $loggedInUser */
//        $loggedInUser = Auth::user();
//        $this->logService->log(new ActivateAccountLogEvent(
//            $loggedInUser,
//            $user,
//            [
//                'user_id' => $user->id,
//                'active' => 1,
//                'table' => (new $this->userClass())->getTable(),
//            ],
//            [],
//            GeneralLogEvent::AC_UPDATE,
//            false,
//            false,
//            config('app.name')
//        ));

        Session::flash('message', __('User activated'));
        Session::flash('class', 'confirmation');

        return back()->withInput();
    }

    /**
     * @return RedirectResponse
     */
    public function deactivate(string $id): RedirectResponse
    {
        $user = BrbaUser::findOrFail($id);

        $this->userService->deactivateUser($user->email);

        Session::flash('message', __('User deactivated'));
        Session::flash('class', 'confirmation');

        return back()->withInput();
    }

    /**
     * @param Request $request
     * @param string $id
     *
     * @return Application|Factory|View
     */
    public function reset(Request $request, string $id)
    {
        $user = BrbaUser::findOrFail($id);
        $password = $this->userService->resetPassword(
            $user->email,
            $request->request->getBoolean('change_pwd'),
            $request->request->getBoolean('change_2fa'),
            $request->request->getBoolean('upload_amp')
        );

        // Reload user from DB, as 2fa might have changed
        $user = BrbaUser::find($user->id);

        if ($request->request->getBoolean('upload_amp', false)) {
            Session::flash('message', __('Login credentials have been reset and have been uploaded to AMP'));
        } else {
            Session::flash('message', __('Login credentials have been reset'));
        }
        Session::flash('class', 'confirmation');

//        /** @var User $loggedInUser */
//        $loggedInUser = Auth::user();
//        $this->logService->log(new ResetCredentialsLogEvent(
//            $loggedInUser,
//            $user,
//            [
//                'user_id' => $user->id,
//                'table' => (new $this->userClass())->getTable()
//            ],
//            [],
//            GeneralLogEvent::AC_UPDATE,
//            false,
//            false,
//            config('app.name')
//        ));

        return view('users.brba.created')
            ->with('user', $user)
            ->with('password', $password)
        ;
    }

    public function roles(BrbaUserRolesRequest $request, string $id): RedirectResponse
    {
        $user = BrbaUser::findOrFail($id);

        $this->userService->updateRoles($user->email, $request->get('roles'));

        Session::flash('message', __('Modified user'));
        Session::flash('class', 'confirmation');

//        /** @var User $loggedInUser */
//        $loggedInUser = Auth::user();
//        $this->logService->log(new AccountChangeLogEvent(
//            $loggedInUser,
//            $user,
//            [
//                'user_id' => $user->id,
//                'roles' => $user->roles,
//                'table' => (new $this->userClass())->getTable(),
//            ],
//            [],
//            GeneralLogEvent::AC_UPDATE,
//            false,
//            false,
//            config('app.name')
//        ));

        return back()->withInput();
    }

    public function account(BrbaUserUpdateRequest $request, string $id): RedirectResponse
    {
        $user = BrbaUser::findOrFail($id);

        $this->userService->updateAccount($user->email, $request->get('name'), $request->get('agbcode'));

        Session::flash('message', __('Modified user'));
        Session::flash('class', 'confirmation');

//        /** @var User $loggedInUser */
//        $loggedInUser = Auth::user();
//        $this->logService->log(new AccountChangeLogEvent(
//            $loggedInUser,
//            $user,
//            [
//                'user_id' => $user->id,
//                'roles' => $user->roles,
//                'table' => (new $this->userClass())->getTable(),
//            ],
//            [],
//            GeneralLogEvent::AC_UPDATE,
//            false,
//            false,
//            config('app.name')
//        ));

        return back()->withInput();
    }

    public function addSearchFilter(Builder $builder, string $filter): Builder
    {
        $wildcardFilter = '%' . strtolower($filter) . '%';

        return $builder
            ->select('*')
            ->whereRaw('LOWER(email) LIKE ? ', [ $wildcardFilter ])
            ->orWhereRaw('LOWER(name) LIKE ? ', [ $wildcardFilter ])
            ->orWhereRaw('LOWER(agbcode) LIKE ? ', [ $wildcardFilter ])
            ->orWhereJsonContains('roles', strtoupper($filter));
    }
}
