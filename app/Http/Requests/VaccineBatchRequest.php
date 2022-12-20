<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VaccineBatchRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'hpk_code' => ['required', 'string'],
            'product_name' => ['required', 'string'],
            'lot_number' => ['required', 'string'],
            'entry_date' => ['required', 'string'],
            'expiration_date' => ['required', 'string'],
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
