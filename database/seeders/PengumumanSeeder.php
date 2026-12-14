<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PengumumanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@sipadu.sch.id')
            ->where('role', UserRole::Admin)
            ->where('is_active', true)
            ->first();

        if (! $admin) {
            throw new RuntimeException(
                'Akun Admin aktif [admin@sipadu.sch.id] dengan role [admin] tidak ditemukan. Jalankan UserSeeder terlebih dahulu.'
            );
        }

        $panitia = User::where('email', 'panitia@sipadu.sch.id')
            ->where('role', UserRole::Panitia)
            ->where('is_active', true)
            ->first();

        if (! $panitia) {
            throw new RuntimeException(
                'Akun Panitia aktif [panitia@sipadu.sch.id] dengan role [panitia] tidak ditemukan. Jalankan UserSeeder terlebih dahulu.'
            );
        }

        $daftarPengumuman = [
            [
                'user_id' => $admin->id,
                'judul' => 'Pembukaan Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027',
                'isi' => "SMP Swasta membuka Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027 melalui sistem SIPADU.\n\n"
                    ."Calon siswa dapat melakukan registrasi akun, melengkapi biodata diri dan orang tua/wali, memilih kelas yang tersedia (VII-A, VII-B, atau VII-C), serta mengunggah berkas persyaratan berupa Kartu Keluarga, Akta Kelahiran, Ijazah/SKL, dan Pas Foto.\n\n"
                    .'Biaya pendaftaran sebesar Rp200.000 dapat dibayarkan melalui metode QRIS maupun transfer manual.',
                'kategori' => 'informasi_umum',
                'status' => 'dipublikasikan',
                'tanggal_publikasi' => '2026-07-01 08:00:00',
            ],
            [
                'user_id' => $panitia->id,
                'judul' => 'Jadwal dan Tahapan Pendaftaran PPDB Tahun Ajaran 2026/2027',
                'isi' => "Berikut adalah tahapan pelaksanaan PPDB SMP Swasta Tahun Ajaran 2026/2027:\n\n"
                    ."1. Pendaftaran Akun & Pengisian Formulir: 1 – 9 Juli 2026.\n"
                    ."2. Unggah & Verifikasi Berkas Administrasi: 2 – 9 Juli 2026.\n"
                    ."3. Pengumuman Hasil Seleksi Administrasi: 10 Juli 2026.\n"
                    ."4. Proses Daftar Ulang & Pelunasan Administrasi Siswa Diterima: 10 – 24 Juli 2026.\n\n"
                    .'Calon siswa diimbau memantau status pendaftaran dan tagihan secara berkala melalui dashboard SIPADU.',
                'kategori' => 'jadwal',
                'status' => 'dipublikasikan',
                'tanggal_publikasi' => '2026-07-01 09:30:00',
            ],
            [
                'user_id' => $panitia->id,
                'judul' => 'Pengumuman Hasil Seleksi Administrasi PPDB Tahun Ajaran 2026/2027',
                'isi' => "Panitia PPDB telah menyelesaikan verifikasi berkas administrasi pendaftar gelombang Tahun Ajaran 2026/2027.\n\n"
                    ."Calon siswa dapat memeriksa status pendaftaran masing-masing pada halaman utama akun SIPADU. Bagi pendaftar yang dinyatakan diterima, tagihan biaya daftar ulang dan uang pangkal telah diterbitkan secara otomatis di menu Tagihan.\n\n"
                    .'Bagi pendaftar yang belum lolos atau masih berstatus menunggu verifikasi, silakan memeriksa catatan panitia pada detail pendaftaran.',
                'kategori' => 'hasil_seleksi_administrasi',
                'status' => 'dipublikasikan',
                'tanggal_publikasi' => '2026-07-10 09:00:00',
            ],
            [
                'user_id' => $admin->id,
                'judul' => 'Informasi dan Jadwal Daftar Ulang Calon Siswa Diterima 2026/2027',
                'isi' => "Selamat kepada seluruh calon peserta didik baru yang telah dinyatakan diterima pada PPDB Tahun Ajaran 2026/2027.\n\n"
                    ."Peserta didik yang diterima wajib menyelesaikan proses daftar ulang paling lambat 24 Juli 2026 dengan melunasi tagihan daftar ulang serta membawa dokumen asli (Kartu Keluarga, Akta Kelahiran, dan SKL/Ijazah) ke sekretariat PPDB sekolah.\n\n"
                    .'Pembayaran uang pangkal dapat dilakukan secara penuh maupun bertahap/cicilan melalui QRIS atau transfer manual.',
                'kategori' => 'daftar_ulang',
                'status' => 'dipublikasikan',
                'tanggal_publikasi' => '2026-07-10 10:30:00',
            ],
            [
                'user_id' => $panitia->id,
                'judul' => 'Catatan Persiapan Internal Panitia Masa Pengenalan Lingkungan Sekolah',
                'isi' => "Draf agenda koordinasi internal panitia PPDB dan wali kelas VII-A, VII-B, dan VII-C menjelang Masa Pengenalan Lingkungan Sekolah (MPLS) Tahun Ajaran 2026/2027.\n\n"
                    .'Mohon seluruh koordinator menyiapkan rekap peserta yang telah berstatus selesai daftar ulang serta daftar kebutuhan seragam dan jadwal pembagian kelas sebelum dipublikasikan secara resmi.',
                'kategori' => 'informasi_umum',
                'status' => 'draft',
                'tanggal_publikasi' => null,
            ],
        ];

        DB::transaction(function () use ($daftarPengumuman): void {
            foreach ($daftarPengumuman as $item) {
                $tanggalPublikasi = $item['status'] === 'draft'
                    ? null
                    : $item['tanggal_publikasi'];

                Pengumuman::firstOrCreate(
                    ['judul' => $item['judul']],
                    [
                        'user_id' => $item['user_id'],
                        'isi' => $item['isi'],
                        'kategori' => $item['kategori'],
                        'status' => $item['status'],
                        'tanggal_publikasi' => $tanggalPublikasi,
                    ]
                );
            }
        });
    }
}
