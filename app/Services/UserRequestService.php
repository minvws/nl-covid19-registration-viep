<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\UserException;
use App\Role;
use Illuminate\Http\Request;
use PragmaRX\Google2FA\Exceptions\IncompatibleWithGoogleAuthenticatorException;
use PragmaRX\Google2FA\Exceptions\InvalidCharactersException;
use PragmaRX\Google2FA\Exceptions\SecretKeyTooShortException;

/**
 * Bridge service to generate users from HTTP request data
 * @package App\Services
 */
class UserRequestService
{
    protected UserGeneratorService $userGeneratorService;

    public function __construct(UserGeneratorService $userGeneratorService)
    {
        $this->userGeneratorService = $userGeneratorService;
    }

    /**
     * @throws IncompatibleWithGoogleAuthenticatorException
     * @throws InvalidCharactersException
     * @throws SecretKeyTooShortException
     * @throws UserException
     * @throws \Throwable
     */
    public function createNewUserFromRequest(string $userclass, Request $request, bool $uploadToAmp = false): array
    {
        $input = $request->all();
        $address = [
            'location' => $input['location'] ?? '',
            'street' => $input['street'] ?? '',
            'housenr' => $input['housenr'] ?? '',
            'zipcode' => $input['zipcode'] ?? '',
            'city' => $input['city'] ?? '',
            'country' => $input['country'] ?? '',
            'phone' => $input['phone'] ?? '',
        ];

        $roles = Role::parseFromRequest($request->get('roles', []));

        list($user, $password) = $this->userGeneratorService->createNewUser(
            class: $userclass,
            email: $input['email'],
            name: $input['name'],
            address: $address,
            roles: $roles,
            sendToAmp: $uploadToAmp
        );

        return [ $user, $password ];
    }
}
