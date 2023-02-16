<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Actions\Fortify\PasswordValidationRules;
use Illuminate\Foundation\Http\FormRequest;

class PasswordChangeRequest extends FormRequest
{
    use PasswordValidationRules;

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string', 'current_password', 'max:255'],
            'password' => array_merge($this->passwordRules(), ['different:current_password']),
        ];
    }

    public function messages()
    {
        return [
            'different' => __('The chosen password is identical to the current password'),
            'roles.*' => 'You can not create a user without roles',
        ];
    }
}
