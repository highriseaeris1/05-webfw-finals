<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel sequence agar kode resi dan nomor permintaan tidak bentrok saat pengajuan bersamaan.
     */
    public function up(): void
    {
        Schema::create('kode_permintaan_sequences', function (Blueprint $table): void {
            $table->id();
            $table->string('scope', 40)->unique();
            $table->unsignedBigInteger('urutan')->default(0);
        });
    }

    /**
     * Hapus tabel sequence saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('kode_permintaan_sequences');
    }
};
