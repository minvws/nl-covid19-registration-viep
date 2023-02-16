<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VaccineBatchRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'hpk_code' => ['required', 'string', 'max:255'],
            'product_name' => ['required', 'string', 'max:255'],
            'lot_number' => ['required', 'string', 'max:255'],
            'entry_date' => ['required', 'string', 'max:255'],
            'expiration_date' => ['required', 'string', 'max:255'],
        ];
    }

    public function attributes()
    {
        return [
            'hpk_code' => __('HPK code'),
            'product_name' => __('Product name'),
            'lot_number' => __('Batch / Lot number'),
            'entry_date' => __('Entry date'),
            'expiration_date' => __('Expiration date'),
        ];
    }
}
