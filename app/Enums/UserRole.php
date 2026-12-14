<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Panitia = 'panitia';
    case CalonSiswa = 'calon_siswa';

    /**
     * Get the human-readable label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Panitia => 'Panitia',
            self::CalonSiswa => 'Calon Siswa',
        };
    }

    /**
     * Get all role values as a list of strings.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
