<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    /**
     * Semua pengguna yang sudah login boleh mengubah kata sandinya sendiri.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi ubah kata sandi.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        // Saat reset aktif oleh Admin, pengguna belum tentu tahu kata sandi
        // lama yang sah (atau justru itulah yang direset); cukup wajibkan
        // kata sandi baru. Di luar reset, kata sandi lama wajib benar.
        $currentRules = $this->user()?->passwordResetAktif()
            ? ['nullable', 'string']
            : ['required', 'string', 'current_password'];

        return [
            'current_password' => $currentRules,
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'current_password.required' => 'Kata sandi lama wajib diisi.',
            'current_password.string' => __('validation.string', ['attribute' => __('validation.attributes.current_password')]),
            'current_password.current_password' => __('validation.current_password'),
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.string' => __('validation.string', ['attribute' => __('validation.attributes.password')]),
            'password.min' => 'Kata sandi baru minimal :min karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ];
    }
}
