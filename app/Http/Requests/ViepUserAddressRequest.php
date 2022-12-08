<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ViepUserAddressRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'address.location' => ['required', 'string'],
            'address.street' => ['required', 'string'],
            'address.housenr' => ['required', 'string'],
            'address.zipcode' => ['required', 'string'],
            'address.city' => ['required', 'string'],
            'address.country' => ['required', 'string'],
            'address.phone' => ['required', 'string'],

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
