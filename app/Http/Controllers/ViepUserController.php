<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\UserException;
use App\Http\Requests\ViepUserAccountRequest;
use App\Http\Requests\ViepUserAddressRequest;
use App\Http\Requests\ViepUserRequest;
use App\Http\Requests\ViepUserRolesRequest;
use App\Models\AbstractUser;
use App\Models\User;
use App\Services\SftpUploadService;
use App\Services\UserGeneratorService;
use App\Services\UserRequestService;
use Auth;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use MinVWS\Logging\Laravel\Events\Logging\AccountChangeLogEvent;
use MinVWS\Logging\Laravel\Events\Logging\ActivateAccountLogEvent;
use MinVWS\Logging\Laravel\Events\Logging\GeneralLogEvent;
use MinVWS\Logging\Laravel\Events\Logging\ResetCredentialsLogEvent;
use MinVWS\Logging\Laravel\Events\Logging\UserCreatedLogEvent;
use MinVWS\Logging\Laravel\LogService;
use PragmaRX\Google2FA\Exceptions\IncompatibleWithGoogleAuthenticatorException;
use PragmaRX\Google2FA\Exceptions\InvalidCharactersException;
use PragmaRX\Google2FA\Exceptions\SecretKeyTooShortException;

class ViepUserController extends BaseController
{
    protected SftpUploadService $sftpUploadService;
    protected UserRequestService $userRequestService;
    protected UserGeneratorService $userGeneratorService;
    protected LogService $logService;

    public function __construct(
        SftpUploadService $sftpUploadService,
        UserRequestService $userRequestService,
        UserGeneratorService $userGeneratorService,
        LogService $logService
    ) {
        $this->sftpUploadService = $sftpUploadService;
        $this->userRequestService = $userRequestService;
        $this->userGeneratorService = $userGeneratorService;
        $this->logService = $logService;
    }

    /**
     * @return Application|Factory|View
     */
    public function overview(Request $request)
    {
        $builder = User::query()->sortable();

        /** @var string|null $filter */
        $filter = $request->request->get('filter');
        if (!is_null($filter)) {
            $builder = $this->addSearchFilter($builder, $filter);
        }

        $pagelength = $request->get('pagelength', 50);
        $users = $builder->paginate((int)$pagelength);

        return view('users.viep.overview')
            ->with('users', $users)
        ;
    }

    /**
     * @return Application|Factory|View
     */
    public function create()
    {
        return view('users.viep.create')
            ->with('hasDeliveryInformation', !empty($this->hasDeliveryInformation))
            ->with('availableRoles', User::$availableRoles)
            ->with('ampUploadEnabled', $this->sftpUploadService->isEnabled())
        ;
    }

    /**
     * @return Application|Factory|View|RedirectResponse
     */
    public function store(ViepUserRequest $request)
    {
        $input = $request->all();

        try {
            list($user, $password) = $this->userRequestService->createNewUserFromRequest(
                User::class,
                $request,
                uploadToAmp: $request->request->getBoolean('upload_amp', false)
            );

            /** @var User $loggedInUser */
            $loggedInUser = Auth::user();
            $this->logService->log(new UserCreatedLogEvent(
                actor: $loggedInUser,
                target: $user,
                data: [
                    'type' => 'viep',
                    'user_id' => $user->id,
                ],
                piiData: [],
                actionCode: GeneralLogEvent::AC_CREATE,
                allowedAdminView: false,
                failed: false,
                source: config('app.name')
            ));
        } catch (UserException $exception) {
            Session::flash('message', $exception->getMessage());
            Session::flash('class', 'error');

            return back()->withInput();
        }

        $user->save();

        if ($request->request->getBoolean('upload_amp', false)) {
            Session::flash('message', __('New user created and uploaded to AMP'));
        } else {
            Session::flash('message', __('New user created'));
        }
        Session::flash('class', 'confirmation');

        return view('users.viep.created')
            ->with('user', $user)
            ->with('password', $password);
    }

    /**
     * @psalm-suppress InvalidPropertyFetch
     * @return Application|Factory|View
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);

        return view('users.viep.edit')
            ->with('availableRoles', User::$availableRoles)
            ->with('hasDeliveryInformation', !empty($this->hasDeliveryInformation))
            ->with('user', $user)
            ->with('ampUploadEnabled', $this->sftpUploadService->isEnabled())
        ;
    }

    public function activate(string $id): RedirectResponse
    {
        /** @var AbstractUser $user */
        $user = User::findOrFail($id);
        $user->active = true;
        $user->save();

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log(new ActivateAccountLogEvent(
            actor: $loggedInUser,
            target: $user,
            data: [
                'user_id' => $user->id,
                'active' => 1,
                'type' => 'viep',
            ],
            piiData: [],
            actionCode: GeneralLogEvent::AC_UPDATE,
            allowedAdminView: false,
            failed: false,
            source: config('app.name')
        ));


        Session::flash('message', __('User activated'));
        Session::flash('class', 'confirmation');

        return back()->withInput();
    }

    /**
     * @return RedirectResponse
     */
    public function deactivate(string $id): RedirectResponse
    {
        /** @var AbstractUser $user */
        $user = User::findOrFail($id);
        $user->active = false;
        $user->save();

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log(new ActivateAccountLogEvent(
            actor: $loggedInUser,
            target: $user,
            data: [
                'user_id' => $user->id,
                'active' => 0,
                'type' => 'viep',
            ],
            piiData: [],
            actionCode: GeneralLogEvent::AC_UPDATE,
            allowedAdminView: false,
            failed: false,
            source: config('app.name')
        ));

        Session::flash('message', __('User deactivated'));
        Session::flash('class', 'confirmation');

        return back()->withInput();
    }

    /**
     * @throws ValidationException
     */
    public function roles(ViepUserRolesRequest $request, string $id): RedirectResponse
    {
        $input = $request->all();

        /** @var AbstractUser $user */
        $user = User::findOrFail($id);
        $user->roles = $request->get('roles');
        $user->save();

        Session::flash('message', __('Modified user roles'));
        Session::flash('class', 'confirmation');

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log(new AccountChangeLogEvent(
            actor: $loggedInUser,
            target: $user,
            data: [
                'user_id' => $user->id,
                'roles' => $user->roles,
                'type' => 'viep',
            ],
            piiData: [],
            actionCode: GeneralLogEvent::AC_UPDATE,
            allowedAdminView: false,
            failed: false,
            source: config('app.name'),
            eventCode: AccountChangeLogEvent::EVENTCODE_ROLES
        ));

        return back()->withInput();
    }

    /**
     * @throws ValidationException
     */
    public function account(ViepUserAccountRequest $request, string $id): RedirectResponse
    {
        $input = $request->all();

        /** @var AbstractUser $user */
        $user = User::findOrFail($id);
        $user->name = $request->get('account')['name'] ?? 'Unknown user';
        $user->save();

        Session::flash('message', __('Modified user account'));
        Session::flash('class', 'confirmation');

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log(new AccountChangeLogEvent(
            actor: $loggedInUser,
            target: $user,
            data: [
                'user_id' => $user->id,
                'type' => 'viep',
            ],
            piiData: [
                'name' => $user->name,
            ],
            actionCode: GeneralLogEvent::AC_UPDATE,
            allowedAdminView: false,
            failed: false,
            source: config('app.name'),
            eventCode: AccountChangeLogEvent::EVENTCODE_USERDATA
        ));

        return back()->withInput();
    }

    /**
     * @throws ValidationException
     */
    public function address(ViepUserAddressRequest $request, string $id): RedirectResponse
    {
        $input = $request->all();

        $user = User::findOrFail($id);
        /** @var User $user */
        $user->address = $request->get('address');
        $user->save();

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log(new AccountChangeLogEvent(
            actor: $loggedInUser,
            target: $user,
            data: [
                'type' => 'viep',
                'user_id' => $user->id,
            ],
            piiData: [],
            actionCode: GeneralLogEvent::AC_UPDATE,
            allowedAdminView: false,
            failed: false,
            source: config('app.name'),
            eventCode: AccountChangeLogEvent::EVENTCODE_ADDRESS
        ));

        Session::flash('message', __('Location modified'));
        Session::flash('class', 'confirmation');

        return back()->withInput();
    }

    /**
     * @param Request $request
     * @param string $id
     *
     * @return Application|Factory|View
     *
     * @throws IncompatibleWithGoogleAuthenticatorException|InvalidCharactersException|SecretKeyTooShortException
     */
    public function reset(Request $request, string $id)
    {
        /** @var AbstractUser $user */
        $user = User::findOrFail($id);

        $password = $this->userGeneratorService->resetCredentials(
            $user,
            $request->request->getBoolean('change_pwd', false),
            $request->request->getBoolean('change_2fa', false),
            $request->request->getBoolean('upload_amp', false)
        );

        if ($request->request->getBoolean('upload_amp', false)) {
            Session::flash('message', __('Login credentials have been reset and have been uploaded to AMP'));
        } else {
            Session::flash('message', __('Login credentials have been reset'));
        }
        Session::flash('class', 'confirmation');

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log(new ResetCredentialsLogEvent(
            actor: $loggedInUser,
            target: $user,
            data: [
                'user_id' => $user->id,
                'type' => 'viep',
                'password_reset' => $request->request->getBoolean('change_pwd', false),
                '2fa_reset' => $request->request->getBoolean('change_2fa', false),
                'upload_to_amp' => $request->request->getBoolean('upload_amp', false)
            ],
            piiData: [],
            actionCode: GeneralLogEvent::AC_UPDATE,
            allowedAdminView: false,
            failed: false,
            source: config('app.name')
        ));

        return view('users.viep.created')
            ->with('user', $user)
            ->with('password', $password)
        ;
    }

    public function addSearchFilter(Builder $builder, string $filter): Builder
    {
        $wildcardFilter = '%' . strtolower($filter) . '%';

        return $builder
            ->select('users.*')
            ->whereRaw('LOWER(users.email) LIKE ? ', [ $wildcardFilter ])
            ->orWhereRaw('LOWER(users.name) LIKE ? ', [ $wildcardFilter ])
            ->orWhereJsonContains('roles', strtoupper($filter));
    }
}
