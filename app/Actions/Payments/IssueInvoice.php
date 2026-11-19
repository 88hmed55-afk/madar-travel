<?php

namespace App\Actions\Payments;

use App\Models\Booking;
use App\Models\Invoice;
use App\Support\Money;
use Illuminate\Support\Facades\DB;

final class IssueInvoice
{
    public function handle(int $bookingId): Invoice
    {
        return DB::transaction(function () use ($bookingId) {
            $booking = Booking::whereKey($bookingId)->lockForUpdate()->firstOrFail();
            $currency = $booking->currency;
            $subtotal = Money::make($booking->subtotal, $currency->code);
            $tax = Money::make($booking->tax, $currency->code);
            $total = Money::make($booking->total, $currency->code);

            $invoice = Invoice::create([
                'booking_id' => $booking->id,
                'invoice_no' => madar_unique_reference('invoices', 'invoice_no', 'INV', 10),
                'currency_id' => $currency->id,
                'subtotal' => $subtotal->value(),
                'tax' => $tax->value(),
                'total' => $total->value(),
                'fx_snapshot' => $booking->fx_snapshot,
                'status' => 'issued',
                'issued_at' => now(),
                'issued_by' => auth()->id(),
            ]);

            foreach ($booking->items as $item) {
                $invoice->items()->create([
                    'description' => $item->description_snapshot,
                    'quantity' => $item->qty,
                    'unit_price' => $item->unit_price,
                    'tax' => 0,
                    'total' => $item->total,
                ]);
            }

            madar_audit('invoice.issued', $invoice, null, $invoice->toArray(), 'Invoice issued from immutable booking totals.');

            return $invoice;
        });
    }
}
