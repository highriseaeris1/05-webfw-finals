<?php

namespace App\Http\Requests\Auth;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Semua pengunjung boleh mencoba login; pembatasan dilakukan saat verifikasi kredensial.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi dasar untuk formulir login.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'identifier' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Rapikan input agar spasi di awal atau akhir tidak menggagalkan login.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('identifier'))) {
            $this->merge([
                'identifier' => trim($this->input('identifier')),
            ]);
        }
    }

    /**
     * Verifikasi kredensial lalu pastikan akun aktif dan berperan staf.
     *
     * @throws ValidationException
     */
    /**
     * Kunci percobaan gagal per kombinasi identifier dan alamat IP.
     * Throttle rute membatasi per IP saja, sedangkan kunci ini juga
     * menahan serangan terdistribusi terhadap satu akun yang sama.
     */
    public function kunciPercobaan(): string
    {
        return 'login:'.Str::lower((string) $this->input('identifier')).'|'.(string) $this->ip();
    }

    /**
     * Batas percobaan lintas IP agar satu akun tidak bisa diserang dari banyak IP sekaligus.
     */
    public function kunciPercobaanAkun(): string
    {
        return 'login-account:'.Str::lower((string) $this->input('identifier'));
    }

    public function authenticate(): void
    {
        $identifier = (string) $this->input('identifier');
        $password = (string) $this->input('password');
        $kunci = $this->kunciPercobaan();
        $kunciAkun = $this->kunciPercobaanAkun();

        if (RateLimiter::tooManyAttempts($kunci, 5) || RateLimiter::tooManyAttempts($kunciAkun, 15)) {
            throw ValidationException::withMessages([
                'auth' => __('messages.error.auth_too_many_attempts'),
            ]);
        }

        // Coba kolom yang paling mungkin lebih dulu, lalu kolom lainnya agar username
        // yang berbentuk email maupun email domain lokal tetap dapat dipakai untuk login.
        $fields = filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? ['email', 'username']
            : ['username', 'email'];

        $berhasil = false;

        $ingatSaya = $this->boolean('remember');

        foreach ($fields as $field) {
            if (Auth::attempt([$field => $identifier, 'password' => $password], $ingatSaya)) {
                $berhasil = true;
                break;
            }
        }

        if (! $berhasil) {
            RateLimiter::hit($kunci, 900);
            RateLimiter::hit($kunciAkun, 900);

            throw ValidationException::withMessages([
                'auth' => __('messages.error.auth_credentials_invalid'),
            ]);
        }

        $user = Auth::user();

        RateLimiter::clear($kunci);
        RateLimiter::clear($kunciAkun);

        if (! $user->isActive()) {
            Auth::logout();

            throw ValidationException::withMessages([
                'auth' => __('messages.error.auth_account_inactive'),
            ]);
        }

        // Ambil nilai mentah agar akun dengan role di luar enum tetap ditolak dengan pesan yang jelas.
        $role = $user->getRawOriginal('role');
        $allowedRoles = [UserRole::Admin->value, UserRole::Pengawas->value];

        if (! in_array($role, $allowedRoles, true)) {
            Auth::logout();

            throw ValidationException::withMessages([
                'auth' => __('messages.error.auth_no_panel_access'),
            ]);
        }
    }
}
