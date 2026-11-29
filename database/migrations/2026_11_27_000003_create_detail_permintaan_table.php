<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel detail transaksi permintaan.
     */
    public function up(): void
    {
        Schema::create('detail_permintaan', function (Blueprint $table): void {
            $table->id();
            // Restrict mencegah induk dihapus selama masih punya detail, agar riwayat transaksi tetap utuh.
            $table->foreignId('permintaan_id')->constrained('permintaan')->restrictOnDelete();
            $table->foreignId('barang_id')->constrained('barang')->restrictOnDelete();
            $table->unique(['permintaan_id', 'barang_id']);
        });
    }

    /**
     * Hapus tabel detail transaksi permintaan saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_permintaan');
    }
};
