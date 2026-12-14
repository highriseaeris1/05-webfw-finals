<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKategoriRequest extends FormRequest
{
    /**
     * Rute kategori sudah dilindungi middleware peran Admin.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'nama_kategori' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kategori', 'nama_kategori')->ignore($this->route('kategori')),
            ],
        ];
    }

    /**
     * Rapikan spasi berlebih sebelum validasi dijalankan.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nama_kategori' => is_string($this->input('nama_kategori'))
                ? trim($this->input('nama_kategori'))
                : $this->input('nama_kategori'),
        ]);
    }
}
