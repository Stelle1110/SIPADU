<?php

namespace App\Enums;

enum JenisTagihan: string
{
    case BiayaPendaftaran = 'biaya_pendaftaran';
    case DaftarUlang = 'daftar_ulang';
    case UangPangkal = 'uang_pangkal';
    case Seragam = 'seragam';

    /**
     * Get the human-readable label for the invoice type.
     */
    public function label(): string
    {
        return match ($this) {
            self::BiayaPendaftaran => 'Biaya Pendaftaran',
            self::DaftarUlang => 'Daftar Ulang',
            self::UangPangkal => 'Uang Pangkal',
            self::Seragam => 'Seragam',
        };
    }

    /**
     * Get all invoice type values as a list of strings.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}