<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\AmpException;
use App\Http\Requests\ViepUserAccountRequest;
use App\Http\Requests\ViepUserAddressRequest;
use App\Http\Requests\ViepUserRequest;
use App\Http\Requests\ViepUserRolesRequest;
use App\Models\AbstractUser;
use App\Models\User;
use App\Services\SftpUploadService;
use App\Services\UserGeneratorService;
use App\Services\UserRequestService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use MinVWS\AuditLogger\Events\Logging\AccountChangeLogEvent;
use MinVWS\AuditLogger\Events\Logging\ActivateAccountLogEvent;
use MinVWS\AuditLogger\Events\Logging\ResetCredentialsLogEvent;
use MinVWS\AuditLogger\Events\Logging\UserCreatedLogEvent;
use MinVWS\Logging\Laravel\LogService;
use PragmaRX\Google2FA\Exceptions\IncompatibleWithGoogleAuthenticatorException;
use PragmaRX\Google2FA\Exceptions\InvalidCharactersException;
use PragmaRX\Google2FA\Exceptions\SecretKeyTooShortException;

/**
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 * @SuppressWarnings(PHPMD.TooManyPublicMethods)
 */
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
        $filter = $request->get('filter');
        if (!is_null($filter)) {
            $builder = $this->addSearchFilter($builder, $filter);
        }

        if ($request->get('active_only') === '1') {
            $builder->where('active', true);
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
        $ampUploadEnabled = $this->sftpUploadService->isEnabled() && config('feature-flag.amp_upload_enabled');

        return view('users.viep.create')
            ->with('hasDeliveryInformation', !empty($this->hasDeliveryInformation))
            ->with('availableRoles', User::$availableRoles)
            ->with('ampUploadEnabled', $ampUploadEnabled)
        ;
    }

    /**
     * @return Application|Factory|View|RedirectResponse
     */
    public function store(ViepUserRequest $request)
    {
        try {
            list($user, $password) = $this->userRequestService->createNewUserFromRequest(
                User::class,
                $request,
                uploadToAmp: $request->request->getBoolean('upload_amp', false)
            );

            /** @var User $loggedInUser */
            $loggedInUser = Auth::user();
            $this->logService->log((new UserCreatedLogEvent())
                ->asCreate()
                ->withActor($loggedInUser)
                ->withTarget($user)
                ->withSource(config('app.name'))
                ->withData([
                    'type' => 'viep',
                    'user_id' => $user->id,
                ]));
        } catch (\Exception $exception) {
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

        $ampUploadEnabled = $this->sftpUploadService->isEnabled() && config('feature-flag.amp_upload_enabled');

        return view('users.viep.edit')
            ->with('availableRoles', User::$availableRoles)
            ->with('hasDeliveryInformation', !empty($this->hasDeliveryInformation))
            ->with('user', $user)
            ->with('ampUploadEnabled', $ampUploadEnabled)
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
        $this->logService->log((new ActivateAccountLogEvent())
            ->asUpdate()
            ->withActor($loggedInUser)
            ->withTarget($user)
            ->withSource(config('app.name'))
            ->withData([
                'user_id' => $user->id,
                'active' => 1,
                'type' => 'viep',
            ]));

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
        $this->logService->log((new ActivateAccountLogEvent())
            ->asUpdate()
            ->withActor($loggedInUser)
            ->withTarget($user)
            ->withSource(config('app.name'))
            ->withData([
                'user_id' => $user->id,
                'active' => 0,
                'type' => 'viep',
            ]));

        Session::flash('message', __('User deactivated'));
        Session::flash('class', 'confirmation');

        return back()->withInput();
    }

    /**
     * @throws ValidationException
     */
    public function roles(ViepUserRolesRequest $request, string $id): RedirectResponse
    {
        /** @var AbstractUser $user */
        $user = User::findOrFail($id);
        $user->roles = $request->get('roles');
        $user->save();

        Session::flash('message', __('Modified user roles'));
        Session::flash('class', 'confirmation');

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log((new AccountChangeLogEvent())
            ->asUpdate()
            ->withActor($loggedInUser)
            ->withTarget($user)
            ->withSource(config('app.name'))
            ->withEventCode(AccountChangeLogEvent::EVENTCODE_ROLES)
            ->withData([
                'user_id' => $user->id,
                'roles' => $user->roles,
                'type' => 'viep',
            ]));

        return back()->withInput();
    }

    /**
     * @throws ValidationException
     */
    public function account(ViepUserAccountRequest $request, string $id): RedirectResponse
    {
        /** @var AbstractUser $user */
        $user = User::findOrFail($id);
        $user->name = $request->get('account')['name'] ?? 'Unknown user';
        $user->save();

        Session::flash('message', __('Modified user account'));
        Session::flash('class', 'confirmation');

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log((new AccountChangeLogEvent())
            ->asUpdate()
            ->withActor($loggedInUser)
            ->withTarget($user)
            ->withSource(config('app.name'))
            ->withEventCode(AccountChangeLogEvent::EVENTCODE_USERDATA)
            ->withData([
                'user_id' => $user->id,
                'type' => 'viep',
            ])
            ->withPiiData([
                'name' => $user->name,
            ]));

        return back()->withInput();
    }

    /**
     * @throws ValidationException
     */
    public function address(ViepUserAddressRequest $request, string $id): RedirectResponse
    {
        $user = User::findOrFail($id);
        /** @var User $user */
        $user->address = $request->get('address');
        $user->save();

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log((new AccountChangeLogEvent())
            ->asUpdate()
            ->withActor($loggedInUser)
            ->withTarget($user)
            ->withSource(config('app.name'))
            ->withEventCode(AccountChangeLogEvent::EVENTCODE_ADDRESS)
            ->withData([
                'user_id' => $user->id,
                'type' => 'viep',
            ]));

        Session::flash('message', __('Location modified'));
        Session::flash('class', 'confirmation');

        return back()->withInput();
    }

    /**
     * @param Request $request
     * @param string $id
     *
     * @return Application|Factory|View|RedirectResponse
     *
     * @throws IncompatibleWithGoogleAuthenticatorException|InvalidCharactersException|SecretKeyTooShortException
     */
    public function reset(Request $request, string $id)
    {
        /** @var AbstractUser $user */
        $user = User::findOrFail($id);

        if ($request->get('upload_amp', false) && ! $user->hasAddress()) {
            Session::flash('message', __('User has no address, cannot upload to AMP'));
            Session::flash('class', 'error');
            return back()->withInput();
        }

        try {
            $password = $this->userGeneratorService->resetCredentials(
                $user,
                $request->request->getBoolean('change_pwd', false),
                $request->request->getBoolean('change_2fa', false),
                $request->request->getBoolean('upload_amp', false)
            );
        } catch (AmpException $e) {
            Session::flash('message', $e->getMessage());
            Session::flash('class', 'error');
            return back()->withInput();
        }

        if ($request->request->getBoolean('upload_amp', false)) {
            Session::flash('message', __('Login credentials have been reset and have been uploaded to AMP'));
        } else {
            Session::flash('message', __('Login credentials have been reset'));
        }
        Session::flash('class', 'confirmation');

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log((new ResetCredentialsLogEvent())
            ->asUpdate()
            ->withActor($loggedInUser)
            ->withTarget($user)
            ->withSource(config('app.name'))
            ->withData([
                'user_id' => $user->id,
                'type' => 'viep',
                'password_reset' => $request->request->getBoolean('change_pwd', false),
                '2fa_reset' => $request->request->getBoolean('change_2fa', false),
                'upload_to_amp' => $request->request->getBoolean('upload_amp', false)
            ]));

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
            ->where(function (Builder $query) use ($wildcardFilter, $filter) {
                $query
                    ->whereRaw('LOWER(users.email) LIKE ? ', [ $wildcardFilter ])
                    ->orWhereRaw('LOWER(users.name) LIKE ? ', [ $wildcardFilter ])
                    ->orWhereJsonContains('roles', strtoupper($filter));
            });
    }
}
