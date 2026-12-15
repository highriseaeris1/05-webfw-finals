<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'password', 'role', 'is_active', 'password_reset_started_at', 'active_session_id'])]
#[Hidden(['password', 'remember_token', 'active_session_id'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
            'password_reset_started_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isPengawas(): bool
    {
        return $this->role === UserRole::Pengawas;
    }

    public function isActive(): bool
    {
        return $this->is_active;
    }

    /**
     * Reset kata sandi oleh Admin hanya aktif 30 menit sejak dimulai.
     * Selama aktif, pengguna wajib mengganti kata sandi saat login.
     */
    public function passwordResetAktif(): bool
    {
        return $this->password_reset_started_at !== null
            && $this->password_reset_started_at->isAfter(now()->subMinutes(30));
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Sidik jari singkat email agar cache avatar otomatis segar ketika email diperbarui.
     */
    public function avatarCacheFingerprint(): string
    {
        return substr(
            hash('sha256', strtolower(trim((string) $this->email))),
            0,
            12
        );
    }

    /**
     * Inisial satu huruf sebagai placeholder ketika foto avatar tidak tersedia.
     */
    public function avatarInitial(): string
    {
        $nama = trim((string) $this->name);

        return $nama === '' ? '?' : mb_strtoupper(mb_substr($nama, 0, 1));
    }

    /**
     * URL dashboard utama sesuai peran pengguna agar tidak terduplikasi di controller dan middleware.
     */
    public function dashboardRoute(): string
    {
        return $this->isAdmin()
            ? route('admin.dashboard')
            : route('pengawas.dashboard');
    }
}
