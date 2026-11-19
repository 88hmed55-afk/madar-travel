# Test plan / خطة الاختبار

## Objectives

Verify that every critical business invariant holds on the server, independent of the UI:

- only published content is visible publicly;
- a booking request never deducts seats;
- quotes are calculated server-side from published prices and preserved snapshots;
- seat allocation is atomic, capacity-safe and idempotent;
- uploading evidence is not a payment verification;
- refunds are capped by verified, not-yet-refunded amounts;
- RBAC, branch scope, 2FA and ownership checks cannot be bypassed;
- Arabic/English routes set the correct locale and direction.

## Test layers

| Layer | Location | Database | Notes |
| --- | --- | --- | --- |
| Unit | `tests/Unit` | none or SQLite memory | Money, helpers, idempotency key validation |
| Feature | `tests/Feature` | SQLite `:memory:` with `RefreshDatabase` | HTTP routes, auth, RBAC, localization, workflows |
| Integration | `tests/Feature` | SQLite `:memory:` | Actions with real models, transactions, row locks emulated by SQLite |
| Security | `tests/Feature` | SQLite `:memory:` | IDOR, CSRF, rate limits, role escalation, private file paths |
| Manual smoke | documented in `TEST_REPORT.md` | local MariaDB `madar_travel` | public/admin pages after `npm run build` |

## Execution

```powershell
$php = 'C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe'
& $php artisan test
```

The test environment is defined in `phpunit.xml` (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`). No test connects to the XAMPP MariaDB instance, no test runs `migrate:fresh`, and no test writes outside the in-memory database or temporary test storage.

## Required scenarios

1. **Auth** — register, login, logout, password reset, generic failures, session regeneration, 2FA setup/verify/recovery.
2. **RBAC/branch scope** — customer denied admin, staff denied permission without role, Super Admin policy bypass, privileged role redirected to 2FA.
3. **Localization** — `/ar` → `dir=rtl`, `/en` → `dir=ltr`, `POST /language/{locale}` updates session, invalid locale rejected.
4. **Booking request** — persisted with `new_request`, no inventory movement, idempotency replay returns the same reference.
5. **Inventory** — hold, overbooking rejection, confirm, release, expiry, duplicate key.
6. **Quote** — decimal totals, FX snapshot, supersede previous quote, expiry rejection, accepted quote holds seats.
7. **Payment** — evidence private and unverified, review approve/reject/clarify, full payment confirms booking.
8. **Refund** — positive amount only, capped by verified amount, policy snapshot retained, statuses updated.
9. **Cancellation** — releases seats and logs audit, does not automatically pay a refund.
10. **Concurrency & idempotency** — final seat, duplicate payment submission, duplicate webhook key (manual adapter path).
11. **Security** — no secrets in source, no OTP codes in logs, private evidence disk, CSRF token required on state-changing web requests.

Results are recorded in `docs/TEST_REPORT.md`.
