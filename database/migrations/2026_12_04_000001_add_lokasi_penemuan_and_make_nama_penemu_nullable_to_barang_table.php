<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan lokasi penemuan dan izinkan nama penemu kosong.
     */
    public function up(): void
    {
        Schema::table('barang', function (Blueprint $table): void {
            // Nama penemu boleh kosong untuk penyerahan anonim atau data lama.
            $table->string('nama_penemu', 100)->nullable()->change();

            // Lokasi hanya dipakai admin; nullable agar data lama tetap valid.
            $table->string('lokasi_penemuan', 150)->nullable()->after('nama_penemu');
        });
    }

    /**
     * Kembalikan skema barang ke kondisi sebelumnya.
     */
    public function down(): void
    {
        Schema::table('barang', function (Blueprint $table): void {
            $table->dropColumn('lokasi_penemuan');
            $table->string('nama_penemu', 100)->nullable(false)->change();
        });
    }
};
