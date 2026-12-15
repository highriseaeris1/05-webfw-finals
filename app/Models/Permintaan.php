<?php

namespace App\Models;

use App\Enums\StatusPermintaan;
use Database\Factories\PermintaanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Permintaan extends Model
{
    /** @use HasFactory<PermintaanFactory> */
    use HasFactory;

    protected $table = 'permintaan';

    protected $fillable = [
        'nomor_permintaan',
        'kode_resi',
        'nama_pemohon',
        'email',
        'nomor_whatsapp',
        'npm_nik',
        'foto_identitas',
        'foto_selfie',
        'status',
        'alasan_admin',
        'tanggal_pengajuan',
        'consent_at',
        'diproses_oleh',
        'tanggal_diproses',
    ];

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => StatusPermintaan::class,
            'tanggal_pengajuan' => 'datetime',
            'consent_at' => 'datetime',
            'tanggal_diproses' => 'datetime',
        ];
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    /**
     * Satu permintaan dapat memuat banyak barang.
     */
    public function detailPermintaan(): HasMany
    {
        return $this->hasMany(DetailPermintaan::class, 'permintaan_id');
    }

    /**
     * Rangkum nama barang dari detail permintaan untuk tabel dan ekspor laporan.
     */
    public function daftarNamaBarang(): string
    {
        $nama = $this->detailPermintaan
            ->map(fn (DetailPermintaan $detail): ?string => $detail->barang?->nama_barang)
            ->filter()
            ->implode(', ');

        return $nama !== '' ? $nama : '-';
    }

    public function riwayatPengambilan(): HasMany
    {
        return $this->hasMany(RiwayatPengambilan::class, 'permintaan_id');
    }
}
