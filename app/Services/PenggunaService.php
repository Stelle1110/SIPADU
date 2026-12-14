<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Sumber tunggal logika pengelolaan akun pengguna oleh Admin.
 *
 * Tahap ini hanya menyediakan pembuatan akun operasional (Admin dan Panitia).
 * Service ini sengaja TIDAK menyediakan method penghapusan akun: menghapus akun
 * calon siswa akan mencascade seluruh riwayat pendaftaran, tagihan, pembayaran,
 * dan verifikasinya.
 *
 * Catatan: User::$fillable hanya mencakup name, email, dan password. Kolom
 * `role` dan `is_active` karena itu ditetapkan eksplisit, bukan lewat mass
 * assignment. Cast `'password' => 'hashed'` pada model meng-hash password
 * otomatis, sehingga service tidak boleh meng-hash ulang.
 */
class PenggunaService
{
    /**
     * Jumlah maksimum percobaan transaksi saat deadlock/lock timeout.
     */
    private const PERCOBAAN_TRANSAKSI = 5;

    /**
     * Role yang boleh dibuat melalui panel Admin.
     *
     * @var list<UserRole>
     */
    private const ROLE_OPERASIONAL = [
        UserRole::Admin,
        UserRole::Panitia,
    ];

    /**
     * Buat akun operasional baru (Admin atau Panitia).
     *
     * Akun selalu dibuat aktif oleh server. Tidak ada baris calon_siswa maupun
     * orang_tua yang dibuat, karena akun ini bukan akun calon siswa.
     *
     * @param  array<string, mixed>  $data
     */
    public function buatAkunOperasional(array $data): User
    {
        $role = $this->pastikanRoleOperasional($data['role'] ?? null);

        return DB::transaction(function () use ($data, $role): User {
            $user = new User([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            // role dan is_active tidak fillable; ditetapkan eksplisit di sini.
            $user->role = $role;
            $user->is_active = true;
            $user->save();

            return $user;
        }, self::PERCOBAAN_TRANSAKSI);
    }

    /**
     * Pastikan role yang diminta benar-benar role operasional.
     *
     * Divalidasi ulang di service (bukan hanya di Form Request) agar aturan ini
     * tetap berlaku bila service dipanggil dari tempat lain di masa depan.
     * Nilai yang tidak dikenal maupun calon_siswa ditolak.
     */
    private function pastikanRoleOperasional(mixed $nilai): UserRole
    {
        $role = is_string($nilai) ? UserRole::tryFrom($nilai) : null;

        if ($role === null || ! in_array($role, self::ROLE_OPERASIONAL, true)) {
            throw ValidationException::withMessages([
                'role' => 'Akun yang dibuat melalui panel Admin hanya boleh berrole Admin atau Panitia.',
            ]);
        }

        return $role;
    }
}
