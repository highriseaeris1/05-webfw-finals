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
            'kode_resi' => ['nullable', 'string', 'regex:/^LF-\d{8}-\d{4}$/i', 'max:20'],
        ];
    }

    /**
     * Samakan format input agar kode resi huruf kecil dan spasi tetap diterima.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('kode_resi'))) {
            $this->merge([
                'kode_resi' => strtoupper(trim($this->input('kode_resi'))),
            ]);
        }
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_resi.string' => __('validation.string'),
            'kode_resi.regex' => __('messages.error.receipt_invalid_format'),
            'kode_resi.max' => __('validation.max.string', ['attribute' => __('validation.attributes.kode_resi'), 'max' => 20]),
        ];
    }
}
