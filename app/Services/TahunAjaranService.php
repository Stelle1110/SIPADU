<?php

namespace App\Services;

use App\Models\Pendaftaran;
use App\Models\TahunAjaran;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Sumber tunggal logika pengelolaan tahun ajaran oleh Admin.
 *
 * Service ini hanya menyentuh tabel `tahun_ajaran`. Kolom `status` tetap
 * berupa boolean; tidak ada enum maupun migration baru.
 *
 * Catatan: penghapusan tahun ajaran diblokir di tingkat aplikasi agar pesan
 * yang diterima pengguna jelas. Ini penting karena foreign key
 * `kelas -> tahun_ajaran` memakai ON DELETE CASCADE, sehingga tanpa proteksi
 * ini menghapus satu tahun ajaran dapat diam-diam menghapus seluruh kelasnya.
 *
 * Urutan lock: seluruh baris `tahun_ajaran` dikunci berurutan berdasarkan id,
 * lalu baris `kelas` dibaca tanpa kunci. Urutan ini konsisten sehingga tidak
 * membentuk siklus deadlock dengan transaksi lain.
 */
class TahunAjaranService
{
    /**
     * Jumlah maksimum percobaan transaksi saat deadlock/lock timeout.
     */
    private const PERCOBAAN_TRANSAKSI = 5;

    /**
     * Simpan tahun ajaran baru.
     *
     * Tahun ajaran selalu dibuat tidak aktif. Aktivasi hanya dapat dilakukan
     * melalui aktifkan() agar aturan "hanya satu tahun ajaran aktif" terjaga.
     *
     * @param  array<string, mixed>  $data
     */
    public function simpan(array $data): TahunAjaran
    {
        $tahunAjaran = TahunAjaran::query()->create([
            'nama' => $data['nama'],
            'tanggal_mulai' => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'status' => false,
        ]);

        return $tahunAjaran;
    }

    /**
     * Perbarui data tahun ajaran.
     *
     * Kolom `status` tidak diubah di sini; aktivasi dan penonaktifan hanya
     * terjadi melalui aktifkan().
     *
     * @param  array<string, mixed>  $data
     */
    public function perbarui(TahunAjaran $tahunAjaran, array $data): TahunAjaran
    {
        return DB::transaction(function () use ($tahunAjaran, $data): TahunAjaran {
            $target = TahunAjaran::query()
                ->whereKey($tahunAjaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            $target->nama = $data['nama'];
            $target->tanggal_mulai = $data['tanggal_mulai'];
            $target->tanggal_selesai = $data['tanggal_selesai'];
            $target->save();

            return $target;
        }, self::PERCOBAAN_TRANSAKSI);
    }

    /**
     * Aktifkan satu tahun ajaran dan nonaktifkan seluruh tahun ajaran lain.
     *
     * Seluruh baris `tahun_ajaran` dikunci lebih dahulu sehingga dua permintaan
     * aktivasi yang bersamaan tidak dapat menghasilkan dua tahun ajaran aktif.
     *
     * Tahun ajaran tanpa kelas aktif ditolak agar calon siswa tidak menemukan
     * daftar kelas yang kosong.
     */
    public function aktifkan(TahunAjaran $tahunAjaran): TahunAjaran
    {
        return DB::transaction(function () use ($tahunAjaran): TahunAjaran {
            $semua = TahunAjaran::query()
                ->lockForUpdate()
                ->orderBy('id')
                ->get();

            $target = $semua->firstWhere('id', $tahunAjaran->id);

            if ($target === null) {
                throw (new ModelNotFoundException)->setModel(TahunAjaran::class, [$tahunAjaran->id]);
            }

            if (! $target->kelas()->where('status', true)->exists()) {
                throw ValidationException::withMessages([
                    'status' => 'Tahun ajaran tidak dapat diaktifkan karena belum memiliki kelas aktif. '
                        .'Tambahkan minimal satu kelas aktif terlebih dahulu.',
                ]);
            }

            foreach ($semua as $baris) {
                if ($baris->id === $target->id) {
                    continue;
                }

                if ($baris->status) {
                    $baris->status = false;
                    $baris->save();
                }
            }

            $target->status = true;
            $target->save();

            return $target;
        }, self::PERCOBAAN_TRANSAKSI);
    }

    /**
     * Nonaktifkan satu tahun ajaran.
     *
     * Aturan "hanya satu tahun ajaran aktif" bersifat maksimal satu, bukan
     * wajib satu. Karena itu penonaktifan selalu diizinkan, termasuk ketika
     * hasilnya tidak ada tahun ajaran aktif sama sekali. Kondisi tersebut
     * ditangani dengan aman oleh dashboard Admin/Panitia dan alur pendaftaran
     * siswa, yang menampilkan pesan "belum ada tahun ajaran aktif" dan menutup
     * pendaftaran baru.
     */
    public function nonaktifkan(TahunAjaran $tahunAjaran): TahunAjaran
    {
        return DB::transaction(function () use ($tahunAjaran): TahunAjaran {
            $target = TahunAjaran::query()
                ->whereKey($tahunAjaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            $target->status = false;
            $target->save();

            return $target;
        }, self::PERCOBAAN_TRANSAKSI);
    }

    /**
     * Hapus tahun ajaran.
     *
     * Ditolak bila tahun ajaran masih aktif, masih memiliki kelas, atau masih
     * memiliki pendaftaran terkait. Proteksi ini menggantikan ketergantungan
     * pada ON DELETE CASCADE milik foreign key kelas.
     */
    public function hapus(TahunAjaran $tahunAjaran): void
    {
        DB::transaction(function () use ($tahunAjaran): void {
            $target = TahunAjaran::query()
                ->whereKey($tahunAjaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($target->status) {
                throw ValidationException::withMessages([
                    'tahun_ajaran' => 'Tahun ajaran yang sedang aktif tidak dapat dihapus. '
                        .'Nonaktifkan tahun ajaran ini terlebih dahulu.',
                ]);
            }

            if ($target->kelas()->exists()) {
                throw ValidationException::withMessages([
                    'tahun_ajaran' => 'Tahun ajaran tidak dapat dihapus karena masih memiliki kelas. '
                        .'Hapus seluruh kelasnya terlebih dahulu.',
                ]);
            }

            $punyaPendaftaran = Pendaftaran::query()
                ->whereHas('kelas', fn ($query) => $query->where('tahun_ajaran_id', $target->id))
                ->exists();

            if ($punyaPendaftaran) {
                throw ValidationException::withMessages([
                    'tahun_ajaran' => 'Tahun ajaran tidak dapat dihapus karena masih memiliki pendaftaran terkait.',
                ]);
            }

            $target->delete();
        }, self::PERCOBAAN_TRANSAKSI);
    }
}
