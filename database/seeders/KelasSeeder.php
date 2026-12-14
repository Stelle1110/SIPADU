<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;
use RuntimeException;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $daftarKelasPerTahunAjaran = [
            '2025/2026' => [
                ['nama_kelas' => 'VII-A', 'kuota' => 30, 'status' => false],
                ['nama_kelas' => 'VII-B', 'kuota' => 30, 'status' => false],
            ],
            '2026/2027' => [
                ['nama_kelas' => 'VII-A', 'kuota' => 5, 'status' => true],
                ['nama_kelas' => 'VII-B', 'kuota' => 10, 'status' => true],
                ['nama_kelas' => 'VII-C', 'kuota' => 10, 'status' => true],
            ],
        ];

        foreach ($daftarKelasPerTahunAjaran as $namaTahunAjaran => $daftarKelas) {
            $tahunAjaran = TahunAjaran::where('nama', $namaTahunAjaran)->first();

            if (! $tahunAjaran) {
                throw new RuntimeException(
                    "Tahun ajaran [{$namaTahunAjaran}] tidak ditemukan. Jalankan TahunAjaranSeeder terlebih dahulu."
                );
            }

            foreach ($daftarKelas as $item) {
                Kelas::firstOrCreate(
                    [
                        'tahun_ajaran_id' => $tahunAjaran->id,
                        'nama_kelas' => $item['nama_kelas'],
                    ],
                    [
                        'kuota' => $item['kuota'],
                        'terisi' => 0,
                        'status' => $item['status'],
                    ]
                );
            }
        }
    }
}
