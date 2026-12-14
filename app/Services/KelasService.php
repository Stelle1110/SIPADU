<?php

namespace App\Services;

use App\Models\Kelas;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Sumber tunggal logika pengelolaan kelas oleh Admin.
 *
 * Service ini tidak pernah menulis kolom `terisi`. Nilai `terisi` hanya
 * dikelola oleh alur pendaftaran siswa (Siswa\PendaftaranController) dan
 * PendaftaranService, sehingga kuota dan keterisian tetap konsisten.
 *
 * Penghapusan kelas diblokir di tingkat aplikasi bila sudah memiliki
 * pendaftaran, agar pengguna menerima pesan yang jelas alih-alih error
 * foreign key RESTRICT yang mentah.
 *
 * Urutan lock: baris `kelas` lebih dahulu, lalu baris `pendaftaran` dibaca
 * tanpa kunci. Urutan ini konsisten dengan service lain.
 */
class KelasService
{
    /**
     * Jumlah maksimum percobaan transaksi saat deadlock/lock timeout.
     */
    private const PERCOBAAN_TRANSAKSI = 5;

    /**
     * Simpan kelas baru.
     *
     * Kelas baru selalu dimulai dengan `terisi` bernilai 0. Nilai `status`
     * mengikuti pilihan Admin karena kelas dapat disiapkan lebih dahulu.
     *
     * @param  array<string, mixed>  $data
     */
    public function simpan(array $data): Kelas
    {
        return Kelas::query()->create([
            'tahun_ajaran_id' => $data['tahun_ajaran_id'],
            'nama_kelas' => $data['nama_kelas'],
            'kuota' => $data['kuota'],
            'terisi' => 0,
            'status' => (bool) $data['status'],
        ]);
    }

    /**
     * Perbarui data kelas.
     *
     * Kolom `terisi` tidak pernah disentuh. Dua pemeriksaan dilakukan ulang di
     * dalam transaksi, di bawah lock baris kelas, sehingga tidak bergantung
     * pada Form Request:
     *
     * 1. Perpindahan tahun ajaran ditolak bila kelas sudah memiliki pendaftaran.
     *    Memindahkannya akan membuat pendaftaran lama berada pada tahun ajaran
     *    yang berbeda dari kelasnya, sehingga merusak rekap per tahun ajaran
     *    dan pemeriksaan "satu pendaftaran per tahun ajaran" pada alur siswa.
     * 2. Kuota tidak boleh lebih kecil daripada `terisi` terbaru.
     *
     * Kelas tanpa pendaftaran tetap boleh dipindahkan ke tahun ajaran lain.
     *
     * @param  array<string, mixed>  $data
     */
    public function perbarui(Kelas $kelas, array $data): Kelas
    {
        return DB::transaction(function () use ($kelas, $data): Kelas {
            $target = Kelas::query()
                ->whereKey($kelas->id)
                ->lockForUpdate()
                ->firstOrFail();

            $tahunAjaranBaru = (int) $data['tahun_ajaran_id'];
            $tahunAjaranLama = (int) $target->tahun_ajaran_id;

            if ($tahunAjaranBaru !== $tahunAjaranLama && $target->pendaftaran()->exists()) {
                throw ValidationException::withMessages([
                    'tahun_ajaran_id' => 'Tahun ajaran kelas tidak dapat diubah karena kelas ini sudah memiliki '
                        .'pendaftaran. Nonaktifkan kelas ini lalu buat kelas baru pada tahun ajaran tujuan bila diperlukan.',
                ]);
            }

            $terisi = (int) $target->terisi;
            $kuotaBaru = (int) $data['kuota'];

            if ($kuotaBaru < $terisi) {
                throw ValidationException::withMessages([
                    'kuota' => 'Kuota tidak boleh lebih kecil daripada jumlah siswa terdaftar '
                        .'pada kelas ini ('.$terisi.' siswa).',
                ]);
            }

            $target->tahun_ajaran_id = $tahunAjaranBaru;
            $target->nama_kelas = $data['nama_kelas'];
            $target->kuota = $kuotaBaru;
            $target->status = (bool) $data['status'];
            $target->save();

            return $target;
        }, self::PERCOBAAN_TRANSAKSI);
    }

    /**
     * Ubah status aktif/nonaktif kelas.
     *
     * Menonaktifkan kelas tidak menghapus data pendaftaran lama; hanya menutup
     * kelas tersebut untuk pendaftaran baru.
     *
     * @param  array<string, mixed>  $data
     */
    public function ubahStatus(Kelas $kelas, array $data): Kelas
    {
        return DB::transaction(function () use ($kelas, $data): Kelas {
            $target = Kelas::query()
                ->whereKey($kelas->id)
                ->lockForUpdate()
                ->firstOrFail();

            $target->status = (bool) $data['status'];
            $target->save();

            return $target;
        }, self::PERCOBAAN_TRANSAKSI);
    }

    /**
     * Hapus kelas.
     *
     * Ditolak bila kelas sudah memiliki pendaftaran, apa pun status
     * pendaftaran tersebut. Data pendaftaran lama tidak boleh ikut terhapus.
     */
    public function hapus(Kelas $kelas): void
    {
        DB::transaction(function () use ($kelas): void {
            $target = Kelas::query()
                ->whereKey($kelas->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($target->pendaftaran()->exists()) {
                throw ValidationException::withMessages([
                    'kelas' => 'Kelas tidak dapat dihapus karena sudah memiliki pendaftaran. '
                        .'Nonaktifkan kelas ini bila sudah tidak dibuka untuk pendaftaran baru.',
                ]);
            }

            $target->delete();
        }, self::PERCOBAAN_TRANSAKSI);
    }
}
