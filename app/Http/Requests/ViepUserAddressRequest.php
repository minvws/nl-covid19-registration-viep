<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ViepUserAddressRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'address.location' => ['required', 'string', 'max:255'],
            'address.street' => ['required', 'string', 'max:255'],
            'address.housenr' => ['required', 'string', 'max:255'],
            'address.zipcode' => ['required', 'string', 'max:255'],
            'address.city' => ['required', 'string', 'max:255'],
            'address.country' => ['required', 'string', 'max:255'],
            'address.phone' => ['required', 'string', 'max:30'],

        ];
    }

    public function attributes()
    {
        return [
            'address.location' => __('Company/Location'),
            'address.street' => __('Street'),
            'address.housenr' => __('House nr'),
            'address.zipcode' => __('Postal code'),
            'address.city' => __('City'),
            'address.country' => __('Country'),
            'address.phone' => __('Phone'),
        ];
    }
}
