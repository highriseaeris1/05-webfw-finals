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
            'q.string' => 'Kata kunci pencarian harus berupa teks.',
            'q.max' => 'Kata kunci pencarian maksimal 100 karakter.',
            'kategori_id.integer' => 'Kategori yang dipilih tidak valid.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'status.in' => 'Status yang dipilih tidak valid.',
            'lokasi.string' => 'Lokasi penemuan tidak valid.',
            'lokasi.max' => 'Lokasi penemuan maksimal 150 karakter.',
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
            'status' => 'status',
            'lokasi' => 'lokasi penemuan',
        ];
    }
}
