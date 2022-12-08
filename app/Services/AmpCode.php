<?php

declare(strict_types=1);

namespace App\Services;

use SKleeschulte\Base32;

/**
 * Generates an AMP code used for snailmail services
 *
 * @package App\Services
 */
class AmpCode
{
    /**
     * @param string $code
     */
    public static function generate(string $code): string
    {
        return sprintf(
            "%s-%s%s",
            $code,
            Base32::encodeIntStrToCrockford(time()),
            Base32::encodeIntStrToCrockford(random_int(8109, 220222))
        );
    }
}
