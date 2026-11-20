<?php

namespace App\Actions\Quotes;

use App\Models\Booking;
use App\Models\Currency;
use App\Models\DeparturePrice;
use App\Models\Quote;
use App\Support\Fx;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

final class IssueQuote
{
    public function handle(array $data): Quote
    {
        return DB::transaction(function () use ($data) {
            $booking = Booking::whereKey($data['booking_id'])->lockForUpdate()->firstOrFail();
            $currency = Currency::where('code', $data['currency_code'])->where('is_active', true)->firstOrFail();
            $base = Currency::where('code', config('madar.base_currency'))->firstOrFail();

            $lines = [];

            if (! empty($data['departure_id'])) {
                $prices = DeparturePrice::where('departure_id', $data['departure_id'])
                    ->where('currency_id', $currency->id)
                    ->where('is_active', true)
                    ->get();

                if ($prices->isEmpty()) {
                    throw new InvalidArgumentException('No published price exists for this departure and currency.');
                }

                $travelers = max(1, (int) ($data['travelers'] ?? 1));
                foreach ($prices as $price) {
                    $lines[] = [
                        'description' => 'Departure '.$data['departure_id'].' - '.$price->passenger_type,
                        'qty' => $travelers,
                        'unit_price' => $price->price,
                        'tax' => 0,
                        'discount' => 0,
                        'service_ref' => 'departure:'.$data['departure_id'],
                    ];
                }
            }

            foreach ($data['items'] ?? [] as $item) {
                $lines[] = [
                    'description' => (string) $item['description'],
                    'qty' => max(1, (int) $item['qty']),
                    'unit_price' => Money::make((string) $item['unit_price'], $currency->code)->value(),
                    'tax' => Money::make((string) ($item['tax'] ?? 0), $currency->code)->value(),
                    'discount' => Money::make((string) ($item['discount'] ?? 0), $currency->code)->value(),
                    'service_ref' => $item['service_ref'] ?? null,
                ];
            }

            if ($lines === []) {
                throw new InvalidArgumentException('A quote requires at least one priced line.');
            }

            $subtotal = Money::zero($currency->code);
            $taxes = Money::zero($currency->code);
            $discountTotal = Money::zero($currency->code);

            foreach ($lines as &$line) {
                $lineTotal = Money::make($line['unit_price'], $currency->code)
                    ->multiply((string) $line['qty']);
                $line['total'] = $lineTotal->value();
                $subtotal = $subtotal->add($lineTotal);
                $taxes = $taxes->add(Money::make($line['tax'], $currency->code));
                $discountTotal = $discountTotal->add(Money::make($line['discount'], $currency->code));
            }
            unset($line);

            $fees = Money::make((string) ($data['fees'] ?? 0), $currency->code);
            $extraDiscount = Money::make((string) ($data['discount'] ?? 0), $currency->code);
            $total = $subtotal->add($taxes)->add($fees)->subtract($discountTotal)->subtract($extraDiscount);

            if ($total->isNegative()) {
                throw new InvalidArgumentException('Quote total cannot be negative.');
            }

            // FX is resolved only from dated, sourced exchange rates. Browser
            // supplied `fx_rate`/`fx_source` values are deliberately ignored.
            $fxSnapshot = Fx::snapshotFor($currency->code, $base->code);

            $version = (int) Quote::where('booking_id', $booking->id)->max('version') + 1;
            Quote::where('booking_id', $booking->id)->where('status', 'sent')->update(['status' => 'superseded']);

            $quote = Quote::create([
                'booking_id' => $booking->id,
                'quote_no' => madar_unique_reference('quotes', 'quote_no', 'QOT', 10),
                'version' => $version,
                'currency_id' => $currency->id,
                'subtotal' => $subtotal->value(),
                'fees' => $fees->value(),
                'taxes' => $taxes->value(),
                'discount' => $discountTotal->add($extraDiscount)->value(),
                'total' => $total->value(),
                'deposit' => isset($data['deposit']) ? Money::make((string) $data['deposit'], $currency->code)->value() : null,
                'fx_snapshot' => $fxSnapshot,
                'expires_at' => now()->addHours((int) ($data['valid_hours'] ?? config('madar.quote_valid_hours'))),
                'status' => 'draft',
                'terms_snapshot' => $data['terms'] ?? null,
                'created_by' => auth()->id(),
            ]);

            foreach ($lines as $line) {
                $quote->items()->create($line);
            }

            madar_audit('quote.issued', $quote, null, $quote->toArray(), 'Quote version '.$version.' calculated server-side.');

            return $quote;
        });
    }
}
