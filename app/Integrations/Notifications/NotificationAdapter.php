<?php

namespace App\Integrations\Notifications;

use App\Models\NotificationDelivery;

interface NotificationAdapter
{
    /**
     * @return array{status: string, provider_reference?: string, error?: string}
     */
    public function send(NotificationDelivery $delivery): array;
}
