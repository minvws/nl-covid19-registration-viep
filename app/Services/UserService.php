<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\UserException;
use App\Http\Requests\BrbaUserRequest;
use App\Models\BrbaUser;
use App\Models\User;
use App\Services\Api\ApiServiceInterface;
use Auth;
use MinVWS\Logging\Laravel\Events\Logging\GeneralLogEvent;
use MinVWS\Logging\Laravel\Events\Logging\UserCreatedLogEvent;
use MinVWS\Logging\Laravel\LogService;

class UserService
{
    protected ApiServiceInterface $apiService;
    protected UserGeneratorService $userGeneratorService;
    protected UserRequestService $userRequestService;
    protected LogService $logService;

    public function __construct(
        ApiServiceInterface $apiService,
        UserGeneratorService $userGeneratorService,
        UserRequestService $userRequestService,
        LogService $logService
    ) {
        $this->apiService = $apiService;
        $this->userGeneratorService = $userGeneratorService;
        $this->userRequestService = $userRequestService;
        $this->logService = $logService;
    }

    public function deactivateUser(string $email): void
    {
        /** @var BrbaUser $user */
        $user = BrbaUser::whereEmail($email)->firstOrFail();

        $this->activate($user, false);
    }

    public function activateUser(string $email): void
    {
        /** @var BrbaUser $user */
        $user = BrbaUser::whereEmail($email)->firstOrFail();

        $this->activate($user, true);
    }


    protected function activate(BrbaUser $user, bool $activate): void
    {
        $user->active = $activate;
        $user->save();

        // Send new roles to API
        if ($activate) {
            $this->apiService->activate($user);
        } else {
            $this->apiService->deactivate($user);
        }
    }

    public function resetPassword(string $email, bool $resetPwd, bool $reset2fa, bool $sendToAmp): string
    {
        /** @var BrbaUser $user */
        $user = BrbaUser::whereEmail($email)->firstOrFail();

        $plainTextPassword = $this->userGeneratorService->resetCredentials($user, $resetPwd, $reset2fa, $sendToAmp);

        // Sync to frontend
        $this->apiService->reset($user, $plainTextPassword);

        return $plainTextPassword ?? '';
    }

    public function updateAddress(string $email, array $address): BrbaUser
    {
        /** @var BrbaUser $user */
        $user = BrbaUser::whereEmail($email)->firstOrFail();

        $user->address = $address;
        $user->save();

        return $user;
    }

    public function updateRoles(string $email, array $roles): BrbaUser
    {
        /** @var BrbaUser $user */
        $user = BrbaUser::whereEmail($email)->firstOrFail();

        $user->roles = $roles;
        $user->save();

        // Send new roles to API
        $this->apiService->updateBrbaUser($user);

        return $user;
    }

    public function updateAccount(string $email, string $name, string|null $agbcode): BrbaUser
    {
        /** @var BrbaUser $user */
        $user = BrbaUser::whereEmail($email)->firstOrFail();

        $user->name = $name;
        $user->agbcode = $agbcode;
        $user->save();

        // Send new roles to API
        $this->apiService->updateBrbaUser($user);

        return $user;
    }

    public function createUser(BrbaUserRequest $request, bool $sendToAmp): array
    {
        [$user, $plainTextPassword] = $this->userRequestService->createNewUserFromRequest(
            BrbaUser::class,
            $request,
            uploadToAmp: $sendToAmp
        );

        $user->agbcode = $request->get('agbcode');

        // Send created user to frontend
        if (!$this->apiService->createBrbaUser($user)) {
            // revert user creation back
            $user->credentials->delete();
            $user->delete();

            throw new UserException(400, 'Could not create user in frontend');
        }

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log(new UserCreatedLogEvent(
            actor: $loggedInUser,
            target: $user,
            data: [
                'type' => 'brba',
                'user_id' => $user->id,
            ],
            piiData: [],
            actionCode: GeneralLogEvent::AC_CREATE,
            allowedAdminView: false,
            failed: false,
            source: config('app.name')
        ));

        $user->save();

        return [ $user, $plainTextPassword ];
    }
}
