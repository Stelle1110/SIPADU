<?php

namespace App\Enums;

enum StatusDaftarUlang: string
{
    case BelumDaftarUlang = 'belum_daftar_ulang';
    case Proses = 'proses';
    case Selesai = 'selesai';

    /**
     * Get the human-readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::BelumDaftarUlang => 'Belum Daftar Ulang',
            self::Proses => 'Proses',
            self::Selesai => 'Selesai',
        };
    }

    /**
     * Get all status values as a list of strings.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}