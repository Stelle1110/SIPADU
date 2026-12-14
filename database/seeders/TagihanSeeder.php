<?php

namespace Database\Seeders;

use App\Models\Pendaftaran;
use App\Models\Tagihan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class TagihanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nomorPendaftaranList = [
            'PPDB-2026-0001',
            'PPDB-2026-0002',
            'PPDB-2026-0003',
            'PPDB-2026-0004',
            'PPDB-2026-0005',
            'PPDB-2026-0006',
            'PPDB-2026-0007',
            'PPDB-2026-0008',
        ];

        $pendaftaranMap = Pendaftaran::whereIn('nomor_pendaftaran', $nomorPendaftaranList)
            ->get()
            ->keyBy('nomor_pendaftaran');

        foreach ($nomorPendaftaranList as $nomor) {
            if (! $pendaftaranMap->has($nomor)) {
                throw new RuntimeException(
                    "Pendaftaran [{$nomor}] tidak ditemukan. Jalankan PendaftaranSeeder terlebih dahulu."
                );
            }
        }

        $daftarTagihan = [
            [
                'nomor_pendaftaran' => 'PPDB-2026-0001',
                'nomor_tagihan' => 'INV-2026-0001',
                'jenis_tagihan' => 'biaya_pendaftaran',
                'deskripsi' => 'Biaya pendaftaran PPDB tahun ajaran 2026/2027',
                'total_tagihan' => 200_000,
                'tanggal_tagihan' => '2026-07-02',
                'tanggal_jatuh_tempo' => '2026-07-16',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0002',
                'nomor_tagihan' => 'INV-2026-0002',
                'jenis_tagihan' => 'biaya_pendaftaran',
                'deskripsi' => 'Biaya pendaftaran PPDB tahun ajaran 2026/2027',
                'total_tagihan' => 200_000,
                'tanggal_tagihan' => '2026-07-03',
                'tanggal_jatuh_tempo' => '2026-07-17',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0003',
                'nomor_tagihan' => 'INV-2026-0003',
                'jenis_tagihan' => 'biaya_pendaftaran',
                'deskripsi' => 'Biaya pendaftaran PPDB tahun ajaran 2026/2027',
                'total_tagihan' => 200_000,
                'tanggal_tagihan' => '2026-07-04',
                'tanggal_jatuh_tempo' => '2026-07-18',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0004',
                'nomor_tagihan' => 'INV-2026-0004',
                'jenis_tagihan' => 'biaya_pendaftaran',
                'deskripsi' => 'Biaya pendaftaran PPDB tahun ajaran 2026/2027',
                'total_tagihan' => 200_000,
                'tanggal_tagihan' => '2026-07-05',
                'tanggal_jatuh_tempo' => '2026-07-19',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0005',
                'nomor_tagihan' => 'INV-2026-0005',
                'jenis_tagihan' => 'biaya_pendaftaran',
                'deskripsi' => 'Biaya pendaftaran PPDB tahun ajaran 2026/2027',
                'total_tagihan' => 200_000,
                'tanggal_tagihan' => '2026-07-06',
                'tanggal_jatuh_tempo' => '2026-07-20',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0006',
                'nomor_tagihan' => 'INV-2026-0006',
                'jenis_tagihan' => 'biaya_pendaftaran',
                'deskripsi' => 'Biaya pendaftaran PPDB tahun ajaran 2026/2027',
                'total_tagihan' => 200_000,
                'tanggal_tagihan' => '2026-07-07',
                'tanggal_jatuh_tempo' => '2026-07-21',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0007',
                'nomor_tagihan' => 'INV-2026-0007',
                'jenis_tagihan' => 'biaya_pendaftaran',
                'deskripsi' => 'Biaya pendaftaran PPDB tahun ajaran 2026/2027',
                'total_tagihan' => 200_000,
                'tanggal_tagihan' => '2026-07-08',
                'tanggal_jatuh_tempo' => '2026-07-22',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0008',
                'nomor_tagihan' => 'INV-2026-0008',
                'jenis_tagihan' => 'biaya_pendaftaran',
                'deskripsi' => 'Biaya pendaftaran PPDB tahun ajaran 2026/2027',
                'total_tagihan' => 200_000,
                'tanggal_tagihan' => '2026-07-09',
                'tanggal_jatuh_tempo' => '2026-07-23',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0001',
                'nomor_tagihan' => 'INV-2026-0009',
                'jenis_tagihan' => 'daftar_ulang',
                'deskripsi' => 'Biaya daftar ulang siswa diterima tahun ajaran 2026/2027',
                'total_tagihan' => 1_500_000,
                'tanggal_tagihan' => '2026-07-10',
                'tanggal_jatuh_tempo' => '2026-07-24',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0001',
                'nomor_tagihan' => 'INV-2026-0010',
                'jenis_tagihan' => 'uang_pangkal',
                'deskripsi' => 'Uang pangkal pengembangan sekolah tahun ajaran 2026/2027',
                'total_tagihan' => 3_000_000,
                'tanggal_tagihan' => '2026-07-10',
                'tanggal_jatuh_tempo' => '2026-08-10',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0002',
                'nomor_tagihan' => 'INV-2026-0011',
                'jenis_tagihan' => 'daftar_ulang',
                'deskripsi' => 'Biaya daftar ulang siswa diterima tahun ajaran 2026/2027',
                'total_tagihan' => 1_500_000,
                'tanggal_tagihan' => '2026-07-10',
                'tanggal_jatuh_tempo' => '2026-07-24',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0002',
                'nomor_tagihan' => 'INV-2026-0012',
                'jenis_tagihan' => 'uang_pangkal',
                'deskripsi' => 'Uang pangkal pengembangan sekolah tahun ajaran 2026/2027',
                'total_tagihan' => 3_000_000,
                'tanggal_tagihan' => '2026-07-10',
                'tanggal_jatuh_tempo' => '2026-08-10',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0003',
                'nomor_tagihan' => 'INV-2026-0013',
                'jenis_tagihan' => 'daftar_ulang',
                'deskripsi' => 'Biaya daftar ulang siswa diterima tahun ajaran 2026/2027',
                'total_tagihan' => 1_500_000,
                'tanggal_tagihan' => '2026-07-10',
                'tanggal_jatuh_tempo' => '2026-07-24',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0004',
                'nomor_tagihan' => 'INV-2026-0014',
                'jenis_tagihan' => 'daftar_ulang',
                'deskripsi' => 'Biaya daftar ulang siswa diterima tahun ajaran 2026/2027',
                'total_tagihan' => 1_500_000,
                'tanggal_tagihan' => '2026-07-10',
                'tanggal_jatuh_tempo' => '2026-07-24',
            ],
        ];

        DB::transaction(function () use ($daftarTagihan, $pendaftaranMap): void {
            foreach ($daftarTagihan as $item) {
                /** @var Pendaftaran $pendaftaran */
                $pendaftaran = $pendaftaranMap->get($item['nomor_pendaftaran']);

                if ($item['jenis_tagihan'] !== 'biaya_pendaftaran' && $pendaftaran->status !== 'diterima') {
                    continue;
                }

                $existingByNomor = Tagihan::where('nomor_tagihan', $item['nomor_tagihan'])->first();

                if ($existingByNomor && $existingByNomor->pendaftaran_id !== $pendaftaran->id) {
                    throw new RuntimeException(
                        "Konflik data: nomor tagihan [{$item['nomor_tagihan']}] sudah dimiliki oleh pendaftaran lain "
                        ."(pendaftaran_id={$existingByNomor->pendaftaran_id})."
                    );
                }

                Tagihan::firstOrCreate(
                    ['nomor_tagihan' => $item['nomor_tagihan']],
                    [
                        'pendaftaran_id' => $pendaftaran->id,
                        'jenis_tagihan' => $item['jenis_tagihan'],
                        'deskripsi' => $item['deskripsi'],
                        'total_tagihan' => $item['total_tagihan'],
                        'status' => 'belum_dibayar',
                        'tanggal_tagihan' => $item['tanggal_tagihan'],
                        'tanggal_jatuh_tempo' => $item['tanggal_jatuh_tempo'],
                    ]
                );
            }
        });
    }
}
