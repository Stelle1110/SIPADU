<?php

namespace App\Services;

use App\Enums\StatusDaftarUlang;
use App\Enums\StatusPendaftaran;
use App\Enums\UserRole;
use App\Models\DaftarUlang;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Sumber tunggal logika proses daftar ulang calon siswa yang sudah diterima.
 *
 * Catatan: skema `daftar_ulang` belum menyimpan panitia_id maupun tabel riwayat.
 * Karena itu identitas panitia dan jejak perubahan tidak dicatat di database;
 * fungsi panitiaId hanya dipakai untuk memastikan pemanggil benar-benar
 * panitia aktif.
 *
 * Catatan: service ini hanya menyentuh tabel `daftar_ulang`. Status pendaftaran,
 * kuota kelas, tagihan, dan pembayaran tidak diubah.
 *
 * Urutan lock: pendaftaran lebih dulu, lalu daftar_ulang.
 */
class DaftarUlangService
{
    /**
     * Jumlah maksimum percobaan transaksi saat deadlock/lock timeout.
     */
    private const PERCOBAAN_TRANSAKSI = 5;

    /**
     * Jumlah maksimum percobaan pembuatan nomor daftar ulang saat bentrok.
     */
    private const MAKS_PERCOBAAN_NOMOR = 5;

    /**
     * Majukan proses daftar ulang ke tahap berikutnya.
     *
     * Transisi yang diizinkan:
     * - belum_daftar_ulang -> proses
     * - proses             -> selesai
     *
     * Tanggal daftar ulang hanya diisi saat status menjadi selesai.
     * Status selesai bersifat final.
     */
    public function proses(
        int $pendaftaranId,
        int $panitiaId,
        ?string $catatan = null,
    ): DaftarUlang {
        $this->pastikanPanitiaAktif($panitiaId);

        return DB::transaction(function () use ($pendaftaranId, $catatan): DaftarUlang {
            $pendaftaran = Pendaftaran::query()
                ->whereKey($pendaftaranId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pendaftaran->status !== StatusPendaftaran::Diterima->value) {
                throw ValidationException::withMessages([
                    'pendaftaran' => 'Hanya pendaftaran berstatus diterima yang dapat diproses daftar ulang.',
                ]);
            }

            $daftarUlang = $this->ambilAtauBuatDaftarUlang($pendaftaran);

            $statusSekarang = StatusDaftarUlang::tryFrom((string) $daftarUlang->status);

            $statusBerikut = match ($statusSekarang) {
                StatusDaftarUlang::BelumDaftarUlang => StatusDaftarUlang::Proses,
                StatusDaftarUlang::Proses => StatusDaftarUlang::Selesai,
                default => throw ValidationException::withMessages([
                    'daftar_ulang' => 'Daftar ulang sudah selesai dan tidak dapat diproses lagi.',
                ]),
            };

            $daftarUlang->status = $statusBerikut->value;

            if ($statusBerikut === StatusDaftarUlang::Selesai && $daftarUlang->tanggal_daftar_ulang === null) {
                $daftarUlang->tanggal_daftar_ulang = now()->toDateString();
            }

            if ($catatan !== null) {
                $daftarUlang->catatan = $catatan;
            }

            $daftarUlang->save();

            return $daftarUlang;
        }, self::PERCOBAAN_TRANSAKSI);
    }

    /**
     * Ambil baris daftar ulang milik pendaftaran, atau buat baru bila belum ada.
     *
     * Baris dibuat dengan status awal belum_daftar_ulang lalu diproses pada
     * pemanggilan yang sama, sehingga satu kali aksi panitia menghasilkan
     * transisi belum_daftar_ulang -> proses.
     */
    private function ambilAtauBuatDaftarUlang(Pendaftaran $pendaftaran): DaftarUlang
    {
        $daftarUlang = DaftarUlang::query()
            ->where('pendaftaran_id', $pendaftaran->id)
            ->lockForUpdate()
            ->first();

        if ($daftarUlang !== null) {
            return $daftarUlang;
        }

        for ($percobaan = 1; $percobaan <= self::MAKS_PERCOBAAN_NOMOR; $percobaan++) {
            try {
                return DaftarUlang::query()->create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'nomor_daftar_ulang' => $this->generateNomorDaftarUlang(),
                    'tanggal_daftar_ulang' => null,
                    'status' => StatusDaftarUlang::BelumDaftarUlang->value,
                    'catatan' => null,
                ]);
            } catch (UniqueConstraintViolationException $exception) {
                if ($percobaan === self::MAKS_PERCOBAAN_NOMOR) {
                    throw $exception;
                }
            }
        }

        // Tidak dapat dicapai karena loop selalu return atau throw, tetapi
        // menjaga kontrak return type tetap eksplisit.
        throw ValidationException::withMessages([
            'nomor_daftar_ulang' => 'Gagal membuat nomor daftar ulang yang unik.',
        ]);
    }

    /**
     * Hasilkan nomor daftar ulang berformat DU-YYYY-0001 secara unik.
     */
    private function generateNomorDaftarUlang(): string
    {
        $prefix = 'DU-'.now()->format('Y').'-';

        $lastNumber = DaftarUlang::query()
            ->where('nomor_daftar_ulang', 'like', $prefix.'%')
            ->orderByRaw('LENGTH(nomor_daftar_ulang) DESC')
            ->orderByDesc('nomor_daftar_ulang')
            ->value('nomor_daftar_ulang');

        $lastSequence = $lastNumber !== null
            ? (int) substr((string) $lastNumber, strlen($prefix))
            : 0;

        return $prefix.str_pad((string) ($lastSequence + 1), 4, '0', STR_PAD_LEFT);
    }

    /**
     * Pastikan pengguna yang memproses benar-benar panitia aktif.
     */
    private function pastikanPanitiaAktif(int $panitiaId): User
    {
        $panitia = User::query()->whereKey($panitiaId)->first();

        if (! $panitia) {
            throw (new ModelNotFoundException)->setModel(User::class, [$panitiaId]);
        }

        if (! $panitia->hasRole(UserRole::Panitia) || ! $panitia->isActive()) {
            throw new AuthorizationException('Hanya panitia aktif yang dapat memproses daftar ulang.');
        }

        return $panitia;
    }
}