<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class BerkasPengajuanService
{
    // Disk local berakar di storage/app/private, jadi berkas tidak dapat diakses publik.
    private const DISK = 'local';

    private const FOLDER_IDENTITAS = 'pengajuan/identitas';

    private const FOLDER_SELFIE = 'pengajuan/selfie';

    public function simpanIdentitas(UploadedFile $berkas): string
    {
        return $this->simpan($berkas, self::FOLDER_IDENTITAS);
    }

    public function simpanSelfie(UploadedFile $berkas): string
    {
        return $this->simpan($berkas, self::FOLDER_SELFIE);
    }

    public function hapus(?string $path): void
    {
        if ($path !== null && $path !== '') {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    private function simpan(UploadedFile $berkas, string $folder): string
    {
        // Berkas disimpan di disk privat; viewer admin ada di BerkasPermintaanController.
        $path = $berkas->store($folder, self::DISK);

        if ($path === false) {
            throw new RuntimeException(__('messages.error.file_store_failed'));
        }

        return $path;
    }
}
