<?php

namespace App\Models;

use App\Enums\StatusUsulanPemusnahan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UsulanPemusnahan extends Model
{
    use HasFactory;

    protected $table = 'usulan_pemusnahan';

    protected $fillable = [
        'barang_id',
        'diajukan_oleh',
        'disetujui_oleh',
        'status',
        'alasan',
        'alasan_pengawas',
        'tanggal_pengajuan',
        'tanggal_keputusan',
    ];

    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => StatusUsulanPemusnahan::class,
            'tanggal_pengajuan' => 'datetime',
            'tanggal_keputusan' => 'datetime',
        ];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function pengusul(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diajukan_oleh');
    }

    public function penyetuju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }
}
