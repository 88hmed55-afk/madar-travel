<?php

namespace Tests\Unit;

use App\Support\Idempotency;
use App\Support\Money;
use InvalidArgumentException;
use RuntimeException;
use Tests\TestCase;

final class MoneyTest extends TestCase
{
    public function test_decimal_arithmetic_does_not_drift_like_floats(): void
    {
        $a = Money::make('0.10', 'USD');
        $sum = $a->add($a)->add($a);

        $this->assertSame('0.30', $sum->value());
        $this->assertSame('0.30', $sum->multiply('1')->value());
        $this->assertSame('0.20', $sum->subtract(Money::make('0.10', 'USD'))->value());
        $this->assertSame('0.30', Money::zero('USD')->add($sum)->value());
    }

    public function test_currencies_cannot_be_mixed_without_explicit_conversion(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Money::make('1.00', 'USD')->add(Money::make('1.00', 'YER'));
    }

    public function test_fx_snapshot_is_an_explicit_historical_record(): void
    {
        $snapshot = Money::fxSnapshot('USD', 'YER', '1.2345', 'company_setting');

        $this->assertSame('USD', $snapshot['from']);
        $this->assertSame('YER', $snapshot['to']);
        $this->assertSame('1.2345', $snapshot['rate']);
        $this->assertSame('company_setting', $snapshot['source']);
        $this->assertArrayHasKey('recorded_at', $snapshot);

        $converted = Money::make('10.00', 'USD')->convertTo('YER', '1.2345');
        $this->assertSame('12.34', $converted->value());
        $this->assertSame('YER', $converted->currencyCode);
    }

    public function test_idempotency_keys_are_validated(): void
    {
        $this->assertSame('valid-key-1234', Idempotency::assertKey('valid-key-1234'));

        try {
            Idempotency::assertKey('bad key!');
            $this->fail('An invalid idempotency key must be rejected.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('Invalid idempotency key', $exception->getMessage());
        }
    }
}
