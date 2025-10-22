<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreLocationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Kita izinkan semua request yang masuk, karena otorisasi
        // akan kita cek berdasarkan device_id yang terdaftar, bukan user yang login.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // device_id wajib ada, harus berupa string, maksimal 50 karakter,
            // dan harus sudah terdaftar di tabel 'devices' kolom 'device_id'
            'device_id' => 'required|string|max:50|exists:devices,device_id',

            // latitude wajib ada, harus angka, dan nilainya antara -90 s/d 90
            'latitude'  => 'required|numeric|between:-90,90',

            // longitude wajib ada, harus angka, dan nilainya antara -180 s/d 180
            'longitude' => 'required|numeric|between:-180,180',
        ];
    }
}