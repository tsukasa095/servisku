<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vehicle_id' => [
            'required',
            'integer',
            ],
            'service_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'odometer' => [
                'required',
                'integer',
                'min:0',
                'max:4294967295',
            ],

            'service_type' => [
                'required',
                Rule::in([
                    'oil_change',
                    'tune_up',
                    'routine',
                    'tires',
                    'brakes',
                    'other',
                ]),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'workshop_name' => [
                'nullable',
                'string',
                'max:150',
            ],

            'cost' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999.99',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ];
    }
}
