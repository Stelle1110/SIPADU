<?php

use App\Enums\JenisTagihan;

return [

    /*
    |--------------------------------------------------------------------------
    | Nominal Biaya PPDB
    |--------------------------------------------------------------------------
    |
    | Sumber tunggal nominal biaya PPDB. Seluruh pembuatan tagihan otomatis
    | membaca nilai dari sini, sehingga tidak ada angka biaya yang ditulis
    | langsung di dalam service maupun controller.
    |
    | Kunci mengikuti nilai backed enum JenisTagihan. Ubah nilai di sini bila
    | kebijakan biaya sekolah berubah; tagihan yang sudah terlanjur dibuat
    | tidak ikut berubah karena nominalnya tersimpan pada baris tagihan.
    |
    | Catatan `seragam`: nominalnya 0 dan TIDAK dipakai untuk membuat tagihan
    | otomatis. Tagihan seragam baru dibuat bila kebijakan biayanya ditetapkan
    | secara resmi. Nilai 0 sengaja dipilih agar tidak mengarang nominal.
    |
    */

    'biaya' => [

        JenisTagihan::BiayaPendaftaran->value => (int) env('PPDB_BIAYA_PENDAFTARAN', 200_000),

        JenisTagihan::DaftarUlang->value => (int) env('PPDB_BIAYA_DAFTAR_ULANG', 1_500_000),

        JenisTagihan::UangPangkal->value => (int) env('PPDB_BIAYA_UANG_PANGKAL', 3_000_000),

        // Belum ditetapkan kebijakannya; tidak dipakai untuk pembuatan otomatis.
        JenisTagihan::Seragam->value => (int) env('PPDB_BIAYA_SERAGAM', 0),

    ],

    /*
    |--------------------------------------------------------------------------
    | Jenis Tagihan Otomatis
    |--------------------------------------------------------------------------
    |
    | Menentukan tagihan jenis apa saja yang dibuat otomatis oleh sistem, dan
    | pada tahap pendaftaran apa. `seragam` sengaja tidak tercantum karena
    | belum memiliki kebijakan biaya resmi.
    |
    */

    'otomatis' => [

        // Dibuat ketika pendaftaran berhasil dibuat.
        'saat_pendaftaran' => [
            JenisTagihan::BiayaPendaftaran->value,
        ],

        // Dibuat ketika pendaftaran berstatus diterima.
        'saat_diterima' => [
            JenisTagihan::DaftarUlang->value,
            JenisTagihan::UangPangkal->value,
        ],

    ],

];