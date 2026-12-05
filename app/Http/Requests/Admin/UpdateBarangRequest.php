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
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.integer' => 'Kategori tidak valid.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.string' => 'Nama barang tidak valid.',
            'nama_barang.max' => 'Nama barang maksimal :max karakter.',
            'nama_penemu.string' => 'Nama penemu tidak valid.',
            'nama_penemu.max' => 'Nama penemu maksimal :max karakter.',
            'lokasi_penemuan.string' => 'Lokasi penemuan tidak valid.',
            'lokasi_penemuan.max' => 'Lokasi penemuan maksimal :max karakter.',
            'tanggal_ditemukan.required' => 'Tanggal ditemukan wajib diisi.',
            'tanggal_ditemukan.date' => 'Format tanggal ditemukan tidak valid.',
            'tanggal_ditemukan.before_or_equal' => 'Tanggal ditemukan tidak boleh melebihi hari ini.',
            'deskripsi.required' => 'Deskripsi barang wajib diisi.',
            'deskripsi.string' => 'Deskripsi barang tidak valid.',
            'deskripsi.max' => 'Deskripsi barang maksimal :max karakter.',
            'foto.required' => 'Foto barang wajib diunggah karena barang ini belum memiliki foto.',
            'foto.file' => 'Foto harus berupa berkas yang diunggah.',
            'foto.image' => 'Foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'foto.dimensions' => 'Ukuran gambar harus 300–4000 piksel per sisi.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'kategori_id' => 'kategori',
            'nama_barang' => 'nama barang',
            'nama_penemu' => 'nama penemu',
            'lokasi_penemuan' => 'lokasi penemuan',
            'tanggal_ditemukan' => 'tanggal ditemukan',
            'deskripsi' => 'deskripsi barang',
            'foto' => 'foto barang',
        ];
    }
}
