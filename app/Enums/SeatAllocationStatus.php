<?php

namespace App\Enums;

enum SeatAllocationStatus: string
{
    case Held = 'held';
    case Confirmed = 'confirmed';
    case Released = 'released';
    case Expired = 'expired';

    /**
     * Get the English label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Held => 'Held',
            self::Confirmed => 'Confirmed',
            self::Released => 'Released',
            self::Expired => 'Expired',
        };
    }

    /**
     * Get the status options for select lists.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
