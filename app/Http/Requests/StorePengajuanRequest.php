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
            'nama_pemohon.required' => __('validation.required', ['attribute' => __('validation.attributes.nama_pemohon')]),
            'nama_pemohon.max' => __('validation.max.string', ['attribute' => __('validation.attributes.nama_pemohon'), 'max' => 100]),
            'email.required' => __('validation.required', ['attribute' => __('validation.attributes.email')]),
            'email.email' => 'Format email tidak valid.',
            'email.max' => __('validation.max.string', ['attribute' => __('validation.attributes.email'), 'max' => 100]),
            'npm_nik.required' => __('validation.required', ['attribute' => __('validation.attributes.npm_nik')]),
            'npm_nik.max' => __('validation.max.string', ['attribute' => __('validation.attributes.npm_nik'), 'max' => 20]),
            'foto_identitas.required' => __('validation.required', ['attribute' => __('validation.attributes.foto_identitas')]),
            'foto_identitas.file' => __('validation.file', ['attribute' => __('validation.attributes.foto_identitas')]),
            'foto_identitas.image' => __('validation.image', ['attribute' => __('validation.attributes.foto_identitas')]),
            'foto_identitas.mimes' => __('validation.custom.foto_identitas.mimes'),
            'foto_identitas.max' => __('validation.custom.foto_identitas.max'),
            'foto_identitas.dimensions' => __('validation.custom.foto_identitas.dimensions'),
            'foto_selfie.required' => __('validation.required', ['attribute' => __('validation.attributes.foto_selfie')]),
            'foto_selfie.file' => __('validation.file', ['attribute' => __('validation.attributes.foto_selfie')]),
            'foto_selfie.image' => __('validation.image', ['attribute' => __('validation.attributes.foto_selfie')]),
            'foto_selfie.mimes' => __('validation.custom.foto_selfie.mimes'),
            'foto_selfie.max' => __('validation.custom.foto_selfie.max'),
            'foto_selfie.dimensions' => __('validation.custom.foto_selfie.dimensions'),
            'persetujuan.accepted' => __('validation.custom.persetujuan.accepted'),
        ];
    }
}
