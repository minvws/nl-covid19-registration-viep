<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\User;
use Illuminate\Auth\Events\Login;
use MinVWS\Logging\Laravel\Events\Logging\UserLoginLogEvent;
use MinVWS\Logging\Laravel\LogService;

/**
 * Listener that will log any login activity
 *
 * @package App\Listeners
 * @author jthijssen@noxlogic.nl
 */
class StoreLoginActivity
{
    protected LogService $logService;

    public function __construct(LogService $logService)
    {
        $this->logService = $logService;
    }

    public function handle(Login $event): void
    {
        /** @var User $user */
        $user = $event->user;

        $this->logService->log((new UserLoginLogEvent())
            ->asExecute()
            ->withActor($user)
            ->withSource(config('app.name'))
            ->withData([
                'user_id' => $user->id,
                'user_email' => $user->email,
                'user_roles' => $user->roles,
            ]));
    }
}
