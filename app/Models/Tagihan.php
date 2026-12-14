<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('tagihan')]
#[Fillable([
    'pendaftaran_id',
    'nomor_tagihan',
    'jenis_tagihan',
    'deskripsi',
    'total_tagihan',
    'status',
    'tanggal_tagihan',
    'tanggal_jatuh_tempo',
])]
class Tagihan extends Model
{
    use HasFactory;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'belum_dibayar',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_tagihan' => 'integer',
            'tanggal_tagihan' => 'date',
            'tanggal_jatuh_tempo' => 'date',
        ];
    }

    /**
     * Data pendaftaran pemilik tagihan ini.
     */
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    /**
     * Daftar transaksi pembayaran (termasuk cicilan) untuk tagihan ini.
     */
    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'tagihan_id');
    }
}
