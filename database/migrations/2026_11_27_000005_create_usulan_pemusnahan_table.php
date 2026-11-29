<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Simpan usulan pemusnahan dari Admin yang harus disetujui Pengawas.
     */
    public function up(): void
    {
        Schema::create('usulan_pemusnahan', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('barang_id')->constrained('barang')->restrictOnDelete();
            $table->foreignId('diajukan_oleh')->constrained('users')->restrictOnDelete();
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users')->restrictOnDelete();
            $table->enum('status', ['diajukan', 'disetujui', 'ditolak'])->default('diajukan');
            $table->text('alasan')->nullable();
            $table->text('alasan_pengawas')->nullable();
            $table->dateTime('tanggal_pengajuan');
            $table->dateTime('tanggal_keputusan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usulan_pemusnahan');
    }
};
