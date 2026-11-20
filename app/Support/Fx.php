<?php

namespace App\Support;

use App\Models\Currency;
use App\Models\ExchangeRate;
use RuntimeException;

/**
 * Server-side FX resolution. Client-submitted rates are never accepted.
 */
final class Fx
{
    /** @return array{rate: string, source: string, recorded_at: string} */
    public static function rateFor(string $from, string $to): array
    {
        $from = strtoupper($from);
        $to = strtoupper($to);

        if ($from === $to) {
            return ['rate' => '1', 'source' => 'same_currency', 'recorded_at' => now()->toIso8601String()];
        }

        $rate = ExchangeRate::query()
            ->where('from_currency_id', Currency::where('code', $from)->value('id'))
            ->where('to_currency_id', Currency::where('code', $to)->value('id'))
            ->where('valid_from', '<=', now())
            ->where(function ($q) {
                $q->whereNull('valid_to')->orWhere('valid_to', '>=', now());
            })
            ->latest('valid_from')
            ->first();

        if (! $rate || bccomp((string) $rate->rate, '0', 8) <= 0) {
            throw new RuntimeException('No valid exchange rate is configured for '.$from.' to '.$to.'.');
        }

        return [
            'rate' => (string) $rate->rate,
            'source' => (string) $rate->source,
            'recorded_at' => now()->toIso8601String(),
        ];
    }

    /** @return array<string, mixed> */
    public static function snapshotFor(string $from, string $to): array
    {
        $resolved = self::rateFor($from, $to);

        return Money::fxSnapshot($from, $to, $resolved['rate'], $resolved['source']);
    }

    public static function rateFromSnapshot(?array $snapshot, string $from, string $to): ?string
    {
        if (! $snapshot) {
            return null;
        }

        $snapshotFrom = strtoupper((string) ($snapshot['from'] ?? ''));
        $snapshotTo = strtoupper((string) ($snapshot['to'] ?? ($snapshot['base_currency'] ?? '')));
        $rate = (string) ($snapshot['rate'] ?? '');

        if ($snapshotFrom === strtoupper($from) && $snapshotTo === strtoupper($to)
            && preg_match('/^\d+(\.\d+)?$/', $rate) && bccomp($rate, '0', 8) > 0) {
            return $rate;
        }

        return null;
    }

    /** Derive a historical snapshot from immutable amount/base_amount values. */
    public static function derivedSnapshot(string $from, string $to, string $amount, string $baseAmount): ?array
    {
        if (bccomp($amount, '0', 8) <= 0) {
            return null;
        }

        $rate = bcdiv($baseAmount, $amount, 8);

        return bccomp($rate, '0', 8) > 0
            ? Money::fxSnapshot($from, $to, $rate, 'derived_from_payment_record')
            : null;
    }

    public static function convert(
        Money $amount,
        ?array $snapshot,
        string $targetCurrency,
        bool $allowCurrentRateFallback = false
    ): Money {
        if ($amount->currencyCode === strtoupper($targetCurrency)) {
            return $amount;
        }

        $rate = self::rateFromSnapshot($snapshot, $amount->currencyCode, $targetCurrency);

        if ($rate === null) {
            if (! $allowCurrentRateFallback) {
                throw new RuntimeException('Missing FX snapshot for '.$amount->currencyCode.' to '.$targetCurrency.'.');
            }
            $rate = self::rateFor($amount->currencyCode, $targetCurrency)['rate'];
        }

        $scale = Currency::where('code', $targetCurrency)->value('decimal_places') ?? 2;

        return $amount->convertTo($targetCurrency, $rate, (int) $scale);
    }
}
