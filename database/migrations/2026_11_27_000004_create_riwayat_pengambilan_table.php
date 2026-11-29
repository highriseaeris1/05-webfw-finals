<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Catat penyerahan barang kepada pemohon sebagai riwayat permanen.
     */
    public function up(): void
    {
        Schema::create('riwayat_pengambilan', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('permintaan_id')->constrained('permintaan')->restrictOnDelete();
            $table->foreignId('barang_id')->constrained('barang')->restrictOnDelete();
            $table->foreignId('admin_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('tanggal_diambil');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pengambilan');
    }
};
