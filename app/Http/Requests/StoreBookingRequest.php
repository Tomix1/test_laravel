<?php

namespace App\Http\Requests;

use App\Models\ServiceVariant;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'service_variant_id' => [
                'required',
                'exists:' . ServiceVariant::class . ',id',
            ],
            'date' => [
                'required',
                'date',
                'after_or_equal:today'
            ],
            'time' => [
                'required',
                'date_format:H:i'
            ],
            'client_name' => [
                'required',
                'string',
                'max:60',
            ],
            'client_phone' => [
                'required',
                'string',
                'max:11'
            ]
        ];
    }
}
