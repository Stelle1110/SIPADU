<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Berkas;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Models\VerifikasiBerkas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BerkasSeeder extends Seeder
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
                'Akun panitia PPDB dengan role [panitia] yang aktif tidak ditemukan. Jalankan UserSeeder terlebih dahulu.'
            );
        }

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

        $daftarJenisBerkas = [
            'kartu_keluarga' => [
                'ekstensi' => 'pdf',
                'tipe_file' => 'application/pdf',
                'ukuran_file' => 245_000,
            ],
            'akta_kelahiran' => [
                'ekstensi' => 'pdf',
                'tipe_file' => 'application/pdf',
                'ukuran_file' => 198_000,
            ],
            'ijazah_skl' => [
                'ekstensi' => 'pdf',
                'tipe_file' => 'application/pdf',
                'ukuran_file' => 312_000,
            ],
            'pas_foto' => [
                'ekstensi' => 'jpg',
                'tipe_file' => 'image/jpeg',
                'ukuran_file' => 128_000,
            ],
        ];

        DB::transaction(function () use ($nomorPendaftaranList, $pendaftaranMap, $daftarJenisBerkas, $panitia): void {
            foreach ($nomorPendaftaranList as $nomor) {
                /** @var Pendaftaran $pendaftaran */
                $pendaftaran = $pendaftaranMap->get($nomor);
                $sudahDiterima = $pendaftaran->status === 'diterima';

                foreach ($daftarJenisBerkas as $jenisBerkas => $meta) {
                    $slugNomor = strtolower($pendaftaran->nomor_pendaftaran);
                    $namaFile = "{$jenisBerkas}_{$slugNomor}.{$meta['ekstensi']}";
                    $pathFile = "berkas/2026/{$slugNomor}/{$namaFile}";

                    $berkas = Berkas::firstOrCreate(
                        [
                            'pendaftaran_id' => $pendaftaran->id,
                            'jenis_berkas' => $jenisBerkas,
                        ],
                        [
                            'nama_file' => $namaFile,
                            'path_file' => $pathFile,
                            'ukuran_file' => $meta['ukuran_file'],
                            'tipe_file' => $meta['tipe_file'],
                            'status_verifikasi' => $sudahDiterima ? 'disetujui' : 'menunggu',
                            'catatan_verifikasi' => $sudahDiterima ? 'Berkas lengkap dan sesuai persyaratan.' : null,
                        ]
                    );

                    if ($sudahDiterima && $berkas->status_verifikasi === 'disetujui' && $berkas->verifikasiBerkas()->doesntExist()) {
                        VerifikasiBerkas::firstOrCreate(
                            [
                                'berkas_id' => $berkas->id,
                                'panitia_id' => $panitia->id,
                                'status' => 'disetujui',
                            ],
                            [
                                'catatan' => 'Berkas telah diperiksa dan disetujui oleh panitia PPDB.',
                                'tanggal_verifikasi' => '2026-07-04 10:00:00',
                            ]
                        );
                    }
                }
            }
        });
    }
}
