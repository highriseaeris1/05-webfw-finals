<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePengajuanRequest extends FormRequest
{
    /**
     * Form ini publik, jadi siapa pun boleh mengajukan pengambilan barang.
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
            'nama_pemohon' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'npm_nik' => ['required', 'string', 'max:20'],
            'foto_identitas' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:2048', 'dimensions:min_width=300,min_height=300,max_width=4000,max_height=4000'],
            'foto_selfie' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:2048', 'dimensions:min_width=300,min_height=300,max_width=4000,max_height=4000'],
            'persetujuan' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_pemohon.required' => 'Nama pemohon wajib diisi.',
            'nama_pemohon.max' => 'Nama pemohon maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 100 karakter.',
            'npm_nik.required' => 'NPM atau NIK wajib diisi.',
            'npm_nik.max' => 'NPM atau NIK maksimal 20 karakter.',
            'foto_identitas.required' => 'Foto KTP atau KTM wajib diunggah.',
            'foto_identitas.file' => 'Foto KTP atau KTM harus berupa berkas.',
            'foto_identitas.image' => 'Foto KTP atau KTM harus berupa gambar yang valid.',
            'foto_identitas.mimes' => 'Foto KTP atau KTM harus berformat JPG, JPEG, atau PNG.',
            'foto_identitas.max' => 'Foto KTP atau KTM maksimal 2048 KB.',
            'foto_identitas.dimensions' => 'Foto KTP atau KTM harus berukuran 300–4000 piksel per sisi.',
            'foto_selfie.required' => 'Foto selfie wajib diunggah.',
            'foto_selfie.file' => 'Foto selfie harus berupa berkas.',
            'foto_selfie.image' => 'Foto selfie harus berupa gambar yang valid.',
            'foto_selfie.mimes' => 'Foto selfie harus berformat JPG, JPEG, atau PNG.',
            'foto_selfie.max' => 'Foto selfie maksimal 2048 KB.',
            'foto_selfie.dimensions' => 'Foto selfie harus berukuran 300–4000 piksel per sisi.',
            'persetujuan.accepted' => 'Anda harus menyetujui pemberitahuan pemrosesan data identitas.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama_pemohon' => 'nama pemohon',
            'email' => 'email',
            'npm_nik' => 'NPM atau NIK',
            'foto_identitas' => 'foto KTP atau KTM',
            'foto_selfie' => 'foto selfie',
            'persetujuan' => 'persetujuan privasi',
        ];
    }
}
