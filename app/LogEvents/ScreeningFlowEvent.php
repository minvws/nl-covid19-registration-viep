<?php

declare(strict_types=1);

namespace App\LogEvents;

use MinVWS\Logging\Laravel\Contracts\LoggableUser;
use MinVWS\Logging\Laravel\Events\Logging\GeneralLogEvent;

class ScreeningFlowEvent extends GeneralLogEvent
{
    public const EVENT_CODE = '094301';
    public const EVENT_KEY = 'screening';

    public function __construct(
        public ?LoggableUser $actor,
        public ?LoggableUser $target = null,
        public array $data = [],
        public array $piiData = [],
        public string $actionCode = '',
        public bool $allowedAdminView = false,
        public bool $failed = false,
        public string $source = '',
    ) {
        parent::__construct(
            $actor,
            $target,
            $data,
            $piiData,
            self::EVENT_CODE,
            $actionCode,
            $allowedAdminView,
            $failed,
            $source
        );
    }
}
