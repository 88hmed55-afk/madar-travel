<?php

namespace App\Integrations\Contracts;

interface ProviderAdapter
{
    /** Stable provider identifier used in logs and offers. */
    public function name(): string;

    /** True only when verified credentials and a real API contract are configured. */
    public function isLive(): bool;

    /**
     * @return array{offers: array, status: string, message: string, queried_at: string}
     */
    public function search(array $criteria): array;

    /**
     * Re-checks price and availability before confirmation.
     *
     * @return array{valid: bool, status: string, price: ?string, currency: ?string, message: string}
     */
    public function recheck(string $reference): array;

    /**
     * @return array{status: string, external_reference: ?string, message: string}
     */
    public function confirm(string $reference, array $payload = []): array;
}
