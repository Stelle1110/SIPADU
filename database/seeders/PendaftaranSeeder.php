<?php

namespace Database\Seeders;

use App\Models\CalonSiswa;
use App\Models\Formulir;
use App\Models\Kelas;
use App\Models\Pendaftaran;
use App\Models\TahunAjaran;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PendaftaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tahunAjaran = TahunAjaran::where('nama', '2026/2027')->first();

        if (! $tahunAjaran) {
            throw new RuntimeException(
                'Tahun ajaran [2026/2027] tidak ditemukan. Jalankan TahunAjaranSeeder terlebih dahulu.'
            );
        }

        $kelasMap = Kelas::where('tahun_ajaran_id', $tahunAjaran->id)
            ->get()
            ->keyBy('nama_kelas');

        foreach (['VII-A', 'VII-B', 'VII-C'] as $namaKelas) {
            if (! $kelasMap->has($namaKelas)) {
                throw new RuntimeException(
                    "Kelas [{$namaKelas}] pada tahun ajaran [2026/2027] tidak ditemukan. Jalankan KelasSeeder terlebih dahulu."
                );
            }
        }

        $daftarPendaftaran = [
            [
                'nik' => '9901010101130001',
                'kelas' => 'VII-A',
                'nomor_pendaftaran' => 'PPDB-2026-0001',
                'tanggal_pendaftaran' => '2026-07-02',
                'status' => 'diterima',
                'catatan' => 'Lulus seleksi administrasi dan diterima.',
                'formulir' => [
                    'tinggi_badan' => 152,
                    'berat_badan' => 44,
                    'riwayat_penyakit' => null,
                    'kebutuhan_khusus' => null,
                    'prestasi' => 'Juara 2 Olimpiade Matematika Tingkat Kecamatan',
                    'informasi_tambahan' => 'Mengikuti ekstrakurikuler pramuka.',
                ],
            ],
            [
                'nik' => '9901010101130002',
                'kelas' => 'VII-A',
                'nomor_pendaftaran' => 'PPDB-2026-0002',
                'tanggal_pendaftaran' => '2026-07-03',
                'status' => 'diterima',
                'catatan' => 'Lulus seleksi administrasi dan diterima.',
                'formulir' => [
                    'tinggi_badan' => 149,
                    'berat_badan' => 41,
                    'riwayat_penyakit' => null,
                    'kebutuhan_khusus' => null,
                    'prestasi' => 'Juara 1 Lomba Tahfidz Tingkat Sekolah',
                    'informasi_tambahan' => null,
                ],
            ],
            [
                'nik' => '9901010101130003',
                'kelas' => 'VII-B',
                'nomor_pendaftaran' => 'PPDB-2026-0003',
                'tanggal_pendaftaran' => '2026-07-04',
                'status' => 'diterima',
                'catatan' => 'Lulus seleksi administrasi dan diterima.',
                'formulir' => [
                    'tinggi_badan' => 155,
                    'berat_badan' => 47,
                    'riwayat_penyakit' => 'Alergi debu ringan',
                    'kebutuhan_khusus' => null,
                    'prestasi' => null,
                    'informasi_tambahan' => 'Berminat mengikuti klub futsal sekolah.',
                ],
            ],
            [
                'nik' => '9901010101130004',
                'kelas' => 'VII-B',
                'nomor_pendaftaran' => 'PPDB-2026-0004',
                'tanggal_pendaftaran' => '2026-07-05',
                'status' => 'diterima',
                'catatan' => 'Lulus seleksi administrasi dan diterima.',
                'formulir' => [
                    'tinggi_badan' => 147,
                    'berat_badan' => 39,
                    'riwayat_penyakit' => null,
                    'kebutuhan_khusus' => null,
                    'prestasi' => 'Juara 3 Lomba Menggambar Tingkat Kota',
                    'informasi_tambahan' => null,
                ],
            ],
            [
                'nik' => '9901010101130005',
                'kelas' => 'VII-C',
                'nomor_pendaftaran' => 'PPDB-2026-0005',
                'tanggal_pendaftaran' => '2026-07-06',
                'status' => 'menunggu_verifikasi',
                'catatan' => null,
                'formulir' => [
                    'tinggi_badan' => 151,
                    'berat_badan' => 43,
                    'riwayat_penyakit' => null,
                    'kebutuhan_khusus' => null,
                    'prestasi' => null,
                    'informasi_tambahan' => null,
                ],
            ],
            [
                'nik' => '9901010101130006',
                'kelas' => 'VII-C',
                'nomor_pendaftaran' => 'PPDB-2026-0006',
                'tanggal_pendaftaran' => '2026-07-07',
                'status' => 'menunggu_verifikasi',
                'catatan' => null,
                'formulir' => [
                    'tinggi_badan' => 146,
                    'berat_badan' => 38,
                    'riwayat_penyakit' => null,
                    'kebutuhan_khusus' => 'Membutuhkan tempat duduk barisan depan karena minus ringan',
                    'prestasi' => 'Juara Harapan 1 Lomba Cerdas Cermat',
                    'informasi_tambahan' => null,
                ],
            ],
            [
                'nik' => '9901010101130007',
                'kelas' => 'VII-A',
                'nomor_pendaftaran' => 'PPDB-2026-0007',
                'tanggal_pendaftaran' => '2026-07-08',
                'status' => 'ditolak',
                'catatan' => 'Berkas persyaratan belum memenuhi ketentuan.',
                'formulir' => [
                    'tinggi_badan' => 158,
                    'berat_badan' => 50,
                    'riwayat_penyakit' => null,
                    'kebutuhan_khusus' => null,
                    'prestasi' => null,
                    'informasi_tambahan' => null,
                ],
            ],
            [
                'nik' => '9901010101130008',
                'kelas' => 'VII-B',
                'nomor_pendaftaran' => 'PPDB-2026-0008',
                'tanggal_pendaftaran' => '2026-07-09',
                'status' => 'ditolak',
                'catatan' => 'Data pendaftaran tidak sesuai jadwal verifikasi.',
                'formulir' => [
                    'tinggi_badan' => 150,
                    'berat_badan' => 42,
                    'riwayat_penyakit' => 'Asma ringan',
                    'kebutuhan_khusus' => null,
                    'prestasi' => null,
                    'informasi_tambahan' => 'Membawa inhaler cadangan saat aktivitas olahraga.',
                ],
            ],
        ];

        DB::transaction(function () use ($daftarPendaftaran, $kelasMap, $tahunAjaran): void {
            foreach ($daftarPendaftaran as $item) {
                $calonSiswa = CalonSiswa::where('nik', $item['nik'])->first();

                if (! $calonSiswa) {
                    throw new RuntimeException(
                        "Calon siswa dengan NIK [{$item['nik']}] tidak ditemukan. Jalankan CalonSiswaSeeder terlebih dahulu."
                    );
                }

                /** @var Kelas $kelas */
                $kelas = $kelasMap->get($item['kelas']);

                $existingByNomor = Pendaftaran::where('nomor_pendaftaran', $item['nomor_pendaftaran'])->first();

                if ($existingByNomor) {
                    if ($existingByNomor->calon_siswa_id !== $calonSiswa->id || $existingByNomor->kelas_id !== $kelas->id) {
                        throw new RuntimeException(
                            "Konflik data: nomor pendaftaran [{$item['nomor_pendaftaran']}] sudah digunakan oleh pendaftaran lain "
                            ."(calon_siswa_id={$existingByNomor->calon_siswa_id}, kelas_id={$existingByNomor->kelas_id})."
                        );
                    }

                    $pendaftaran = $existingByNomor;
                } else {
                    $pendaftaran = Pendaftaran::where('calon_siswa_id', $calonSiswa->id)
                        ->whereHas('kelas', fn ($query) => $query->where('tahun_ajaran_id', $tahunAjaran->id))
                        ->first();
                }

                if (! $pendaftaran) {
                    if ($item['status'] === 'diterima') {
                        $jumlahDiterima = Pendaftaran::where('kelas_id', $kelas->id)
                            ->where('status', 'diterima')
                            ->count();

                        if ($jumlahDiterima >= $kelas->kuota) {
                            throw new RuntimeException(
                                "Kuota kelas [{$kelas->nama_kelas}] sudah penuh ({$kelas->kuota})."
                            );
                        }
                    }

                    $pendaftaran = Pendaftaran::firstOrCreate(
                        ['nomor_pendaftaran' => $item['nomor_pendaftaran']],
                        [
                            'calon_siswa_id' => $calonSiswa->id,
                            'kelas_id' => $kelas->id,
                            'tanggal_pendaftaran' => $item['tanggal_pendaftaran'],
                            'status' => $item['status'],
                            'catatan' => $item['catatan'],
                        ]
                    );
                }

                Formulir::firstOrCreate(
                    ['pendaftaran_id' => $pendaftaran->id],
                    $item['formulir']
                );
            }

            foreach ($kelasMap as $kelas) {
                $jumlahDiterima = $kelas->pendaftaran()
                    ->where('status', 'diterima')
                    ->count();

                if ($jumlahDiterima > $kelas->kuota) {
                    throw new RuntimeException(
                        "Jumlah siswa diterima pada kelas [{$kelas->nama_kelas}] melebihi kuota ({$kelas->kuota})."
                    );
                }

                $kelas->terisi = $jumlahDiterima;
                $kelas->save();
            }
        });
    }
}
