<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Admin\KelasController as KelasAdminController;
use App\Http\Controllers\Admin\PengumumanController as PengumumanAdminController;
use App\Http\Controllers\Admin\PenggunaController as PenggunaAdminController;
use App\Http\Controllers\Admin\TahunAjaranController as TahunAjaranAdminController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengumumanPublikController;
use App\Http\Controllers\Panitia\DaftarUlangController as DaftarUlangPanitiaController;
use App\Http\Controllers\Panitia\PembayaranController as PembayaranPanitiaController;
use App\Http\Controllers\Panitia\PendaftaranController as PendaftaranPanitiaController;
use App\Http\Controllers\Siswa\DaftarUlangController as DaftarUlangSiswaController;
use App\Http\Controllers\Siswa\FormulirController;
use App\Http\Controllers\Siswa\PembayaranController;
use App\Http\Controllers\Siswa\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PengumumanPublikController::class, 'beranda'])->name('beranda');

// Pengumuman publik: dapat dibaca tanpa login. Aturan keterbukaan
// (dipublikasikan + sudah melewati tanggal publikasi) diperiksa di Controller.
Route::get('/pengumuman', [PengumumanPublikController::class, 'index'])
    ->name('pengumuman.index');
Route::get('/pengumuman/{pengumuman}', [PengumumanPublikController::class, 'show'])
    ->name('pengumuman.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    Route::get('/panitia/dashboard', [DashboardController::class, 'panitia'])
        ->middleware('role:panitia')
        ->name('panitia.dashboard');

    Route::get('/siswa/dashboard', [DashboardController::class, 'siswa'])
        ->middleware('role:calon_siswa')
        ->name('siswa.dashboard');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        // Route statis /pengumuman/create didaftarkan sebelum route parameter
        // /pengumuman/{pengumuman} agar tidak tertangkap sebagai {pengumuman}.
        Route::get('/pengumuman', [PengumumanAdminController::class, 'index'])
            ->name('pengumuman.index');
        Route::get('/pengumuman/create', [PengumumanAdminController::class, 'create'])
            ->name('pengumuman.create');
        Route::post('/pengumuman', [PengumumanAdminController::class, 'store'])
            ->name('pengumuman.store');
        Route::get('/pengumuman/{pengumuman}/edit', [PengumumanAdminController::class, 'edit'])
            ->name('pengumuman.edit');
        Route::match(['put', 'patch'], '/pengumuman/{pengumuman}', [PengumumanAdminController::class, 'update'])
            ->name('pengumuman.update');
        Route::delete('/pengumuman/{pengumuman}', [PengumumanAdminController::class, 'destroy'])
            ->name('pengumuman.destroy');

        // Route statis /create didaftarkan sebelum route parameter agar tidak
        // tertangkap sebagai {tahun_ajaran} / {kelas}.
        Route::get('/tahun-ajaran', [TahunAjaranAdminController::class, 'index'])
            ->name('tahun-ajaran.index');
        Route::get('/tahun-ajaran/create', [TahunAjaranAdminController::class, 'create'])
            ->name('tahun-ajaran.create');
        Route::post('/tahun-ajaran', [TahunAjaranAdminController::class, 'store'])
            ->name('tahun-ajaran.store');
        Route::get('/tahun-ajaran/{tahun_ajaran}/edit', [TahunAjaranAdminController::class, 'edit'])
            ->name('tahun-ajaran.edit');
        Route::match(['put', 'patch'], '/tahun-ajaran/{tahun_ajaran}', [TahunAjaranAdminController::class, 'update'])
            ->name('tahun-ajaran.update');
        Route::post('/tahun-ajaran/{tahun_ajaran}/aktivasi', [TahunAjaranAdminController::class, 'aktivasi'])
            ->name('tahun-ajaran.aktivasi');
        Route::post('/tahun-ajaran/{tahun_ajaran}/nonaktifkan', [TahunAjaranAdminController::class, 'nonaktifkan'])
            ->name('tahun-ajaran.nonaktifkan');
        Route::delete('/tahun-ajaran/{tahun_ajaran}', [TahunAjaranAdminController::class, 'destroy'])
            ->name('tahun-ajaran.destroy');

        Route::get('/kelas', [KelasAdminController::class, 'index'])
            ->name('kelas.index');
        Route::get('/kelas/create', [KelasAdminController::class, 'create'])
            ->name('kelas.create');
        Route::post('/kelas', [KelasAdminController::class, 'store'])
            ->name('kelas.store');
        Route::get('/kelas/{kelas}/edit', [KelasAdminController::class, 'edit'])
            ->name('kelas.edit');
        Route::match(['put', 'patch'], '/kelas/{kelas}', [KelasAdminController::class, 'update'])
            ->name('kelas.update');
        Route::patch('/kelas/{kelas}/status', [KelasAdminController::class, 'ubahStatus'])
            ->name('kelas.status');
        Route::delete('/kelas/{kelas}', [KelasAdminController::class, 'destroy'])
            ->name('kelas.destroy');

        // Data Pendaftar untuk Admin: hanya baca. Memakai ulang controller dan
        // Blade Panitia. Seluruh aksi tulis (verifikasi, aktivasi ulang, unduh)
        // tetap hanya tersedia melalui route Panitia yang dijaga role:panitia.
        Route::get('/pendaftaran', [PendaftaranPanitiaController::class, 'index'])
            ->name('pendaftaran.index');
        Route::get('/verifikasi-berkas', [PendaftaranPanitiaController::class, 'berkasIndex'])
            ->name('pendaftaran.berkas.index');
        Route::get('/pendaftaran/{pendaftaran}', [PendaftaranPanitiaController::class, 'show'])
            ->name('pendaftaran.show');

        // Unduh berkas untuk Admin: hanya baca. Memakai ulang method unduhBerkas
        // Panitia yang sudah memeriksa awalan path milik pendaftaran bersangkutan.
        // Aksi verifikasi tetap tidak tersedia untuk Admin.
        Route::get('/berkas/{berkas}/unduh', [PendaftaranPanitiaController::class, 'unduhBerkas'])
            ->name('pendaftaran.unduh-berkas');

        // Pembayaran & Tagihan untuk Admin: hanya baca. Memakai ulang controller
        // dan Blade Panitia. Endpoint verifikasi (POST) tetap hanya tersedia
        // melalui route Panitia yang dijaga role:panitia.
        Route::get('/pembayaran', [PembayaranPanitiaController::class, 'index'])
            ->name('pembayaran.index');
        Route::get('/verifikasi-pembayaran', [PembayaranPanitiaController::class, 'riwayat'])
            ->name('pembayaran.riwayat');
        Route::get('/pembayaran/{pembayaran}/bukti', [PembayaranPanitiaController::class, 'bukti'])
            ->name('pembayaran.bukti');
        Route::get('/pembayaran/{pembayaran}', [PembayaranPanitiaController::class, 'show'])
            ->name('pembayaran.show');

        // Manajemen Pengguna untuk Admin. Route statis /pengguna/create
        // didaftarkan sebelum route parameter /pengguna/{user} agar kata
        // "create" tidak dianggap sebagai ID pengguna.
        Route::get('/pengguna', [PenggunaAdminController::class, 'index'])
            ->name('pengguna.index');
        Route::get('/pengguna/create', [PenggunaAdminController::class, 'create'])
            ->name('pengguna.create');
        Route::post('/pengguna', [PenggunaAdminController::class, 'store'])
            ->name('pengguna.store');
        Route::get('/pengguna/{user}', [PenggunaAdminController::class, 'show'])
            ->name('pengguna.show');
    });

    Route::middleware('role:calon_siswa')->group(function () {
        Route::get('/siswa/pendaftaran', [PendaftaranController::class, 'create'])
            ->name('siswa.pendaftaran.create');
        Route::post('/siswa/pendaftaran', [PendaftaranController::class, 'store'])
            ->name('siswa.pendaftaran.store');

        Route::get('/siswa/formulir', [FormulirController::class, 'edit'])
            ->name('siswa.formulir.edit');
        Route::put('/siswa/formulir', [FormulirController::class, 'update'])
            ->name('siswa.formulir.update');

        Route::get('/siswa/berkas', [BerkasController::class, 'index'])
            ->name('siswa.berkas.index');
        Route::post('/siswa/berkas', [BerkasController::class, 'store'])
            ->name('siswa.berkas.store');

        Route::get('/siswa/pembayaran', [PembayaranController::class, 'index'])
            ->name('siswa.pembayaran.index');
        Route::post('/siswa/pembayaran', [PembayaranController::class, 'store'])
            ->name('siswa.pembayaran.store');
        Route::get('/siswa/pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'bukti'])
            ->name('siswa.pembayaran.bukti');

        // Daftar ulang calon siswa bersifat hanya baca. Kepemilikan data
        // ditentukan dari relasi calon siswa yang login, bukan dari input.
        Route::get('/siswa/daftar-ulang', [DaftarUlangSiswaController::class, 'index'])
            ->name('siswa.daftar-ulang.index');
    });

    Route::middleware('role:panitia')->prefix('panitia')->name('panitia.')->group(function () {
        Route::get('/pembayaran', [PembayaranPanitiaController::class, 'index'])
            ->name('pembayaran.index');
        Route::post('/pembayaran/{pembayaran}/verifikasi', [PembayaranPanitiaController::class, 'verifikasi'])
            ->name('pembayaran.verifikasi');
        Route::get('/pembayaran/{pembayaran}/bukti', [PembayaranPanitiaController::class, 'bukti'])
            ->name('pembayaran.bukti');
        Route::get('/verifikasi-pembayaran', [PembayaranPanitiaController::class, 'riwayat'])
            ->name('pembayaran.riwayat');
        Route::get('/pembayaran/{pembayaran}', [PembayaranPanitiaController::class, 'show'])
            ->name('pembayaran.show');

        Route::get('/pendaftaran', [PendaftaranPanitiaController::class, 'index'])
            ->name('pendaftaran.index');
        Route::get('/verifikasi-berkas', [PendaftaranPanitiaController::class, 'berkasIndex'])
            ->name('pendaftaran.berkas.index');
        Route::post('/pendaftaran/{pendaftaran}/verifikasi', [PendaftaranPanitiaController::class, 'verifikasiPendaftaran'])
            ->name('pendaftaran.verifikasi');
        Route::post('/pendaftaran/{pendaftaran}/aktivasi-ulang', [PendaftaranPanitiaController::class, 'aktivasiUlang'])
            ->name('pendaftaran.aktivasi-ulang');
        Route::post('/berkas/{berkas}/verifikasi', [PendaftaranPanitiaController::class, 'verifikasiBerkas'])
            ->name('pendaftaran.verifikasi-berkas');
        Route::get('/berkas/{berkas}/unduh', [PendaftaranPanitiaController::class, 'unduhBerkas'])
            ->name('pendaftaran.unduh-berkas');
        Route::get('/pendaftaran/{pendaftaran}', [PendaftaranPanitiaController::class, 'show'])
            ->name('pendaftaran.show');

        Route::get('/daftar-ulang', [DaftarUlangPanitiaController::class, 'index'])
            ->name('daftar-ulang.index');
        Route::post('/daftar-ulang/{pendaftaran}/proses', [DaftarUlangPanitiaController::class, 'proses'])
            ->name('daftar-ulang.proses');
    });
});
