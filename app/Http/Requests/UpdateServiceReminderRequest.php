<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceReminderRequest extends FormRequest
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

            'title' => [
                'required',
                'string',
                'max:150',
            ],

            'reminder_type' => [
                'required',
                Rule::in([
                    'date',
                    'odometer',
                    'both',
                ]),
            ],

            'target_date' => [
                'nullable',
                'date',
                'after_or_equal:today',
                'required_if:reminder_type,date,both',
            ],

            'target_odometer' => [
                'nullable',
                'integer',
                'min:0',
                'max:4294967295',
                'required_if:reminder_type,odometer,both',
            ],

            'threshold_days' => [
                'required',
                'integer',
                'min:0',
                'max:3650',
            ],

            'threshold_km' => [
                'required',
                'integer',
                'min:0',
                'max:4294967295',
            ],

            'is_active' => [
                'sometimes',
                'boolean',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'vehicle_id.required' => 'Kendaraan wajib dipilih.',
            'title.required' => 'Judul pengingat wajib diisi.',
            'reminder_type.required' => 'Jenis pengingat wajib dipilih.',
            'reminder_type.in' => 'Jenis pengingat tidak valid.',
            'target_date.required_if' => 'Tanggal target wajib diisi.',
            'target_date.after_or_equal' => 'Tanggal target tidak boleh sebelum hari ini.',
            'target_odometer.required_if' => 'Target odometer wajib diisi.',
            'threshold_days.required' => 'Batas pengingat hari wajib diisi.',
            'threshold_km.required' => 'Batas pengingat kilometer wajib diisi.',
        ];
    }
}
