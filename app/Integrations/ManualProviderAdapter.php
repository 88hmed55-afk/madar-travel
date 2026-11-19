<?php

namespace App\Integrations;

use App\Integrations\Contracts\ProviderAdapter;

/**
 * Honest operational fallback: collects a request and hands it to a human.
 * It never invents availability, prices, tickets, vouchers or confirmations.
 */
final class ManualProviderAdapter implements ProviderAdapter
{
    public function __construct(private readonly string $purpose) {}

    public function name(): string
    {
        return 'manual:'.$this->purpose;
    }

    public function isLive(): bool
    {
        return false;
    }

    public function search(array $criteria): array
    {
        return [
            'offers' => [],
            'status' => 'manual_review',
            'message' => __('messages.manual_provider_message'),
            'queried_at' => now()->toIso8601String(),
        ];
    }

    public function recheck(string $reference): array
    {
        return [
            'valid' => false,
            'status' => 'manual_review',
            'price' => null,
            'currency' => null,
            'message' => __('messages.manual_recheck_message'),
        ];
    }

    public function confirm(string $reference, array $payload = []): array
    {
        return [
            'status' => 'pending_manual_confirmation',
            'external_reference' => null,
            'message' => __('messages.manual_confirm_message'),
        ];
    }
}
