<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\BrbaUser;

class BrbaPdfController extends AbstractPdfController
{
    protected string $userClass = BrbaUser::class;

    protected string $route = "brba";
}
