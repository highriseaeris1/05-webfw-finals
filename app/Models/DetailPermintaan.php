<?php

namespace App\Models;

use Database\Factories\DetailPermintaanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPermintaan extends Model
{
    /** @use HasFactory<DetailPermintaanFactory> */
    use HasFactory;

    protected $table = 'detail_permintaan';

    protected $fillable = [
        'permintaan_id',
        'barang_id',
    ];

    public $timestamps = false;

    public function permintaan(): BelongsTo
    {
        return $this->belongsTo(Permintaan::class, 'permintaan_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
