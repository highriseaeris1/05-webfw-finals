<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    /**
     * Rute pembuatan akun sudah dilindungi middleware peran Admin.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi data akun baru.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
            'role' => ['required', Rule::in([UserRole::Admin->value, UserRole::Pengawas->value])],
        ];
    }

    /**
     * Rapikan input teks agar spasi di awal atau akhir tidak tersimpan.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->input('name')) ? trim($this->input('name')) : $this->input('name'),
            'username' => is_string($this->input('username')) ? trim($this->input('username')) : $this->input('username'),
            'email' => is_string($this->input('email')) ? trim($this->input('email')) : $this->input('email'),
        ]);
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('validation.required', ['attribute' => __('validation.attributes.name')]),
            'name.string' => __('validation.string', ['attribute' => __('validation.attributes.name')]),
            'name.max' => __('validation.custom.name.max', ['max' => 255]),
            'username.required' => __('validation.required', ['attribute' => __('validation.attributes.username')]),
            'username.string' => __('validation.string', ['attribute' => __('validation.attributes.username')]),
            'username.max' => __('validation.custom.username.max', ['max' => 255]),
            'username.unique' => __('validation.custom.username.unique'),
            'email.required' => __('validation.required', ['attribute' => __('validation.attributes.email')]),
            'email.string' => __('validation.string', ['attribute' => __('validation.attributes.email')]),
            'email.email' => __('validation.custom.email.email'),
            'email.max' => __('validation.custom.email.max', ['max' => 255]),
            'email.unique' => __('validation.custom.email.unique'),
            'password.required' => __('validation.custom.password.required'),
            'password.string' => __('validation.custom.password.string'),
            'password.min' => __('validation.custom.password.min', ['min' => 8]),
            'password.confirmed' => __('validation.custom.password.confirmed'),
            'role.required' => __('validation.required', ['attribute' => __('validation.attributes.role')]),
            'role.in' => __('validation.custom.role.in'),
        ];
    }
}
