<?php

namespace App\Http\Requests;

use App\Models\ServiceVariant;
use Illuminate\Foundation\Http\FormRequest;

class GetAvailableSlotsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'service_variant_id' => [
                'required',
                'exists:' . ServiceVariant::class . ',id',
            ],
            'date'               => [
                'required',
                'date',
            ],
        ];
    }
}
