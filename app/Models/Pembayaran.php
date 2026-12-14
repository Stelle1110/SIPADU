<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('pembayaran')]
#[Fillable([
    'tagihan_id',
    'kode_pembayaran',
    'metode_pembayaran',
    'jumlah_bayar',
    'tanggal_pembayaran',
    'status',
    'nomor_referensi',
    'bukti_pembayaran',
    'nama_file',
    'ukuran_file',
    'tipe_file',
    'catatan',
])]
class Pembayaran extends Model
{
    use HasFactory;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'menunggu_verifikasi',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlah_bayar' => 'integer',
            'tanggal_pembayaran' => 'datetime',
        ];
    }

    /**
     * Tagihan induk yang dibayarkan melalui transaksi ini.
     */
    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class, 'tagihan_id');
    }

    /**
     * Riwayat verifikasi terhadap transaksi pembayaran ini.
     */
    public function verifikasiPembayaran(): HasMany
    {
        return $this->hasMany(VerifikasiPembayaran::class, 'pembayaran_id');
    }
}
