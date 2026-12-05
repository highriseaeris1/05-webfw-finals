<?php

namespace App\Models;

use App\Enums\StatusBarang;
use Database\Factories\BarangFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    /** @use HasFactory<BarangFactory> */
    use HasFactory;

    protected $table = 'barang';

    public const CREATED_AT = 'created_at';

    public const UPDATED_AT = null;

    protected $fillable = [
        'kategori_id',
        'nama_barang',
        'nama_penemu',
        'lokasi_penemuan',
        'tanggal_ditemukan',
        'deskripsi',
        'foto',
        'status',
        'created_at',
    ];

    /**
     * Nama penemu dan lokasi penemuan hanya untuk panel admin.
     * Jangan tampilkan di halaman publik atau kirim lewat respons JSON/API.
     */
    protected $hidden = [
        'nama_penemu',
        'lokasi_penemuan',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_ditemukan' => 'date',
            'status' => StatusBarang::class,
            'created_at' => 'datetime',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Satu barang dapat muncul di banyak detail permintaan.
     */
    public function detailPermintaan(): HasMany
    {
        return $this->hasMany(DetailPermintaan::class, 'barang_id');
    }

    public function riwayatPengambilan(): HasMany
    {
        return $this->hasMany(RiwayatPengambilan::class, 'barang_id');
    }

    public function usulanPemusnahan(): HasMany
    {
        return $this->hasMany(UsulanPemusnahan::class, 'barang_id');
    }

    /**
     * Saring barang yang masih tersedia untuk diklaim.
     */
    public function scopeTersedia(Builder $query): void
    {
        $query->where('status', StatusBarang::Tersedia->value);
    }

    /**
     * Saring barang tersedia yang umurnya melewati batas tahun tertentu.
     */
    public function scopeTersediaLebihDariTahun(Builder $query, int $tahun = 1): void
    {
        $query->where('status', StatusBarang::Tersedia->value)
            ->whereDate('tanggal_ditemukan', '<=', now()->subYears($tahun)->toDateString());
    }
}
