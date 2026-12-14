<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Table('pendaftaran')]
#[Fillable([
    'calon_siswa_id',
    'kelas_id',
    'nomor_pendaftaran',
    'tanggal_pendaftaran',
    'status',
    'catatan',
])]
class Pendaftaran extends Model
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
            'tanggal_pendaftaran' => 'date',
        ];
    }

    /**
     * Calon siswa pemilik pendaftaran ini.
     */
    public function calonSiswa(): BelongsTo
    {
        return $this->belongsTo(CalonSiswa::class, 'calon_siswa_id');
    }

    /**
     * Kelas yang dipilih pada pendaftaran ini (tahun ajaran diakses melalui relasi kelas).
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Daftar berkas persyaratan yang diunggah untuk pendaftaran ini.
     */
    public function berkas(): HasMany
    {
        return $this->hasMany(Berkas::class, 'pendaftaran_id');
    }

    /**
     * Data formulir kesehatan dan informasi tambahan milik pendaftaran ini.
     */
    public function formulir(): HasOne
    {
        return $this->hasOne(Formulir::class, 'pendaftaran_id');
    }

    /**
     * Daftar tagihan biaya PPDB untuk pendaftaran ini.
     */
    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class, 'pendaftaran_id');
    }

    /**
     * Proses daftar ulang yang terhubung dengan pendaftaran ini.
     */
    public function daftarUlang(): HasOne
    {
        return $this->hasOne(DaftarUlang::class, 'pendaftaran_id');
    }

    /**
     * Riwayat verifikasi terhadap pendaftaran ini.
     */
    public function verifikasiPendaftaran(): HasMany
    {
        return $this->hasMany(VerifikasiPendaftaran::class, 'pendaftaran_id');
    }
}
