<?php

namespace App\Enums;

enum StatusTagihan: string
{
    case BelumDibayar = 'belum_dibayar';
    case DibayarSebagian = 'dibayar_sebagian';
    case Lunas = 'lunas';

    /**
     * Get the human-readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::BelumDibayar => 'Belum Dibayar',
            self::DibayarSebagian => 'Dibayar Sebagian',
            self::Lunas => 'Lunas',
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