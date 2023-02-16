<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Models\Screening;
use Illuminate\View\Component;

class ScreeningCount extends Component
{
    /**
     * @return string
     * @throws \JsonException
     */
    public function render()
    {
        return strval(Screening::whereStatus(Screening::NEW)->count());
    }
}
