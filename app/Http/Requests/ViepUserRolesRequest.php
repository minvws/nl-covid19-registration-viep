<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ViepUserRolesRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'roles' => ['required', 'min:1'],
        ];
    }

    public function messages()
    {
        return [
            'min' => __('Account should have at least one role'),
        ];
    }
}
