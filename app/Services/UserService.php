<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\UserException;
use App\Http\Requests\BrbaUserRequest;
use App\Models\BrbaUser;

class UserService
{
    protected ApiService $apiService;
    protected UserGeneratorService $userGeneratorService;
    protected UserRequestService $userRequestService;

    public function __construct(
        ApiService $apiService,
        UserGeneratorService $userGeneratorService,
        UserRequestService $userRequestService
    ) {
        $this->apiService = $apiService;
        $this->userGeneratorService = $userGeneratorService;
        $this->userRequestService = $userRequestService;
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

    public function updateAccount(string $email, string $name, string $agbcode): BrbaUser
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
        list($user, $plainTextPassword) = $this->userRequestService->createNewUserFromRequest(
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

//            /** @var User $loggedInUser */
//            $loggedInUser = Auth::user();
//            $this->logService->log(
//                new AccountChangeLogEvent(
//                    $loggedInUser,
//                    $user,
//                    [
//                        'user_id' => $user->id,
//                    ],
//                    [],
//                    GeneralLogEvent::AC_CREATE,
//                    false,
//                    false,
//                    config('app.name')
//                )
//            );

        $user->save();

        return [ $user, $plainTextPassword ];
    }
}
