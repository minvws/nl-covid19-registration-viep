<?php

declare(strict_types=1);

namespace App\Exceptions;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AmpException extends HttpException
{
    public static function uploadFailure(string $message): self
    {
        return new self(Response::HTTP_INTERNAL_SERVER_ERROR, 'failed to upload CSV to AMP: ' . $message);
    }
}
