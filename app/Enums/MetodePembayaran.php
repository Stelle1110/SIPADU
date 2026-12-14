<?php

namespace App\Enums;

enum MetodePembayaran: string
{
    case Qris = 'qris';
    case TransferManual = 'transfer_manual';

    /**
     * Get the human-readable label for the payment method.
     */
    public function label(): string
    {
        return match ($this) {
            self::Qris => 'QRIS',
            self::TransferManual => 'Transfer Bank',
        };
    }

    /**
     * Get all payment method values as a list of strings.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}