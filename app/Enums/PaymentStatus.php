<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Initiated = 'initiated';
    case Submitted = 'submitted';
    case UnderReview = 'under_review';
    case Verified = 'verified';
    case PartiallyPaid = 'partially_paid';
    case Overpaid = 'overpaid';
    case Failed = 'failed';
    case Rejected = 'rejected';
    case PartiallyRefunded = 'partially_refunded';
    case Refunded = 'refunded';
    case Cancelled = 'cancelled';

    /**
     * Get the English label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Initiated => 'Initiated',
            self::Submitted => 'Submitted',
            self::UnderReview => 'Under Review',
            self::Verified => 'Verified',
            self::PartiallyPaid => 'Partially Paid',
            self::Overpaid => 'Overpaid — manual review',
            self::Failed => 'Failed',
            self::Rejected => 'Rejected',
            self::PartiallyRefunded => 'Partially Refunded',
            self::Refunded => 'Refunded',
            self::Cancelled => 'Cancelled',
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
