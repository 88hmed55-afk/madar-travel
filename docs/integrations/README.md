# Provider adapters / مزودو الخدمات

MADAR does not invent API endpoints, credentials or supplier policies. All external integrations are selected by configuration and default to an honest manual path.

| Purpose | Config key | Default | Runtime behaviour |
| --- | --- | --- | --- |
| Air search/ticketing | `AIR_PROVIDER` | `manual` | Search creates a tracked request; no live offers are shown. Staff follow up with the supplier and publish an offer only after real confirmation. |
| Hotel search/booking | `HOTEL_PROVIDER` | `manual` | Same as air. No fake room availability or confirmation numbers. |
| Payment gateway | `PAYMENT_PROVIDER` | `manual` | Customer uploads evidence; finance reviews it. No automatic verification from a file upload. |
| Notifications | `NOTIFICATION_PROVIDER` | `log` | In-app notifications are always stored; log channel records metadata only, never codes or secrets. |

## Adapter contract

Adapters live under `app/Integrations` and are resolved through `app/Integrations/ProviderFactory.php`. An adapter must:

1. return a normalized offer/status shape or an explicit `manual_review` state;
2. include provider reference, queried-at and expires-at values when a provider really supplies them;
3. never generate a ticket, voucher, booking confirmation or price when no provider response exists;
4. redact credentials and webhook payloads from logs;
5. treat webhook/idempotency keys as at-most-once events.

## Enabling a real provider

Real enablement requires owner-supplied official API documentation, sandbox and live credentials, contract terms, and an agreed data-retention policy. Those values are placed in `.env` via secret names that are documented only in private deployment notes; they are never committed. Until then, the manual workflow is the supported production path.
