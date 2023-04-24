<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\AmpException;
use App\Exceptions\UserException;
use App\Models\AbstractUser;
use App\Models\HasPasswordField;
use App\Role;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Laravel\Fortify\RecoveryCode;
use Minvws\HorseBattery\HorseBattery;
use Ramsey\Uuid\Uuid;

/**
 * Class UserGeneratorService
 * @package App\Services
 *
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 */
class UserGeneratorService
{
    protected HorseBattery $horseBatteryService;
    protected Google2FA $google2fa;
    protected AmpService $ampService;

    public function __construct(
        HorseBattery $horseBatteryService,
        Google2FA $google2fa,
        AmpService $ampService,
    ) {
        $this->horseBatteryService = $horseBatteryService;
        $this->google2fa = $google2fa;
        $this->ampService = $ampService;
    }

    /**
     * Creates a new user with the given parameters. Password is automatically generated. Will generate PDF/CSV files
     *
     * @throws UserException
     * @throws \PragmaRX\Google2FA\Exceptions\IncompatibleWithGoogleAuthenticatorException
     * @throws \PragmaRX\Google2FA\Exceptions\InvalidCharactersException
     * @throws \PragmaRX\Google2FA\Exceptions\SecretKeyTooShortException
     * @throws \Throwable
     */
    public function createNewUser(
        string $class,
        string $email,
        string $name,
        array $address,
        array $roles = [ Role::ADMIN ],
        bool $sendToAmp = true
    ): array {
        if ($class::whereEmail($email)->exists()) {
            throw UserException::alreadyExists();
        }

        $password = $this->horseBatteryService->generate(4);


        // We need to commit. Otherwise, we get nested transactions, and this results in savepoints instead of
        // real transactions. This makes that DB::commit() doesn't really commit, so it will rollback EVERYTHING
        // when for instance we get a script timeout.
        DB::commit();

        try {
            DB::beginTransaction();

            $fields = [
                'email' => $email,
                'name' => $name,
                'uuid' => Uuid::uuid4(),
            ];

            $classes = class_implements($class);
            if (! is_array($classes)) {
                $classes = [];
            }
            if (in_array(HasPasswordField::class, $classes)) {
                $fields['password'] = Hash::make($password);
            }
            $user = $class::create($fields);

            $user->forceFill([
                'roles' => $roles,
                'address' => $address,
                'active' => true,
                'two_factor_secret' => encrypt($this->google2fa->generateSecretKey()),
                'two_factor_recovery_codes' => encrypt(json_encode(Collection::times(8, function () {
                    return RecoveryCode::generate();
                })->all())),
            ]);
            $user->save();

            $this->setCredentialsPassword($user, $password);

            DB::commit();
        } catch (\Exception $e) {
            Log::error('Error creating user: ' . $e->getMessage());

            DB::rollback();
            throw $e;
        }

        if ($sendToAmp && ! $this->ampService->canSend($user)) {
              throw AmpException::uploadFailure("prerequisites not met");
        }

        if ($sendToAmp && $this->ampService->canSend($user)) {
            $this->ampService->send($user);
        }

        return array($user, $password);
    }

    /**
     * Reset the credentials (password and/or qr code) of a user. Will generate new PDF/CSV files if both password and
     * qr code are reset.
     */
    public function resetCredentials(
        AbstractUser $user,
        bool $resetPwd,
        bool $reset2fa,
        bool $sendToAmp = true
    ): ?string {
        $password = null;

        // Just in case we don't have a UUID yet
        if (isset($user->uuid) && empty($user->uuid)) {
            $user->uuid = (string)Uuid::uuid4();
        }

        if ($reset2fa || $user->two_factor_secret === null) {
            $user->two_factor_secret = encrypt($this->google2fa->generateSecretKey());
            $user->two_factor_recovery_codes = encrypt(json_encode(Collection::times(8, function () {
                return RecoveryCode::generate();
            })->all()));
            $user->save();
        }

        if ($resetPwd) {
            $password = $this->horseBatteryService->generate(4);

            if ($user instanceof HasPasswordField) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'password_updated_at' => null,
                ]);
                $user->save();
                $user->fresh();
            }

            $this->setCredentialsPassword($user, $password);
        } else {
            $this->setCredentialsPassword($user, "[niet gewijzigd]");
        }

        if ($sendToAmp && $this->ampService->canSend($user)) {
            $this->ampService->send($user);
        }

        return $password;
    }

    /**
     * Set password in saved credentials, or create a new one if the old one is deleted
     */
    protected function setCredentialsPassword(AbstractUser $user, string $password): void
    {
        // Save credentials for PDF generation at a later time
        $credentialClass = $user->getCredentialClass();

        $credentialClass::updateOrCreate(
            ['user_id' => $user->id],
            [
                'amp_code' => $user->ampcode ?? "",
                'password' => $password,
                'twofa_url' => $user->two_factor_secret,
            ]
        );
    }
}
