<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\BrbaUser;
use App\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BrbaUserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string'
            ],
            'email' => [
                'required',
                'email',
            ],
            'agbcode' => [
                'nullable',
                'string'
            ],
            'roles' => [
                'nullable',
                'array',
                'supporting_roles:' . join(',', Role::getSupportingRoles()),
            ],
            'roles.*' => Rule::in(BrbaUser::$availableRoles),
        ];
    }

    public function messages()
    {
        return [
            'roles.supporting_roles' => __('You cannot create a user with only supporting roles'),
            'roles.*' => __('You can not create a user without roles'),
        ];
    }
}
