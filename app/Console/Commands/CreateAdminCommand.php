<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create
        {--name= : Nama lengkap Admin}
        {--username= : Username Admin}
        {--email= : Email Admin}
        {--password= : Kata sandi Admin (minimal 8 karakter)}';

    protected $description = 'Buat akun Admin pertama/baru untuk lingkungan produksi';

    public function handle(): int
    {
        // Di produksi, kata sandi wajib lewat prompt agar tidak tersimpan di riwayat shell.
        // Periksa sebelum prompt lain agar perintah yang ditolak tidak meminta data sia-sia.
        if ($this->option('password') !== null && app()->environment('production')) {
            $this->error('Opsi --password tidak diizinkan di produksi. Masukkan kata sandi melalui prompt.');

            return self::FAILURE;
        }

        $name = $this->option('name') ?: $this->ask('Nama lengkap Admin');
        $username = $this->option('username') ?: $this->ask('Username Admin');
        $email = $this->option('email') ?: $this->ask('Email Admin');
        $password = $this->option('password') ?: $this->secret('Kata sandi Admin (minimal 8 karakter)');

        $validator = Validator::make([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);

        $this->info("Admin {$username} berhasil dibuat.");

        return self::SUCCESS;
    }
}
