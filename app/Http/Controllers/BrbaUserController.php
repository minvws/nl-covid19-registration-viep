<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\AmpException;
use App\Exceptions\UserException;
use App\Http\Requests\BrbaUserAddressRequest;
use App\Http\Requests\BrbaUserRequest;
use App\Http\Requests\BrbaUserRolesRequest;
use App\Http\Requests\BrbaUserUpdateRequest;
use App\Models\BrbaUser;
use App\Models\User;
use App\Services\Api\ApiServiceInterface;
use App\Services\SftpUploadService;
use App\Services\UserGeneratorService;
use App\Services\UserService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use MinVWS\Logging\Laravel\Events\Logging\AccountChangeLogEvent;
use MinVWS\Logging\Laravel\Events\Logging\ActivateAccountLogEvent;
use MinVWS\Logging\Laravel\Events\Logging\ResetCredentialsLogEvent;
use MinVWS\Logging\Laravel\LogService;

/**
 * @SuppressWarnings(PHPMD.TooManyPublicMethods)
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 */
class BrbaUserController extends BaseController
{
    protected SftpUploadService $sftpUploadService;
    protected ApiServiceInterface $apiService;
    protected UserService $userService;
    protected LogService $logService;

    public function __construct(
        SftpUploadService $sftpUploadService,
        ApiServiceInterface $apiService,
        UserService $userService,
        LogService $logService
    ) {
        $this->sftpUploadService = $sftpUploadService;
        $this->apiService = $apiService;
        $this->userService = $userService;
        $this->logService = $logService;
    }

    /**
     * @return Application|Factory|View
     */
    public function overview(Request $request)
    {
        $this->apiService->syncNewBrbaUpdates();

        $builder = BrbaUser::query()->sortable();

        /** @var string|null $filter */
        $filter = $request->get('filter');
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
        $ampUploadEnabled = $this->sftpUploadService->isEnabled() && config('feature-flag.amp_upload_enabled');

        return view('users.brba.create')
            ->with('hasDeliveryInformation', !empty($this->hasDeliveryInformation))
            ->with('availableRoles', BrbaUser::$availableRoles)
            ->with('organisations', $this->apiService->getOrganisations())
            ->with('ampUploadEnabled', $ampUploadEnabled)
        ;
    }

    /**
     * @return Application|Factory|View|RedirectResponse
     */
    public function store(BrbaUserRequest $request)
    {
        try {
            [$user, $plainTextPassword] = $this->userService->createUser(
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

        $user->histories()->create([
            'user_id' => auth()->user()->id ?? null,
            'action' => 'BRBA user created',
            'remark' => $request->get('remark'),
        ]);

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

        $ampUploadEnabled = $this->sftpUploadService->isEnabled() && config('feature-flag.amp_upload_enabled');

        return view('users.brba.edit')
            ->with('availableRoles', BrbaUser::$availableRoles)
            ->with('hasDeliveryInformation', !empty($this->hasDeliveryInformation))
            ->with('organisations', $this->apiService->getOrganisations())
            ->with('user', $user)
            ->with('ampUploadEnabled', $ampUploadEnabled)
        ;
    }

    public function address(BrbaUserAddressRequest $request, string $id): RedirectResponse
    {
        /** @var BrbaUser $user */
        $user = BrbaUser::findOrFail($id);

        $this->userService->updateAddress($user->email, $request->get('address'));

        $user->histories()->create([
            'user_id' => auth()->user()->id ?? null,
            'action' => 'BRBA user address updated',
            'remark' => $request->get('remark'),
        ]);

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log((new AccountChangeLogEvent())
            ->asUpdate()
            ->withActor($loggedInUser)
            ->withTarget($user)
            ->withSource(config('app.name'))
            ->withEventCode(AccountChangeLogEvent::EVENTCODE_ADDRESS)
            ->withData([
                'type' => 'brba',
                'user_id' => $user->id,
            ]));

        Session::flash('message', __('Location modified'));
        Session::flash('class', 'confirmation');

        return back()->withInput();
    }

    public function activate(Request $request, string $id): RedirectResponse
    {
        /** @var User $user */
        $user = BrbaUser::findOrFail($id);

        $this->userService->activateUser($user->email);

        $user->histories()->create([
            'user_id' => auth()->user()->id ?? null,
            'action' => 'BRBA user activated',
            'remark' => $request->get('remark'),
        ]);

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
                'type' => 'brba',
            ]));

        Session::flash('message', __('User activated'));
        Session::flash('class', 'confirmation');

        return back()->withInput();
    }

    /**
     * @return RedirectResponse
     */
    public function deactivate(Request $request, string $id): RedirectResponse
    {
        /** @var User $user */
        $user = BrbaUser::findOrFail($id);

        $this->userService->deactivateUser($user->email);

        $user->histories()->create([
            'user_id' => auth()->user()->id ?? null,
            'action' => 'BRBA user deactivated',
            'remark' => $request->get('remark'),
        ]);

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
                'type' => 'brba',
            ]));

        Session::flash('message', __('User deactivated'));
        Session::flash('class', 'confirmation');

        return back()->withInput();
    }

    /**
     * @param Request $request
     * @param string $id
     *
     * @return Application|Factory|View|RedirectResponse
     */
    public function reset(Request $request, string $id)
    {
        /** @var User $user */
        $user = BrbaUser::findOrFail($id);

        if ($request->get('upload_amp', false) && ! $user->hasAddress()) {
            Session::flash('message', __('User has no address, cannot upload to AMP'));
            Session::flash('class', 'error');
            return back()->withInput();
        }

        try {
            $password = $this->userService->resetPassword(
                $user->email,
                $request->request->getBoolean('change_pwd', false),
                $request->request->getBoolean('change_2fa', false),
                $request->request->getBoolean('upload_amp', false)
            );
        } catch (AmpException $e) {
            Session::flash('message', $e->getMessage());
            Session::flash('class', 'error');
            return back()->withInput();
        }

        $changes = [];
        if ($request->request->getBoolean('change_pwd')) {
            $changes[] = 'password';
        }
        if ($request->request->getBoolean('change_2fa')) {
            $changes[] = '2fa';
        }

        // Reload user from DB, as 2fa might have changed
        $user = $user->fresh();
        if ($user) {
            $user->histories()->create([
                'user_id' => auth()->user()->id ?? null,
                'action' => 'BRBA user reset (' . implode(', ', $changes) . ')',
                'remark' => $request->get('remark'),
            ]);
        }

        /** @var User $user */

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
                'type' => 'brba',
                'password_reset' => $request->request->getBoolean('change_pwd', false),
                '2fa_reset' => $request->request->getBoolean('change_2fa', false),
                'upload_to_amp' => $request->request->getBoolean('upload_amp', false)
            ]));

        return view('users.brba.created')
            ->with('user', $user)
            ->with('password', $password)
        ;
    }

    public function roles(BrbaUserRolesRequest $request, string $id): RedirectResponse
    {
        /** @var User $user */
        $user = BrbaUser::findOrFail($id);

        $this->userService->updateRoles($user->email, $request->get('roles'));

        $user->histories()->create([
            'user_id' => auth()->user()->id ?? null,
            'action' => 'BRBA user roles updated',
            'remark' => $request->get('remark'),
        ]);

        Session::flash('message', __('Modified user'));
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
                'type' => 'brba',
            ]));

        return back()->withInput();
    }

    public function account(BrbaUserUpdateRequest $request, string $id): RedirectResponse
    {
        /** @var User $user */
        $user = BrbaUser::findOrFail($id);

        $oldUser = $user->toArray();
        $user = $this->userService->updateAccount($user->email, $request->get('name'), $request->get('agbcode'));

        $changes = [];
        if ($oldUser['name'] != $user->name) {
            $changes[] = 'name';
        }
        if ($oldUser['agbcode'] != $user->agbcode) {
            $changes[] = 'agbcode/organisation';
        }

        $user->histories()->create([
            'user_id' => auth()->user()->id ?? null,
            'action' => 'BRBA user updated: ' . implode(', ', $changes),
            'remark' => $request->get('remark'),
        ]);

        Session::flash('message', __('Modified user'));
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
                'roles' => $user->roles,
                'type' => 'brba',
            ])
            ->withPiiData([
                'name' => $user->name,
                'agb_code' => $user->agbcode,
            ]));

        return back()->withInput();
    }

    /**
     * @return Application|Factory|View
     */
    public function importCsv()
    {
        return view('users.brba.import-csv');
    }

    /**
     * @param Request              $request
     * @param UserGeneratorService $userGeneratorService
     *
     * @return RedirectResponse
     * @throws \PragmaRX\Google2FA\Exceptions\IncompatibleWithGoogleAuthenticatorException
     * @throws \PragmaRX\Google2FA\Exceptions\InvalidCharactersException
     * @throws \PragmaRX\Google2FA\Exceptions\SecretKeyTooShortException
     * @throws \Throwable
     *
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
     */
    public function storeCsv(Request $request, UserGeneratorService $userGeneratorService)
    {
        if (!$request->hasFile('file')) {
            return back()->withErrors([__('File upload unsuccessful')], 'fileUpload');
        }
        /** @var resource $csvFile */
        $csvFile = fopen($request->file->getRealPath(), 'r');

        $csvUsers = [];
        $validationErrors  = [];
        $lineNumber = 0;
        while (($csvUser = fgetcsv($csvFile, 0, ';')) !== false) {
            // Set the correct keys
            $keyMap = ['email', 'name', 'location', 'street', 'housenr', 'zipcode', 'city', 'country', 'phone'];
            $csvUser = array_combine($keyMap, $csvUser);
            $csvUser['address'] = [
                'location' => $csvUser['location'] ?? '',
                'street' => $csvUser['street'] ?? '',
                'housenr' => $csvUser['housenr'] ?? '',
                'zipcode' => $csvUser['zipcode'] ?? '',
                'city' => $csvUser['city'] ?? '',
                'country' => $csvUser['country'] ?? '',
                'phone' => $csvUser['phone'] ?? '',
            ];

            $csvUserErrors = \Validator::make(
                $csvUser,
                (new BrbaUserRequest())->rules() + (new BrbaUserAddressRequest())->rules(),
                (new BrbaUserRequest())->messages() + (new BrbaUserAddressRequest())->messages(),
                (new BrbaUserRequest())->attributes() + (new BrbaUserAddressRequest())->attributes()
            )->errors();

            if ($csvUserErrors->any()) {
                $validationErrors[$lineNumber] = $csvUserErrors->all();
            } else {
                // Push user to array to save later
                $csvUsers[] = $csvUser;
            }

            $lineNumber++;
        }
        fclose($csvFile);

        if ($validationErrors) {
            return back()->withErrors($validationErrors, 'importValidation');
        }

        /** @var Collection $succeeded */
        $succeeded = collect([]);
        /** @var Collection $failed */
        $failed = collect([]);

        foreach ($csvUsers as $csvUser) {
            try {
                [$user] = $userGeneratorService->createNewUser(
                    BrbaUser::class,
                    $csvUser['email'],
                    $csvUser['name'],
                    $csvUser['address'],
                    [],
                    false
                );

                $user->histories()->create([
                    'user_id' => auth()->user()->id ?? null,
                    'action' => 'BRBA user created (CSV import)',
                    'remark' => $request->get('remark')
                ]);
                $userCreated = true;
            } catch (\GuzzleHttp\Exception\GuzzleException) {
                $userCreated = false;
            } catch (UserException $e) {
                $userCreated = false;
            }

            if ($userCreated) {
                $succeeded->push($csvUser);
            } else {
                $failed->push($csvUser);
            }
        }

        if ($succeeded->count()) {
            Session::flash('message', __('New BRBA user(s) created'));
        }
        if ($failed->count()) {
            Session::flash('message', __('Error creating BRBA user(s)'));
            Session::flash('class', 'error');
        }
        if ($succeeded->count() && $failed->count()) {
            Session::flash(
                'message',
                __('Succeeded: :succeededCount BRBA user(s). Failed: :failedCount BRBA user(s).', [
                    'succeededCount' => $succeeded->count(),
                    'failedCount'    => $failed->count(),
                ])
            );
            Session::flash('class', 'warning');
        }

        return back();
    }

    public function addSearchFilter(Builder $builder, string $filter): Builder
    {
        $wildcardFilter = '%' . strtolower($filter) . '%';

        return $builder
            ->select('*')
            ->whereRaw('LOWER(email) LIKE ? ', [ $wildcardFilter ])
            ->orWhereRaw('LOWER(name) LIKE ? ', [ $wildcardFilter ])
            ->orWhereRaw('LOWER(agbcode) LIKE ? ', [ $wildcardFilter ])
            ->orWhereRaw('LOWER(org_name) LIKE ? ', [ $wildcardFilter ])
            ->orWhereJsonContains('roles', strtoupper($filter));
    }
}
