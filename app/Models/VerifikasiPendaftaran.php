<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('verifikasi_pendaftaran')]
#[Fillable([
    'pendaftaran_id',
    'panitia_id',
    'status',
    'catatan',
    'tanggal_verifikasi',
])]
class VerifikasiPendaftaran extends Model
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
     * Pendaftaran yang diverifikasi pada catatan ini.
     */
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    /**
     * Akun panitia yang melakukan verifikasi pendaftaran ini.
     */
    public function panitia(): BelongsTo
    {
        return $this->belongsTo(User::class, 'panitia_id');
    }
}