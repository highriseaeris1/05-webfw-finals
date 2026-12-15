<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ImportArsipRequest extends FormRequest
{
    /**
     * Rute arsip sudah dilindungi middleware peran Admin.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Berkas ZIP dibatasi 25 MB; validasi isi arsip dilakukan layanan.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'arsip' => ['required', 'file', 'mimes:zip', 'max:25600'],
            'mode' => ['required', 'in:timpa,abaikan'],
            'sertakan_permintaan' => ['sometimes', 'boolean'],
            'kata_sandi' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Checkbox yang tidak dicentang tidak terkirim; samakan ke boolean.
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
