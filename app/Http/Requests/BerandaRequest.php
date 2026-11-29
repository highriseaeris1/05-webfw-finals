<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BerandaRequest extends FormRequest
{
    /**
     * Beranda publik; pengunjung tidak perlu memiliki akun.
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
            'q' => ['nullable', 'string', 'max:100'],
            'kategori_id' => ['nullable', 'integer', 'exists:kategori,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'q.string' => 'Kata kunci pencarian harus berupa teks.',
            'q.max' => 'Kata kunci pencarian maksimal 100 karakter.',
            'kategori_id.integer' => 'Kategori yang dipilih tidak valid.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'q' => 'kata kunci',
            'kategori_id' => 'kategori',
        ];
    }
}
