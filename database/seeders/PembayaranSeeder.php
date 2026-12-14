<?php

namespace Database\Seeders;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nomorTagihanList = [
            'INV-2026-0001',
            'INV-2026-0002',
            'INV-2026-0003',
            'INV-2026-0004',
            'INV-2026-0005',
            'INV-2026-0006',
            'INV-2026-0007',
            'INV-2026-0008',
            'INV-2026-0009',
            'INV-2026-0010',
            'INV-2026-0011',
            'INV-2026-0012',
            'INV-2026-0013',
            'INV-2026-0014',
        ];

        $daftarPembayaran = [
            // INV-2026-0001 (Rp200.000) -> Lunas sekali bayar via QRIS
            [
                'nomor_tagihan' => 'INV-2026-0001',
                'kode_pembayaran' => 'PAY-2026-0001',
                'metode_pembayaran' => 'qris',
                'jumlah_bayar' => 200_000,
                'tanggal_pembayaran' => '2026-07-02 09:15:00',
                'status' => 'berhasil',
                'nomor_referensi' => 'QRIS-202607020001',
                'bukti_pembayaran' => null,
                'catatan' => 'Pembayaran biaya pendaftaran via QRIS berhasil.',
            ],
            // INV-2026-0002 (Rp200.000) -> Lunas sekali bayar via QRIS
            [
                'nomor_tagihan' => 'INV-2026-0002',
                'kode_pembayaran' => 'PAY-2026-0002',
                'metode_pembayaran' => 'qris',
                'jumlah_bayar' => 200_000,
                'tanggal_pembayaran' => '2026-07-03 10:00:00',
                'status' => 'berhasil',
                'nomor_referensi' => 'QRIS-202607030002',
                'bukti_pembayaran' => null,
                'catatan' => 'Pembayaran biaya pendaftaran via QRIS berhasil.',
            ],
            // INV-2026-0003 (Rp200.000) -> Ditolak kemudian bayar ulang berhasil
            [
                'nomor_tagihan' => 'INV-2026-0003',
                'kode_pembayaran' => 'PAY-2026-0003',
                'metode_pembayaran' => 'transfer_manual',
                'jumlah_bayar' => 200_000,
                'tanggal_pembayaran' => '2026-07-04 08:30:00',
                'status' => 'ditolak',
                'nomor_referensi' => null,
                'bukti_pembayaran' => 'bukti_pembayaran/2026/pay-2026-0003.jpg',
                'catatan' => 'Nominal pada bukti transfer tidak terbaca jelas.',
            ],
            [
                'nomor_tagihan' => 'INV-2026-0003',
                'kode_pembayaran' => 'PAY-2026-0004',
                'metode_pembayaran' => 'transfer_manual',
                'jumlah_bayar' => 200_000,
                'tanggal_pembayaran' => '2026-07-04 14:20:00',
                'status' => 'berhasil',
                'nomor_referensi' => 'TRF-202607040004',
                'bukti_pembayaran' => 'bukti_pembayaran/2026/pay-2026-0004.jpg',
                'catatan' => 'Pembayaran ulang terverifikasi berhasil.',
            ],
            // INV-2026-0004 (Rp200.000) -> Lunas sekali bayar via QRIS
            [
                'nomor_tagihan' => 'INV-2026-0004',
                'kode_pembayaran' => 'PAY-2026-0005',
                'metode_pembayaran' => 'qris',
                'jumlah_bayar' => 200_000,
                'tanggal_pembayaran' => '2026-07-05 11:05:00',
                'status' => 'berhasil',
                'nomor_referensi' => 'QRIS-202607050005',
                'bukti_pembayaran' => null,
                'catatan' => 'Pembayaran biaya pendaftaran via QRIS berhasil.',
            ],
            // INV-2026-0005 (Rp200.000) -> Biaya pendaftaran masih menunggu verifikasi
            [
                'nomor_tagihan' => 'INV-2026-0005',
                'kode_pembayaran' => 'PAY-2026-0006',
                'metode_pembayaran' => 'transfer_manual',
                'jumlah_bayar' => 200_000,
                'tanggal_pembayaran' => '2026-07-06 13:10:00',
                'status' => 'menunggu_verifikasi',
                'nomor_referensi' => null,
                'bukti_pembayaran' => 'bukti_pembayaran/2026/pay-2026-0006.jpg',
                'catatan' => 'Menunggu verifikasi panitia.',
            ],
            // INV-2026-0006 -> Belum memiliki transaksi pembayaran (belum_dibayar)
            // INV-2026-0007 (Rp200.000) -> Pembayaran ditolak
            [
                'nomor_tagihan' => 'INV-2026-0007',
                'kode_pembayaran' => 'PAY-2026-0007',
                'metode_pembayaran' => 'transfer_manual',
                'jumlah_bayar' => 200_000,
                'tanggal_pembayaran' => '2026-07-08 09:45:00',
                'status' => 'ditolak',
                'nomor_referensi' => null,
                'bukti_pembayaran' => 'bukti_pembayaran/2026/pay-2026-0007.jpg',
                'catatan' => 'Bukti transfer tidak valid.',
            ],
            // INV-2026-0008 -> Belum memiliki transaksi pembayaran (belum_dibayar)
            // INV-2026-0009 (Rp1.500.000) -> Cicilan 2 tahap berhasil hingga lunas
            [
                'nomor_tagihan' => 'INV-2026-0009',
                'kode_pembayaran' => 'PAY-2026-0008',
                'metode_pembayaran' => 'qris',
                'jumlah_bayar' => 750_000,
                'tanggal_pembayaran' => '2026-07-11 09:00:00',
                'status' => 'berhasil',
                'nomor_referensi' => 'QRIS-202607110008',
                'bukti_pembayaran' => null,
                'catatan' => 'Cicilan tahap 1 biaya daftar ulang.',
            ],
            [
                'nomor_tagihan' => 'INV-2026-0009',
                'kode_pembayaran' => 'PAY-2026-0009',
                'metode_pembayaran' => 'transfer_manual',
                'jumlah_bayar' => 750_000,
                'tanggal_pembayaran' => '2026-07-15 10:30:00',
                'status' => 'berhasil',
                'nomor_referensi' => 'TRF-202607150009',
                'bukti_pembayaran' => 'bukti_pembayaran/2026/pay-2026-0009.jpg',
                'catatan' => 'Cicilan tahap 2 pelunasan daftar ulang.',
            ],
            // INV-2026-0010 (Rp3.000.000) -> Cicilan baru dibayar sebagian (1 berhasil + 1 menunggu_verifikasi)
            [
                'nomor_tagihan' => 'INV-2026-0010',
                'kode_pembayaran' => 'PAY-2026-0010',
                'metode_pembayaran' => 'qris',
                'jumlah_bayar' => 1_000_000,
                'tanggal_pembayaran' => '2026-07-12 08:45:00',
                'status' => 'berhasil',
                'nomor_referensi' => 'QRIS-202607120010',
                'bukti_pembayaran' => null,
                'catatan' => 'Cicilan tahap 1 uang pangkal.',
            ],
            [
                'nomor_tagihan' => 'INV-2026-0010',
                'kode_pembayaran' => 'PAY-2026-0011',
                'metode_pembayaran' => 'transfer_manual',
                'jumlah_bayar' => 1_000_000,
                'tanggal_pembayaran' => '2026-07-18 15:00:00',
                'status' => 'menunggu_verifikasi',
                'nomor_referensi' => null,
                'bukti_pembayaran' => 'bukti_pembayaran/2026/pay-2026-0011.jpg',
                'catatan' => 'Cicilan tahap 2 uang pangkal menunggu verifikasi.',
            ],
            // INV-2026-0011 (Rp1.500.000) -> Lunas via QRIS
            [
                'nomor_tagihan' => 'INV-2026-0011',
                'kode_pembayaran' => 'PAY-2026-0012',
                'metode_pembayaran' => 'qris',
                'jumlah_bayar' => 1_500_000,
                'tanggal_pembayaran' => '2026-07-11 11:20:00',
                'status' => 'berhasil',
                'nomor_referensi' => 'QRIS-202607110012',
                'bukti_pembayaran' => null,
                'catatan' => 'Pelunasan daftar ulang via QRIS.',
            ],
            // INV-2026-0012 (Rp3.000.000) -> Dibayar sebagian via transfer manual
            [
                'nomor_tagihan' => 'INV-2026-0012',
                'kode_pembayaran' => 'PAY-2026-0013',
                'metode_pembayaran' => 'transfer_manual',
                'jumlah_bayar' => 1_500_000,
                'tanggal_pembayaran' => '2026-07-14 09:40:00',
                'status' => 'berhasil',
                'nomor_referensi' => 'TRF-202607140013',
                'bukti_pembayaran' => 'bukti_pembayaran/2026/pay-2026-0013.jpg',
                'catatan' => 'Cicilan tahap 1 uang pangkal.',
            ],
            // INV-2026-0013 (Rp1.500.000) -> Ditolak kemudian bayar ulang QRIS berhasil
            [
                'nomor_tagihan' => 'INV-2026-0013',
                'kode_pembayaran' => 'PAY-2026-0014',
                'metode_pembayaran' => 'qris',
                'jumlah_bayar' => 1_500_000,
                'tanggal_pembayaran' => '2026-07-11 16:00:00',
                'status' => 'ditolak',
                'nomor_referensi' => 'QRIS-202607110014',
                'bukti_pembayaran' => null,
                'catatan' => 'Transaksi QRIS kedaluwarsa sebelum settlement.',
            ],
            [
                'nomor_tagihan' => 'INV-2026-0013',
                'kode_pembayaran' => 'PAY-2026-0015',
                'metode_pembayaran' => 'qris',
                'jumlah_bayar' => 1_500_000,
                'tanggal_pembayaran' => '2026-07-11 16:15:00',
                'status' => 'berhasil',
                'nomor_referensi' => 'QRIS-202607110015',
                'bukti_pembayaran' => null,
                'catatan' => 'Pembayaran ulang QRIS berhasil.',
            ],
            // INV-2026-0014 (Rp1.500.000) -> Transfer manual menunggu verifikasi
            [
                'nomor_tagihan' => 'INV-2026-0014',
                'kode_pembayaran' => 'PAY-2026-0016',
                'metode_pembayaran' => 'transfer_manual',
                'jumlah_bayar' => 1_500_000,
                'tanggal_pembayaran' => '2026-07-12 14:10:00',
                'status' => 'menunggu_verifikasi',
                'nomor_referensi' => null,
                'bukti_pembayaran' => 'bukti_pembayaran/2026/pay-2026-0016.jpg',
                'catatan' => 'Menunggu verifikasi panitia.',
            ],
        ];

        DB::transaction(function () use ($nomorTagihanList, $daftarPembayaran): void {
            $tagihanMap = Tagihan::whereIn('nomor_tagihan', $nomorTagihanList)
                ->lockForUpdate()
                ->get()
                ->keyBy('nomor_tagihan');

            foreach ($nomorTagihanList as $nomorTagihan) {
                if (! $tagihanMap->has($nomorTagihan)) {
                    throw new RuntimeException(
                        "Tagihan [{$nomorTagihan}] tidak ditemukan. Jalankan TagihanSeeder terlebih dahulu."
                    );
                }
            }

            foreach ($daftarPembayaran as $item) {
                /** @var Tagihan $tagihan */
                $tagihan = $tagihanMap->get($item['nomor_tagihan']);

                $existingByKode = Pembayaran::where('kode_pembayaran', $item['kode_pembayaran'])->first();

                if ($existingByKode) {
                    if ($existingByKode->tagihan_id !== $tagihan->id) {
                        throw new RuntimeException(
                            "Konflik data: kode pembayaran [{$item['kode_pembayaran']}] sudah dimiliki oleh tagihan lain "
                            ."(tagihan_id={$existingByKode->tagihan_id})."
                        );
                    }

                    continue;
                }

                if ($item['jumlah_bayar'] <= 0) {
                    throw new RuntimeException(
                        "Nominal pembayaran untuk [{$item['kode_pembayaran']}] harus lebih besar dari 0."
                    );
                }

                if ($item['status'] === 'berhasil') {
                    $totalBerhasilSaatIni = (int) $tagihan->pembayaran()
                        ->where('status', 'berhasil')
                        ->sum('jumlah_bayar');

                    if (($totalBerhasilSaatIni + $item['jumlah_bayar']) > $tagihan->total_tagihan) {
                        throw new RuntimeException(
                            "Total pembayaran berhasil untuk tagihan [{$tagihan->nomor_tagihan}] akan melebihi total tagihan ({$tagihan->total_tagihan})."
                        );
                    }
                }

                Pembayaran::firstOrCreate(
                    ['kode_pembayaran' => $item['kode_pembayaran']],
                    [
                        'tagihan_id' => $tagihan->id,
                        'metode_pembayaran' => $item['metode_pembayaran'],
                        'jumlah_bayar' => $item['jumlah_bayar'],
                        'tanggal_pembayaran' => $item['tanggal_pembayaran'],
                        'status' => $item['status'],
                        'nomor_referensi' => $item['nomor_referensi'],
                        'bukti_pembayaran' => $item['bukti_pembayaran'],
                        'catatan' => $item['catatan'],
                    ]
                );
            }

            foreach ($tagihanMap as $tagihan) {
                $totalBerhasil = (int) $tagihan->pembayaran()
                    ->where('status', 'berhasil')
                    ->sum('jumlah_bayar');

                if ($totalBerhasil > $tagihan->total_tagihan) {
                    throw new RuntimeException(
                        "Total pembayaran berhasil pada tagihan [{$tagihan->nomor_tagihan}] melebihi total tagihan ({$tagihan->total_tagihan})."
                    );
                }

                $statusBaru = match (true) {
                    $totalBerhasil === 0 => 'belum_dibayar',
                    $totalBerhasil < $tagihan->total_tagihan => 'dibayar_sebagian',
                    default => 'lunas',
                };

                if ($tagihan->status !== $statusBaru) {
                    $tagihan->status = $statusBaru;
                    $tagihan->save();
                }
            }
        });
    }
}
