<?php

return [
    'base_currency' => env('MADAR_BASE_CURRENCY', 'YER'),
    'supported_locales' => ['ar', 'en'],
    'default_locale' => env('APP_LOCALE', 'ar'),
    'timezone' => env('MADAR_TIMEZONE', 'Asia/Aden'),
    'booking_prefix' => env('MADAR_BOOKING_PREFIX', 'MDR'),

    // External integrations. "manual" is an honest operational path, not a live feed.
    'air_provider' => env('AIR_PROVIDER', 'manual'),
    'hotel_provider' => env('HOTEL_PROVIDER', 'manual'),
    'payment_provider' => env('PAYMENT_PROVIDER', 'manual'),
    'notification_provider' => env('NOTIFICATION_PROVIDER', 'log'),
    // Only adapters with explicit, documented provider contracts belong here.
    // "log" is an honesty adapter: it records skipped, never sent.
    'notification_adapters' => [
        'log' => \App\Integrations\Notifications\LogNotificationAdapter::class,
    ],
    'webhook_signing_key' => env('WEBHOOK_SIGNING_KEY'),

    // Comma-separated proxy IPs/CIDRs. Never defaults to "*": arbitrary
    // X-Forwarded-* headers must not be trusted on a public deployment.
    'trusted_proxies' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('TRUSTED_PROXIES', ''))
    ))),

    'pagination' => 15,
    'hold_minutes' => (int) env('MADAR_HOLD_MINUTES', 30),
    'quote_valid_hours' => (int) env('MADAR_QUOTE_VALID_HOURS', 72),

    // Business values remain editable in the database; these are only UI-safe defaults.
    'deposit_percent_default' => (float) env('MADAR_DEPOSIT_PERCENT', 30),
];
