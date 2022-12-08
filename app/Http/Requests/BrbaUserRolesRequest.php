<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\BrbaUser;
use App\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BrbaUserRolesRequest extends FormRequest
{
    public function rules(): array
    {
        return [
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
            'min' => __('Account should have at least one role'),
        ];
    }
}
