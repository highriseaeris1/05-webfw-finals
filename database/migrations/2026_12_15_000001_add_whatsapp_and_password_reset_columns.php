<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom nomor WhatsApp opsional dan penanda reset kata sandi.
     * Reset kadaluarsa 30 menit; nilainya sendiri tidak disimpan —
     * hanya waktu dimulainya reset aktif yang dicatat.
     */
    public function up(): void
    {
        Schema::table('permintaan', function (Blueprint $table): void {
            $table->string('nomor_whatsapp', 20)->nullable()->after('email');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dateTime('password_reset_started_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('permintaan', function (Blueprint $table): void {
            $table->dropColumn('nomor_whatsapp');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('password_reset_started_at');
        });
    }
};
