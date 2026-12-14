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
}
