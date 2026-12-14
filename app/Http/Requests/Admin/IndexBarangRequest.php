<?php

namespace App\Http\Requests\Admin;

use App\Enums\StatusBarang;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexBarangRequest extends FormRequest
{
    /**
     * Rute daftar barang sudah dilindungi middleware peran Admin.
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
            'q' => ['nullable', 'string', 'max:100'],
            'kategori_id' => ['nullable', 'integer', 'exists:kategori,id'],
            'status' => [
                'nullable',
                Rule::in(array_map(
                    fn (StatusBarang $status): string => $status->value,
                    StatusBarang::cases(),
                )),
            ],
            'lokasi' => ['nullable', 'string', 'max:150'],
        ];
    }

    /**
     * Rapikan spasi kata kunci dan lokasi sebelum divalidasi.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'q' => is_string($this->input('q')) ? trim($this->input('q')) : $this->input('q'),
            'lokasi' => is_string($this->input('lokasi')) ? trim($this->input('lokasi')) : $this->input('lokasi'),
        ]);
    }

    /**
     * Kembalikan filter tidak valid ke daftar bersih agar tidak terjadi redirect berulang.
     */
    protected function getRedirectUrl(): string
    {
        return route('admin.barang.index');
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'q.string' => __('validation.string', ['attribute' => __('validation.attributes.q')]),
            'q.max' => __('validation.max.string', ['attribute' => __('validation.attributes.q'), 'max' => 100]),
            'kategori_id.integer' => __('validation.integer', ['attribute' => __('validation.attributes.kategori_id')]),
            'kategori_id.exists' => __('validation.exists', ['attribute' => __('validation.attributes.kategori_id')]),
            'status.in' => 'Status yang dipilih tidak valid.',
            'lokasi.string' => __('validation.string', ['attribute' => __('validation.attributes.lokasi')]),
            'lokasi.max' => __('validation.max.string', ['attribute' => __('validation.attributes.lokasi'), 'max' => 150]),
        ];
    }
}
