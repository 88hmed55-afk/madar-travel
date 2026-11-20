<?php

namespace App\Integrations\Notifications;

use App\Models\NotificationDelivery;
use Illuminate\Support\Facades\Log;

/**
 * Honest fallback: records that no live provider was configured. It never
 * reports a delivery as sent, and it never logs recipient data or message bodies.
 */
final class LogNotificationAdapter implements NotificationAdapter
{
    public function send(NotificationDelivery $delivery): array
    {
        Log::info('MADAR notification delivery skipped: no live provider', [
            'delivery' => $delivery->id,
            'notification' => $delivery->notification_id,
            'channel' => $delivery->channel,
            'correlation' => madar_correlation(),
        ]);

        return [
            'status' => 'skipped',
            'error' => 'provider_not_configured',
        ];
    }
}
