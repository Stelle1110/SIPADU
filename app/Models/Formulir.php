<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('formulir')]
#[Fillable([
    'pendaftaran_id',
    'tinggi_badan',
    'berat_badan',
    'riwayat_penyakit',
    'kebutuhan_khusus',
    'prestasi',
    'informasi_tambahan',
])]
class Formulir extends Model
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
            'tinggi_badan' => 'integer',
            'berat_badan' => 'integer',
        ];
    }

    /**
     * Data pendaftaran pemilik formulir ini.
     */
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }
}
