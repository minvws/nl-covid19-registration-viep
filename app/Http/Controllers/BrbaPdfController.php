<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\UserException;
use App\Models\BrbaUser;
use Symfony\Component\HttpFoundation\Response;

class BrbaPdfController extends AbstractPdfController
{
    protected string $userClass = BrbaUser::class;

    protected string $route = "brba";

    public function downloadEmail(string $email): Response
    {
        $user = $this->userClass::whereEmail($email)->first();
        if (is_null($user)) {
            throw UserException::notFound($email);
        }

        return $this->download($user->uuid);
    }
}
