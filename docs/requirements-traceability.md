# Requirements traceability (index)

The authoritative traceability matrix is [`TRACEABILITY.md`](TRACEABILITY.md). This file is kept as the path name referenced by the master blueprint (`docs/requirements-traceability.md`).

| Blueprint area | Implementation entry points | Verification |
| --- | --- | --- |
| M0 Environment | `README.md`, `docs/DECISIONS.md` | CLI PHP 8.3.36, XAMPP MariaDB 10.4, `artisan migrate` |
| M1 Scaffold | `composer.json`, `package.json`, `bootstrap/app.php` | `composer dump-autoload`, `artisan route:list` |
| M2 Schema | `database/migrations/**`, `docs/DATABASE.md` | `artisan migrate --force`, `artisan db:seed --force` |
| M3 Auth/RBAC | `AuthController`, `TwoFactorController`, policies, `ScopePermissionsToBranch` | `docs/TEST_REPORT.md` auth/RBAC cases |
| M4 CMS & catalog | admin CRUD controllers, public controllers | `docs/TEST_REPORT.md` route/content cases |
| M5 Packages & inventory | `SeatAllocator`, departure admin, actions | overbooking/idempotency tests |
| M6 Bookings & quotes | booking wizard, `CreateBookingRequest`, `IssueQuote`, `AcceptQuote` | workflow tests |
| M7 Finance | payments, invoices, refunds, `Money` | refund-cap/decimal tests |
| M8 Flights/hotels/services | manual adapters, travel desks | integration docs and manual-path tests |
| M9 Notifications/reports | `NotificationService`, report controllers | feature tests |
| M10 Admin UI | Blade views, components, admin routes | route smoke tests |
| M11 Design system | Tailwind v4, Alpine, `resources/css`, `resources/js` | `npm run build` |
| M12 QA | `tests/**` | `artisan test` |
| M13 Deployment | `docs/DEPLOYMENT.md` | documented procedure |
| M14 Backup/restore | `docs/BACKUP_RESTORE.md` | documented procedure |
| M15 Docs | `docs/**` | this file and the required documents |
| M16 Acceptance | `docs/TEST_REPORT.md`, `docs/SECURITY_REVIEW.md` | Definition of Done checklist |

External owner approvals listed in blueprint section 19 remain outside code scope and are recorded in `docs/DECISIONS.md`.
