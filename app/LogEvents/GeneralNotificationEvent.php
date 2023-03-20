<?php

declare(strict_types=1);

namespace App\LogEvents;

use MinVWS\Logging\Laravel\Events\Logging\GeneralLogEvent;

class GeneralNotificationEvent extends GeneralLogEvent
{
    public const EVENT_CODE = '094001';
    public const EVENT_KEY = 'general_notification';
}
