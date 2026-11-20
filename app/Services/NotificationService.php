<?php

namespace App\Services;

use App\Jobs\ProcessNotificationDelivery;
use App\Models\Notification;
use App\Models\NotificationDelivery;
use App\Models\NotificationTemplate;
use App\Models\User;
use Illuminate\Support\Facades\Log;

final class NotificationService
{
    public function notifyUser(int $userId, string $eventKey, array $data = [], ?string $link = null): ?Notification
    {
        $user = User::find($userId);

        return $user ? $this->send($user->id, User::class, $user->preferred_locale, $eventKey, $data, $link) : null;
    }

    public function notifyRole(string $role, string $eventKey, array $data = [], ?string $link = null): void
    {
        User::role($role)->where('status', 'active')->chunkById(100, function ($users) use ($eventKey, $data, $link) {
            foreach ($users as $user) {
                $this->send($user->id, User::class, $user->preferred_locale, $eventKey, $data, $link);
            }
        });
    }

    public function send(int $recipientId, string $recipientType, string $locale, string $eventKey, array $data = [], ?string $link = null): Notification
    {
        $template = NotificationTemplate::where('event_key', $eventKey)
            ->where('locale', $locale)
            ->where('channel', 'database')
            ->where('is_active', true)
            ->first()
            ?? NotificationTemplate::where('event_key', $eventKey)
                ->where('locale', config('madar.default_locale'))
                ->where('channel', 'database')
                ->first();

        $title = $template?->subject ?: __('messages.notification.'.$eventKey);
        $body = $template?->body ?: json_encode($data, JSON_UNESCAPED_UNICODE);

        foreach (['title', 'body'] as $field) {
            $$field = strtr($$field, collect($data)->mapWithKeys(fn ($v, $k) => [':'.$k => (string) $v])->all());
        }

        $notification = Notification::create([
            'event_key' => $eventKey,
            'recipient_type' => $recipientType,
            'recipient_id' => $recipientId,
            'locale' => $locale,
            'title' => mb_substr($title, 0, 190),
            'body' => $body,
            'link' => $link,
        ]);

        // In-app delivery is truthfully complete as soon as the notification
        // row exists and is visible in the authenticated notification inbox.
        $delivery = NotificationDelivery::create([
            'notification_id' => $notification->id,
            'channel' => 'database',
            'provider' => 'in_app',
            'status' => 'delivered',
            'attempts' => 1,
            'sent_at' => now(),
        ]);

        $provider = (string) config('madar.notification_provider', 'log');
        if ($provider === 'log') {
            Log::info('MADAR notification', [
                'event' => $eventKey,
                'recipient' => $recipientId,
                'notification' => $notification->id,
                'correlation' => madar_correlation(),
            ]);
        }

        return $notification->setAttribute('delivery_id', $delivery->id);
    }

    /**
     * Queue an external channel delivery. Status starts as `queued` and is
     * finalized by the worker; the log adapter marks it `skipped`, never sent.
     */
    public function queueNotification(
        Notification $notification,
        string $channel,
        ?string $provider = null
    ): NotificationDelivery {
        $delivery = NotificationDelivery::create([
            'notification_id' => $notification->id,
            'channel' => $channel,
            'provider' => $provider ?: (string) config('madar.notification_provider', 'log'),
            'status' => 'queued',
            'attempts' => 0,
        ]);

        ProcessNotificationDelivery::dispatch($delivery->id);

        return $delivery;
    }
}
