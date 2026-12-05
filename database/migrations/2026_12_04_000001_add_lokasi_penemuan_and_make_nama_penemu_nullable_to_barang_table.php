<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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

        $this->pastikanCheckStatusSqlite();
    }

    /**
     * Kembalikan skema barang ke kondisi sebelumnya.
     */
    public function down(): void
    {
        // Isi dulu nama penemu yang kosong agar kolom bisa dikembalikan menjadi wajib.
        DB::table('barang')->whereNull('nama_penemu')->update(['nama_penemu' => '']);

        Schema::table('barang', function (Blueprint $table): void {
            $table->string('nama_penemu', 100)->nullable(false)->change();
        });

        // Hapus kolom terakhir agar rollback tidak meninggalkan skema setengah jadi.
        Schema::table('barang', function (Blueprint $table): void {
            $table->dropColumn('lokasi_penemuan');
        });

        $this->pastikanCheckStatusSqlite();
    }

    /**
     * Laravel membangun ulang tabel SQLite saat change(), sehingga CHECK enum status hilang.
     * Pasang kembali definisi enum agar constraint status tetap terjaga di lingkungan SQLite.
     */
    private function pastikanCheckStatusSqlite(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            return;
        }

        Schema::table('barang', function (Blueprint $table): void {
            $table->enum('status', ['tersedia', 'diajukan', 'terambil', 'dimusnahkan'])
                ->default('tersedia')
                ->change();
        });
    }
};
