<?php

namespace App\Enums;

enum ServiceOrderStatus: string
{
    case Requested = 'requested';
    case InProgress = 'in_progress';
    case AwaitingSupplier = 'awaiting_supplier';
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';
    case Completed = 'completed';

    /**
     * Get the English label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Requested => 'Requested',
            self::InProgress => 'In Progress',
            self::AwaitingSupplier => 'Awaiting Supplier',
            self::Confirmed => 'Confirmed',
            self::Cancelled => 'Cancelled',
            self::Completed => 'Completed',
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
