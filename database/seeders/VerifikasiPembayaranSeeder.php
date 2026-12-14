<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Pembayaran;
use App\Models\User;
use App\Models\VerifikasiPembayaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class VerifikasiPembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $panitia = User::where('role', UserRole::Panitia)
            ->where('is_active', true)
            ->first();

        if (! $panitia) {
            throw new RuntimeException(
                'Akun panitia PPDB aktif dengan role [panitia] tidak ditemukan. Jalankan UserSeeder terlebih dahulu.'
            );
        }

        $kodePembayaranList = [
            'PAY-2026-0001',
            'PAY-2026-0002',
            'PAY-2026-0003',
            'PAY-2026-0004',
            'PAY-2026-0005',
            'PAY-2026-0006',
            'PAY-2026-0007',
            'PAY-2026-0008',
            'PAY-2026-0009',
            'PAY-2026-0010',
            'PAY-2026-0011',
            'PAY-2026-0012',
            'PAY-2026-0013',
            'PAY-2026-0014',
            'PAY-2026-0015',
            'PAY-2026-0016',
        ];

        $pembayaranMap = Pembayaran::whereIn('kode_pembayaran', $kodePembayaranList)
            ->get()
            ->keyBy('kode_pembayaran');

        foreach ($kodePembayaranList as $kode) {
            if (! $pembayaranMap->has($kode)) {
                throw new RuntimeException(
                    "Transaksi pembayaran [{$kode}] tidak ditemukan. Jalankan PembayaranSeeder terlebih dahulu."
                );
            }
        }

        // Hanya transaksi berstatus berhasil atau ditolak yang dibuatkan riwayat verifikasi.
        // Transaksi menunggu_verifikasi (PAY-2026-0006, PAY-2026-0011, PAY-2026-0016) sengaja tidak diproses.
        $daftarVerifikasi = [
            [
                'kode_pembayaran' => 'PAY-2026-0001',
                'status' => 'berhasil',
                'catatan' => 'Settlement QRIS biaya pendaftaran terkonfirmasi valid.',
                'tanggal_verifikasi' => '2026-07-02 09:20:00',
            ],
            [
                'kode_pembayaran' => 'PAY-2026-0002',
                'status' => 'berhasil',
                'catatan' => 'Settlement QRIS biaya pendaftaran terkonfirmasi valid.',
                'tanggal_verifikasi' => '2026-07-03 10:05:00',
            ],
            [
                'kode_pembayaran' => 'PAY-2026-0003',
                'status' => 'ditolak',
                'catatan' => 'Nominal pada struk transfer tidak terbaca jelas, mohon unggah ulang.',
                'tanggal_verifikasi' => '2026-07-04 09:00:00',
            ],
            [
                'kode_pembayaran' => 'PAY-2026-0004',
                'status' => 'berhasil',
                'catatan' => 'Bukti transfer ulang sesuai mutasi rekening sekolah.',
                'tanggal_verifikasi' => '2026-07-04 14:45:00',
            ],
            [
                'kode_pembayaran' => 'PAY-2026-0005',
                'status' => 'berhasil',
                'catatan' => 'Settlement QRIS biaya pendaftaran terkonfirmasi valid.',
                'tanggal_verifikasi' => '2026-07-05 11:10:00',
            ],
            [
                'kode_pembayaran' => 'PAY-2026-0007',
                'status' => 'ditolak',
                'catatan' => 'Bukti transfer tidak sesuai dengan rekening tujuan sekolah.',
                'tanggal_verifikasi' => '2026-07-08 10:15:00',
            ],
            [
                'kode_pembayaran' => 'PAY-2026-0008',
                'status' => 'berhasil',
                'catatan' => 'Cicilan tahap 1 daftar ulang via QRIS terkonfirmasi valid.',
                'tanggal_verifikasi' => '2026-07-11 09:05:00',
            ],
            [
                'kode_pembayaran' => 'PAY-2026-0009',
                'status' => 'berhasil',
                'catatan' => 'Cicilan tahap 2 pelunasan daftar ulang sesuai mutasi bank.',
                'tanggal_verifikasi' => '2026-07-15 11:00:00',
            ],
            [
                'kode_pembayaran' => 'PAY-2026-0010',
                'status' => 'berhasil',
                'catatan' => 'Cicilan tahap 1 uang pangkal via QRIS terkonfirmasi valid.',
                'tanggal_verifikasi' => '2026-07-12 08:50:00',
            ],
            [
                'kode_pembayaran' => 'PAY-2026-0012',
                'status' => 'berhasil',
                'catatan' => 'Pelunasan biaya daftar ulang via QRIS terkonfirmasi valid.',
                'tanggal_verifikasi' => '2026-07-11 11:25:00',
            ],
            [
                'kode_pembayaran' => 'PAY-2026-0013',
                'status' => 'berhasil',
                'catatan' => 'Cicilan tahap 1 uang pangkal sesuai mutasi rekening sekolah.',
                'tanggal_verifikasi' => '2026-07-14 10:15:00',
            ],
            [
                'kode_pembayaran' => 'PAY-2026-0014',
                'status' => 'ditolak',
                'catatan' => 'Pembayaran QRIS melewati batas waktu kedaluwarsa.',
                'tanggal_verifikasi' => '2026-07-11 16:05:00',
            ],
            [
                'kode_pembayaran' => 'PAY-2026-0015',
                'status' => 'berhasil',
                'catatan' => 'Pembayaran ulang QRIS terkonfirmasi berhasil.',
                'tanggal_verifikasi' => '2026-07-11 16:20:00',
            ],
        ];

        DB::transaction(function () use ($daftarVerifikasi, $pembayaranMap, $panitia): void {
            foreach ($daftarVerifikasi as $item) {
                /** @var Pembayaran $pembayaran */
                $pembayaran = $pembayaranMap->get($item['kode_pembayaran']);

                if (! in_array($pembayaran->status, ['berhasil', 'ditolak'], true)) {
                    continue;
                }

                if ($pembayaran->status !== $item['status']) {
                    continue;
                }

                if ($pembayaran->verifikasiPembayaran()->doesntExist()) {
                    VerifikasiPembayaran::firstOrCreate(
                        [
                            'pembayaran_id' => $pembayaran->id,
                            'panitia_id' => $panitia->id,
                            'status' => $pembayaran->status,
                        ],
                        [
                            'catatan' => $item['catatan'],
                            'tanggal_verifikasi' => $item['tanggal_verifikasi'],
                        ]
                    );
                }
            }
        });
    }
}
