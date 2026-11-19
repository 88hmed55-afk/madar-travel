<?php

namespace App\Support;

use App\Models\Currency;
use InvalidArgumentException;

/**
 * Decimal-safe money arithmetic. Never uses floats for storage or calculation.
 */
final class Money
{
    private function __construct(
        public readonly string $amount,
        public readonly string $currencyCode,
        public readonly int $scale
    ) {}

    public static function make(string|int|float $amount, string $currencyCode): self
    {
        $currency = Currency::where('code', $currencyCode)->first();
        $scale = $currency?->decimal_places ?? 2;

        return new self(self::normalize((string) $amount, $scale), $currencyCode, $scale);
    }

    public static function zero(string $currencyCode): self
    {
        return self::make('0', $currencyCode);
    }

    private static function normalize(string $amount, int $scale): string
    {
        $amount = str_replace(',', '', trim($amount));

        if (! preg_match('/^-?\d+(\.\d+)?$/', $amount)) {
            throw new InvalidArgumentException('Invalid decimal amount: '.$amount);
        }

        return bcadd($amount, '0', $scale);
    }

    private function assertSameCurrency(self $other): void
    {
        if ($this->currencyCode !== $other->currencyCode) {
            throw new InvalidArgumentException('Cannot mix currencies without an explicit FX conversion.');
        }
    }

    public function add(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self(bcadd($this->amount, $other->amount, $this->scale), $this->currencyCode, $this->scale);
    }

    public function subtract(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self(bcsub($this->amount, $other->amount, $this->scale), $this->currencyCode, $this->scale);
    }

    public function multiply(string $factor): self
    {
        return new self(bcmul($this->amount, $factor, $this->scale), $this->currencyCode, $this->scale);
    }

    public function divide(string $divisor, int $roundingScale): self
    {
        if (bccomp($divisor, '0', 8) === 0) {
            throw new InvalidArgumentException('Division by zero.');
        }

        return new self(bcdiv($this->amount, $divisor, $roundingScale), $this->currencyCode, $this->scale);
    }

    public function percentage(string $percent): self
    {
        return $this->multiply(bcdiv($percent, '100', 8));
    }

    public function isNegative(): bool
    {
        return bccomp($this->amount, '0', $this->scale) < 0;
    }

    public function isZero(): bool
    {
        return bccomp($this->amount, '0', $this->scale) === 0;
    }

    public function greaterThan(self $other): bool
    {
        $this->assertSameCurrency($other);

        return bccomp($this->amount, $other->amount, $this->scale) > 0;
    }

    public function value(): string
    {
        return $this->amount;
    }

    public function toFloat(): float
    {
        return (float) $this->amount;
    }

    /**
     * Convert using an explicit historical rate snapshot. Never modifies past records.
     */
    public function convertTo(string $targetCurrency, string $rate, int $targetScale = 2): self
    {
        $converted = bcmul($this->amount, $rate, max($this->scale, 8));

        return new self(bcadd($converted, '0', $targetScale), $targetCurrency, $targetScale);
    }

    public static function fxSnapshot(string $from, string $to, string $rate, string $source): array
    {
        return [
            'from' => $from,
            'to' => $to,
            'rate' => $rate,
            'source' => $source,
            'recorded_at' => now()->toIso8601String(),
        ];
    }
}
