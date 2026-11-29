<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Simpan waktu persetujuan pemohon atas pemrosesan data identitas.
     */
    public function up(): void
    {
        Schema::table('permintaan', function (Blueprint $table): void {
            $table->timestamp('consent_at')->nullable()->after('tanggal_pengajuan');
        });
    }

    /**
     * Hapus kolom persetujuan saat rollback.
     */
    public function down(): void
    {
        Schema::table('permintaan', function (Blueprint $table): void {
            $table->dropColumn('consent_at');
        });
    }
};
