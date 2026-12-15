<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class EksporArsipRequest extends FormRequest
{
    /**
     * Rute arsip sudah dilindungi middleware peran Admin.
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
            'sertakan_permintaan' => ['sometimes', 'boolean'],
            'kata_sandi' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Samakan boolean checkbox dan kosongkan sandi yang hanya berisi spasi.
     */
    protected function prepareForValidation(): void
    {
        $kataSandi = $this->input('kata_sandi');

        $this->merge([
            'sertakan_permintaan' => $this->boolean('sertakan_permintaan'),
            'kata_sandi' => is_string($kataSandi) && trim($kataSandi) !== '' ? trim($kataSandi) : null,
        ]);
    }
}
