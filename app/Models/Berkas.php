<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('berkas')]
#[Fillable([
    'pendaftaran_id',
    'jenis_berkas',
    'nama_file',
    'path_file',
    'ukuran_file',
    'tipe_file',
    'status_verifikasi',
    'catatan_verifikasi',
])]
class Berkas extends Model
{
    use HasFactory;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status_verifikasi' => 'menunggu',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ukuran_file' => 'integer',
        ];
    }

    /**
     * Data pendaftaran pemilik berkas ini.
     */
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    /**
     * Riwayat verifikasi terhadap berkas ini.
     */
    public function verifikasiBerkas(): HasMany
    {
        return $this->hasMany(VerifikasiBerkas::class, 'berkas_id');
    }
}
