<?php

namespace App\Enums;

enum BookingStatus: string
{
    case NewRequest = 'new_request';
    case UnderReview = 'under_review';
    case QuoteSent = 'quote_sent';
    case QuoteAccepted = 'quote_accepted';
    case AwaitingPayment = 'awaiting_payment';
    case PaymentReview = 'payment_review';
    case Confirmed = 'confirmed';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case Rejected = 'rejected';
    case Expired = 'expired';

    /**
     * Get the English label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::NewRequest => 'New Request',
            self::UnderReview => 'Under Review',
            self::QuoteSent => 'Quote Sent',
            self::QuoteAccepted => 'Quote Accepted',
            self::AwaitingPayment => 'Awaiting Payment',
            self::PaymentReview => 'Payment Review',
            self::Confirmed => 'Confirmed',
            self::InProgress => 'In Progress',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
            self::Rejected => 'Rejected',
            self::Expired => 'Expired',
        };
    }

    /**
     * Get the Arabic and English labels keyed by status value.
     *
     * @return array<string, array{ar: string, en: string}>
     */
    public static function labels(): array
    {
        return [
            self::NewRequest->value => ['ar' => 'طلب أولي', 'en' => 'New Request'],
            self::UnderReview->value => ['ar' => 'قيد المراجعة', 'en' => 'Under Review'],
            self::QuoteSent->value => ['ar' => 'تم إرسال العرض', 'en' => 'Quote Sent'],
            self::QuoteAccepted->value => ['ar' => 'تم قبول العرض', 'en' => 'Quote Accepted'],
            self::AwaitingPayment->value => ['ar' => 'بانتظار الدفع', 'en' => 'Awaiting Payment'],
            self::PaymentReview->value => ['ar' => 'قيد مراجعة الدفع', 'en' => 'Payment Review'],
            self::Confirmed->value => ['ar' => 'مؤكد', 'en' => 'Confirmed'],
            self::InProgress->value => ['ar' => 'قيد التنفيذ', 'en' => 'In Progress'],
            self::Completed->value => ['ar' => 'مكتمل', 'en' => 'Completed'],
            self::Cancelled->value => ['ar' => 'ملغي', 'en' => 'Cancelled'],
            self::Rejected->value => ['ar' => 'مرفوض', 'en' => 'Rejected'],
            self::Expired->value => ['ar' => 'منتهي', 'en' => 'Expired'],
        ];
    }

    /**
     * Get the statuses that each status may transition to.
     *
     * @return array<string, array<int, string>>
     */
    public static function allowedTransitions(): array
    {
        return [
            self::NewRequest->value => [self::UnderReview->value, self::Rejected->value],
            self::UnderReview->value => [self::QuoteSent->value, self::Rejected->value],
            self::QuoteSent->value => [self::QuoteAccepted->value, self::Expired->value, self::UnderReview->value],
            self::QuoteAccepted->value => [self::AwaitingPayment->value, self::Cancelled->value],
            self::AwaitingPayment->value => [self::PaymentReview->value, self::Cancelled->value, self::Expired->value],
            self::PaymentReview->value => [self::Confirmed->value, self::AwaitingPayment->value, self::Rejected->value],
            self::Confirmed->value => [self::InProgress->value, self::Cancelled->value],
            self::InProgress->value => [self::Completed->value, self::Cancelled->value],
            self::Completed->value => [],
            self::Cancelled->value => [],
            self::Rejected->value => [],
            self::Expired->value => [],
        ];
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
