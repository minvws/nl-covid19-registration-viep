<?php

declare(strict_types=1);

namespace App\LogEvents;

use MinVWS\Logging\Laravel\Events\Logging\GeneralLogEvent;

class AccountJob extends GeneralLogEvent
{
    public const EVENT_CODE = '094201';
    public const EVENT_KEY = 'account_job';
}
