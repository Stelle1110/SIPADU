<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => UserRole::CalonSiswa->value,
        'is_active' => true,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
        ];
    }

    /**
     * Profil calon siswa yang dimiliki oleh user.
     */
    public function calonSiswa(): HasOne
    {
        return $this->hasOne(CalonSiswa::class, 'user_id');
    }

    /**
     * Riwayat verifikasi berkas yang dilakukan oleh panitia.
     */
    public function verifikasiBerkas(): HasMany
    {
        return $this->hasMany(VerifikasiBerkas::class, 'panitia_id');
    }

    /**
     * Riwayat verifikasi pembayaran yang dilakukan oleh panitia.
     */
    public function verifikasiPembayaran(): HasMany
    {
        return $this->hasMany(VerifikasiPembayaran::class, 'panitia_id');
    }

    /**
     * Daftar pengumuman yang dibuat oleh admin atau panitia.
     */
    public function pengumuman(): HasMany
    {
        return $this->hasMany(Pengumuman::class, 'user_id');
    }

    /**
     * Periksa apakah user memiliki role tertentu.
     */
    public function hasRole(UserRole ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    /**
     * Periksa apakah user adalah Admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    /**
     * Periksa apakah user adalah Panitia PPDB.
     */
    public function isPanitia(): bool
    {
        return $this->role === UserRole::Panitia;
    }

    /**
     * Periksa apakah user adalah Calon Siswa.
     */
    public function isCalonSiswa(): bool
    {
        return $this->role === UserRole::CalonSiswa;
    }

    /**
     * Periksa apakah akun user dalam keadaan aktif.
     */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }
}
