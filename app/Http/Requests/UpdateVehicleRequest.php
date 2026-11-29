<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleRequest extends FormRequest
{
    /**
     * Memastikan pengguna sudah login dan boleh mengirim permintaan.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi perubahan data kendaraan.
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'brand' => [
                'required',
                'string',
                'max:100',
            ],

            'model' => [
                'required',
                'string',
                'max:100',
            ],

            'vehicle_type' => [
                'required',
                Rule::in(['motor', 'car', 'other']),
            ],

            'plate_number' => [
                'nullable',
                'string',
                'max:20',
            ],

            'year' => [
                'nullable',
                'integer',
                'between:1900,' . (date('Y') + 1),
            ],

            'current_odometer' => [
                'required',
                'integer',
                'min:0',
                'max:4294967295',
            ],

            'purchase_date' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama kendaraan wajib diisi.',
            'brand.required' => 'Merek kendaraan wajib diisi.',
            'model.required' => 'Model kendaraan wajib diisi.',
            'vehicle_type.required' => 'Tipe kendaraan wajib dipilih.',
            'vehicle_type.in' => 'Tipe kendaraan tidak valid.',
            'year.between' => 'Tahun kendaraan tidak valid.',
            'current_odometer.required' => 'Kilometer kendaraan wajib diisi.',
            'current_odometer.min' => 'Kilometer tidak boleh kurang dari 0.',
            'purchase_date.before_or_equal' => 'Tanggal pembelian tidak boleh melebihi hari ini.',
        ];
    }
}
