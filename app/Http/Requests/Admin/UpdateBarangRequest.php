<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UpdateBarangRequest extends FormRequest
{
    /**
     * Rute barang sudah dilindungi middleware peran Admin.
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
        // Perubahan status barang tidak dilakukan lewat form edit master, melainkan melalui StatusBarangService.
        return [
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'nama_barang' => ['required', 'string', 'max:100'],
            'nama_penemu' => ['nullable', 'string', 'max:100'],
            'lokasi_penemuan' => ['nullable', 'string', 'max:150'],
            'tanggal_ditemukan' => ['required', 'date', 'before_or_equal:today'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'foto' => [
                Rule::requiredIf(function (): bool {
                    $barang = $this->route('barang');

                    // Foto wajib diunggah bila kolom kosong atau berkas lama sudah tidak ada di disk.
                    return $barang === null
                        || $barang->foto === null
                        || ! Storage::disk('public')->exists($barang->foto);
                }),
                'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:min_width=300,min_height=300,max_width=4000,max_height=4000',
            ],
        ];
    }

    /**
     * Rapikan spasi teks dan ubah string kosong foto menjadi null.
     */
    protected function prepareForValidation(): void
    {
        $foto = $this->input('foto');

        $this->merge([
            'nama_barang' => is_string($this->input('nama_barang')) ? trim($this->input('nama_barang')) : $this->input('nama_barang'),
            'nama_penemu' => is_string($this->input('nama_penemu')) ? trim($this->input('nama_penemu')) : $this->input('nama_penemu'),
            'lokasi_penemuan' => is_string($this->input('lokasi_penemuan')) ? trim($this->input('lokasi_penemuan')) : $this->input('lokasi_penemuan'),
            'deskripsi' => is_string($this->input('deskripsi')) ? trim($this->input('deskripsi')) : $this->input('deskripsi'),
        ]);

        if (is_string($foto) && trim($foto) === '') {
            $this->merge(['foto' => null]);
        }
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kategori_id.required' => __('validation.required', ['attribute' => __('validation.attributes.kategori_id')]),
            'kategori_id.integer' => __('validation.integer', ['attribute' => __('validation.attributes.kategori_id')]),
            'kategori_id.exists' => __('validation.exists', ['attribute' => __('validation.attributes.kategori_id')]),
            'nama_barang.required' => __('validation.required', ['attribute' => __('validation.attributes.nama_barang')]),
            'nama_barang.string' => __('validation.string', ['attribute' => __('validation.attributes.nama_barang')]),
            'nama_barang.max' => __('validation.max.string', ['attribute' => __('validation.attributes.nama_barang'), 'max' => 100]),
            'nama_penemu.string' => __('validation.string', ['attribute' => __('validation.attributes.nama_penemu')]),
            'nama_penemu.max' => __('validation.max.string', ['attribute' => __('validation.attributes.nama_penemu'), 'max' => 100]),
            'lokasi_penemuan.string' => __('validation.string', ['attribute' => __('validation.attributes.lokasi_penemuan')]),
            'lokasi_penemuan.max' => __('validation.max.string', ['attribute' => __('validation.attributes.lokasi_penemuan'), 'max' => 150]),
            'tanggal_ditemukan.required' => __('validation.required', ['attribute' => __('validation.attributes.tanggal_ditemukan')]),
            'tanggal_ditemukan.date' => __('validation.date', ['attribute' => __('validation.attributes.tanggal_ditemukan')]),
            'tanggal_ditemukan.before_or_equal' => __('validation.before_or_equal', ['attribute' => __('validation.attributes.tanggal_ditemukan'), 'date' => __('validation.attributes.tanggal_ditemukan')]),
            'deskripsi.required' => __('validation.required', ['attribute' => __('validation.attributes.deskripsi')]),
            'deskripsi.string' => __('validation.string', ['attribute' => __('validation.attributes.deskripsi')]),
            'deskripsi.max' => __('validation.max.string', ['attribute' => __('validation.attributes.deskripsi'), 'max' => 2000]),
            'foto.required' => __('messages.validation_custom.barang_photo_required_when_missing'),
            'foto.file' => __('validation.custom.foto.file'),
            'foto.image' => __('validation.custom.foto.image'),
            'foto.mimes' => __('validation.custom.foto.mimes'),
            'foto.max' => __('validation.custom.foto.max'),
            'foto.dimensions' => __('validation.custom.foto.dimensions'),
        ];
    }
}
