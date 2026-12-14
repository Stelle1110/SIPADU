<?php

namespace Database\Seeders;

use App\Models\DaftarUlang;
use App\Models\Pendaftaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DaftarUlangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $daftarUlangList = [
            [
                'nomor_pendaftaran' => 'PPDB-2026-0001',
                'nomor_daftar_ulang' => 'DU-2026-0001',
                'tanggal_daftar_ulang' => '2026-07-15',
                'status' => 'selesai',
                'catatan' => 'Daftar ulang selesai dan administrasi lengkap.',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0002',
                'nomor_daftar_ulang' => 'DU-2026-0002',
                'tanggal_daftar_ulang' => '2026-07-12',
                'status' => 'selesai',
                'catatan' => 'Daftar ulang selesai dan berkas fisik telah diterima.',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0003',
                'nomor_daftar_ulang' => 'DU-2026-0003',
                'tanggal_daftar_ulang' => '2026-07-13',
                'status' => 'proses',
                'catatan' => 'Sedang dalam proses verifikasi kehadiran daftar ulang.',
            ],
            [
                'nomor_pendaftaran' => 'PPDB-2026-0004',
                'nomor_daftar_ulang' => 'DU-2026-0004',
                'tanggal_daftar_ulang' => null,
                'status' => 'belum_daftar_ulang',
                'catatan' => 'Menunggu calon siswa melakukan konfirmasi daftar ulang.',
            ],
        ];

        $nomorPendaftaranList = array_column($daftarUlangList, 'nomor_pendaftaran');

        $pendaftaranMap = Pendaftaran::whereIn('nomor_pendaftaran', $nomorPendaftaranList)
            ->get()
            ->keyBy('nomor_pendaftaran');

        foreach ($nomorPendaftaranList as $nomor) {
            if (! $pendaftaranMap->has($nomor)) {
                throw new RuntimeException(
                    "Pendaftaran [{$nomor}] tidak ditemukan. Jalankan PendaftaranSeeder terlebih dahulu."
                );
            }

            /** @var Pendaftaran $pendaftaran */
            $pendaftaran = $pendaftaranMap->get($nomor);

            if ($pendaftaran->status !== 'diterima') {
                throw new RuntimeException(
                    "Pendaftaran [{$nomor}] berstatus [{$pendaftaran->status}]. Hanya pendaftaran berstatus [diterima] yang dapat dibuatkan daftar ulang."
                );
            }
        }

        DB::transaction(function () use ($daftarUlangList, $pendaftaranMap): void {
            foreach ($daftarUlangList as $item) {
                /** @var Pendaftaran $pendaftaran */
                $pendaftaran = $pendaftaranMap->get($item['nomor_pendaftaran']);

                $existingByNomor = DaftarUlang::where('nomor_daftar_ulang', $item['nomor_daftar_ulang'])->first();

                if ($existingByNomor && $existingByNomor->pendaftaran_id !== $pendaftaran->id) {
                    throw new RuntimeException(
                        "Konflik data: nomor daftar ulang [{$item['nomor_daftar_ulang']}] sudah digunakan oleh pendaftaran lain "
                        ."(pendaftaran_id={$existingByNomor->pendaftaran_id})."
                    );
                }

                DaftarUlang::firstOrCreate(
                    ['pendaftaran_id' => $pendaftaran->id],
                    [
                        'nomor_daftar_ulang' => $item['nomor_daftar_ulang'],
                        'tanggal_daftar_ulang' => $item['tanggal_daftar_ulang'],
                        'status' => $item['status'],
                        'catatan' => $item['catatan'],
                    ]
                );
            }
        });
    }
}
