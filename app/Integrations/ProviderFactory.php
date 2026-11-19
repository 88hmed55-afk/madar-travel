<?php

namespace App\Integrations;

use App\Integrations\Contracts\ProviderAdapter;
use RuntimeException;

final class ProviderFactory
{
    public static function air(): ProviderAdapter
    {
        return self::resolve('air_provider', 'air');
    }

    public static function hotel(): ProviderAdapter
    {
        return self::resolve('hotel_provider', 'hotel');
    }

    public static function payment(): ProviderAdapter
    {
        return self::resolve('payment_provider', 'payment');
    }

    /**
     * Unknown or unconfigured providers deliberately fall back to the manual path.
     * A live adapter must be explicitly registered here after official docs and
     * sandbox credentials are supplied by the owner.
     */
    private static function resolve(string $configKey, string $purpose): ProviderAdapter
    {
        $configured = strtolower((string) config('madar.'.$configKey, 'manual'));

        if (! in_array($configured, ['manual', 'disabled', 'log', ''], true)) {
            report(new RuntimeException(
                "Provider [{$configured}] for {$purpose} has no registered adapter; the manual path is being used."
            ));

            return new ManualProviderAdapter($purpose);
        }

        return new ManualProviderAdapter($purpose);
    }
}
