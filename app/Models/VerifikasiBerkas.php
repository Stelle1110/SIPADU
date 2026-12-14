<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('verifikasi_berkas')]
#[Fillable([
    'berkas_id',
    'panitia_id',
    'status',
    'catatan',
    'tanggal_verifikasi',
])]
class VerifikasiBerkas extends Model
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
     * Berkas yang diverifikasi pada catatan ini.
     */
    public function berkas(): BelongsTo
    {
        return $this->belongsTo(Berkas::class, 'berkas_id');
    }

    /**
     * Akun panitia yang melakukan verifikasi berkas ini.
     */
    public function panitia(): BelongsTo
    {
        return $this->belongsTo(User::class, 'panitia_id');
    }
}
