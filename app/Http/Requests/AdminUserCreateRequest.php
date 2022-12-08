<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\User;
use App\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminUserCreateRequest extends FormRequest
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
                'unique:users'
            ],
            'roles' => [
                'required',
                'array',
                'supporting_roles:' . join(',', Role::getSupportingRoles()),
            ],
            'roles.*' => Rule::in(User::$availableRoles),
        ];
    }

    public function messages()
    {
        return [
            'roles.supporting_roles' => 'You cannot create a user with only supporting roles',
            'roles.*' => 'You can not create a user without roles',
        ];
    }


    public function authorize(): bool
    {
        return request()->user()?->hasRole('admin') ?? false;
    }
}
