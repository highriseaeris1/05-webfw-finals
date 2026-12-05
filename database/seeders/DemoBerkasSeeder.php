<?php

namespace Database\Seeders;

use App\Models\Permintaan;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DemoBerkasSeeder extends Seeder
{
    /**
     * Buat berkas identitas dan selfie contoh agar viewer Admin dapat diuji.
     */
    public function run(): void
    {
        // Seeder demo tidak boleh dijalankan langsung di produksi.
        if (app()->environment('production')) {
            $this->command?->warn('Seeder demo dilewati di lingkungan production.');

            return;
        }

        $disk = Storage::disk('local');

        Permintaan::query()
            ->get(['nama_pemohon', 'foto_identitas', 'foto_selfie'])
            ->each(function (Permintaan $permintaan) use ($disk): void {
                $this->buatBerkas($disk, $permintaan->foto_identitas, 'CONTOH KTP/KTM', $permintaan->nama_pemohon);
                $this->buatBerkas($disk, $permintaan->foto_selfie, 'CONTOH SELFIE', $permintaan->nama_pemohon);
            });
    }

    private function buatBerkas(Filesystem $disk, ?string $path, string $judul, string $nama): void
    {
        if ($path === null || $path === '' || $disk->exists($path)) {
            return;
        }

        $disk->put($path, $this->gambarContoh($judul, $nama));
    }

    /**
     * Hasilkan gambar JPEG sederhana tanpa menyimpan berkas biner di repositori.
     */
    private function gambarContoh(string $judul, string $nama): string
    {
        $lebar = 800;
        $tinggi = 500;
        $gambar = imagecreatetruecolor($lebar, $tinggi);

        // Palet mengikuti mockup agar berkas contoh konsisten dengan tampilan aplikasi.
        $latar = imagecolorallocate($gambar, 232, 238, 246);
        $tinta = imagecolorallocate($gambar, 27, 36, 48);
        $redup = imagecolorallocate($gambar, 107, 118, 133);
        $garis = imagecolorallocate($gambar, 31, 58, 95);

        imagefill($gambar, 0, 0, $latar);
        imagerectangle($gambar, 24, 24, $lebar - 25, $tinggi - 25, $garis);

        imagestring($gambar, 5, 48, 56, $judul, $tinta);
        imagestring($gambar, 4, 48, 104, 'Data contoh untuk demonstrasi Lost and Found Fasilkom', $redup);
        imagestring($gambar, 4, 48, 136, 'Nama pemohon: '.$nama, $tinta);
        imagestring($gambar, 3, 48, 176, 'Berkas ini bukan identitas asli dan hanya dipakai untuk pengujian.', $redup);

        ob_start();
        imagejpeg($gambar, null, 85);
        $isi = (string) ob_get_clean();

        imagedestroy($gambar);

        return $isi;
    }
}
