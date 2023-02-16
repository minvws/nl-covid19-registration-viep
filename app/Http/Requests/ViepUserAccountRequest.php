<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ViepUserAccountRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'account.name' => ['required', 'string', 'max:255'],
        ];
    }
}
