<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('verifikasi_pembayaran')]
#[Fillable([
    'pembayaran_id',
    'panitia_id',
    'status',
    'catatan',
    'tanggal_verifikasi',
])]
class VerifikasiPembayaran extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_verifikasi' => 'datetime',
        ];
    }

    /**
     * Transaksi pembayaran yang diverifikasi pada catatan ini.
     */
    public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(Pembayaran::class, 'pembayaran_id');
    }

    /**
     * Akun panitia yang melakukan verifikasi pembayaran ini.
     */
    public function panitia(): BelongsTo
    {
        return $this->belongsTo(User::class, 'panitia_id');
    }
}
