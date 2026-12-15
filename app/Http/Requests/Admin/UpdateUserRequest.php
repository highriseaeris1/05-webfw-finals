<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Rute pembaruan akun sudah dilindungi middleware peran Admin.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi perubahan data akun.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user)],
            'role' => [
                'required',
                Rule::in([UserRole::Admin->value, UserRole::Pengawas->value]),
                function (string $attribute, mixed $value, Closure $fail) use ($user): void {
                    // Admin tidak boleh menurunkan perannya sendiri agar tidak terkunci dari panel.
                    if ($user instanceof User && $user->is($this->user()) && $value !== UserRole::Admin->value) {
                        $fail(__('messages.error.cannot_change_own_role'));
                    }
                },
            ],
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
            'role.required' => __('validation.required', ['attribute' => __('validation.attributes.role')]),
            'role.in' => __('validation.custom.role.in'),
        ];
    }
}
