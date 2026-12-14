<?php

namespace App\Enums;

enum KategoriPengumuman: string
{
    case InformasiUmum = 'informasi_umum';
    case Jadwal = 'jadwal';
    case HasilSeleksiAdministrasi = 'hasil_seleksi_administrasi';
    case DaftarUlang = 'daftar_ulang';

    /**
     * Get the human-readable label for the announcement category.
     */
    public function label(): string
    {
        return match ($this) {
            self::InformasiUmum => 'Informasi Umum',
            self::Jadwal => 'Jadwal',
            self::HasilSeleksiAdministrasi => 'Hasil Seleksi Administrasi',
            self::DaftarUlang => 'Daftar Ulang',
        };
    }

    /**
     * Get all announcement category values as a list of strings.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
