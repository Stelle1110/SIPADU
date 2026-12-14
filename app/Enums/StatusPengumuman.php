<?php

namespace App\Enums;

enum StatusPengumuman: string
{
    case Draft = 'draft';
    case Dipublikasikan = 'dipublikasikan';

    /**
     * Get the human-readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Dipublikasikan => 'Dipublikasikan',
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
