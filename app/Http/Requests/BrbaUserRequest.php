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
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
            ],
            'agbcode' => [
                'nullable',
                'string',
                'max:255',
            ],
            'roles' => [
                'nullable',
                'array',
                'supporting_roles:' . join(',', Role::getSupportingRoles()),
            ],
            'roles.*' => Rule::in(BrbaUser::$availableRoles),

            'location' => ['nullable', 'string', 'max:255'],
            'street' => ['nullable', 'string', 'max:255'],
            'housenr' => ['nullable', 'string', 'max:255'],
            'zipcode' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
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
