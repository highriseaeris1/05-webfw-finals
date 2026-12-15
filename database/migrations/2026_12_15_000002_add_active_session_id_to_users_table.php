<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah penanda sesi aktif tunggal agar satu akun hanya aktif di satu perangkat.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('active_session_id', 100)
                ->nullable()
                ->after('password_reset_started_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('active_session_id');
        });
    }
};
