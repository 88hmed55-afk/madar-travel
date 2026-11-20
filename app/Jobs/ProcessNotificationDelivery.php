<?php

namespace App\Jobs;

use App\Integrations\Notifications\NotificationAdapter;
use App\Models\NotificationDelivery;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Str;
use Throwable;

final class ProcessNotificationDelivery implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public readonly int $deliveryId) {}

    public function handle(): void
    {
        $delivery = NotificationDelivery::with('notification')->find($this->deliveryId);

        if (! $delivery) {
            return;
        }

        $provider = $delivery->provider ?: (string) config('madar.notification_provider', 'log');
        $adapters = (array) config('madar.notification_adapters', []);
        $adapterClass = $adapters[$provider] ?? null;

        if (! $adapterClass || ! class_exists($adapterClass) || ! is_subclass_of($adapterClass, NotificationAdapter::class)) {
            $delivery->update([
                'status' => 'skipped',
                'attempts' => $delivery->attempts + 1,
                'redacted_error' => 'provider_not_configured',
            ]);

            return;
        }

        try {
            $result = app($adapterClass)->send($delivery);
            $status = (string) ($result['status'] ?? 'failed');

            $delivery->update([
                'status' => in_array($status, ['sent', 'delivered', 'skipped', 'failed'], true) ? $status : 'failed',
                'attempts' => $delivery->attempts + 1,
                'provider_reference' => isset($result['provider_reference'])
                    ? Str::limit((string) $result['provider_reference'], 120)
                    : null,
                'redacted_error' => isset($result['error']) ? Str::limit((string) $result['error'], 240) : null,
                'sent_at' => in_array($status, ['sent', 'delivered'], true) ? now() : null,
            ]);
        } catch (Throwable $exception) {
            $delivery->update([
                'status' => 'failed',
                'attempts' => $delivery->attempts + 1,
                'redacted_error' => class_basename($exception).': '.Str::limit($exception->getMessage(), 200),
            ]);
        }
    }
}
