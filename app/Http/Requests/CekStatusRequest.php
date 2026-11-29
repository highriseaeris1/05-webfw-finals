<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CekStatusRequest extends FormRequest
{
    /**
     * Halaman cek status bersifat publik; siapa pun yang memegang kode resi boleh mengecek.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kode_resi' => ['nullable', 'string', 'max:20'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_resi.string' => 'Kode resi tidak valid.',
            'kode_resi.max' => 'Kode resi maksimal 20 karakter.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'kode_resi' => 'kode resi',
        ];
    }
}
