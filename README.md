# MADAR Travel & Tourism — مَدار للسفر والسياحة

منصة سفر وسياحة متكاملة مبنية بـ Laravel 13 + PHP 8.3+ + Blade + Tailwind CSS v4 + Alpine.js + Vite، مع MariaDB المضمّنة في XAMPP عبر `DB_CONNECTION=mysql` و PDO MySQL. الواجهة عربية/إنجليزية مع RTL/LTR حقيقي، ولوحة إدارة محمية بـ RBAC ومراجعة هوية ثنائية العامل للأدوار الممتازة.

MADAR is a complete Laravel 13 travel and tourism platform with public pages, a customer area, and a protected admin back office. It uses MariaDB from XAMPP through Laravel's `mysql` connection (PDO MySQL), with Arabic/English RTL/LTR support.

> **Important local-environment note / ملاحظة بيئة مهمة**
> XAMPP on this machine ships PHP **8.2.12**, which is below Laravel 13's minimum of PHP **8.3**. XAMPP was **not modified**. Use the CLI PHP **8.3.36** at `C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe` and run the app with `php artisan serve`. Apache/XAMPP is not used to serve this application and must not be used as a production server.

---

## 1. Prerequisites / المتطلبات

- PHP CLI 8.3+ with `pdo_mysql`, `bcmath`, `intl`, `mbstring`, `openssl`, `zip`, `gd`.
- Composer 2.
- Node.js LTS (Node 26 was used during development) and npm.
- XAMPP MariaDB 10.4+ (10.4.32 was used). Start **only MariaDB** from XAMPP; Apache is not required.
- A dedicated empty database and limited DB user. Example used locally:
  - Database: `madar_travel`
  - User: `madar_app`
  - Existing databases `sala`, `test`, `phpmyadmin` were left untouched.

Do **not** use MySQL Workbench, a separate Oracle MySQL Server, PostgreSQL, Docker, React, a Node backend, or a cloud database.

---

## 2. Local installation / التثبيت المحلي

```powershell
# 1. Install PHP dependencies
composer install

# 2. Install front-end dependencies
npm install

# 3. Create the environment file
copy .env.example .env

# 4. Edit .env:
#    - set DB_PASSWORD to the locally generated password (never commit it)
#    - optionally set MADAR_ADMIN_EMAIL / MADAR_ADMIN_PASSWORD
#    - keep APP_LOCALE=ar (or en) and DB_CONNECTION=mysql

# 5. Generate the application key
& 'C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe' artisan key:generate

# 6. Run migrations and core seeders
& 'C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe' artisan migrate --force
& 'C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe' artisan db:seed --force

# 7. Build front-end assets
npm run build

# 8. Serve the application with the compatible CLI PHP
& 'C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe' artisan serve --host=127.0.0.1 --port=8000
```

Open `http://127.0.0.1:8000` (Arabic by default) or `http://127.0.0.1:8000/en` (English).

For local demonstration content only, run:

```powershell
& 'C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe' artisan db:seed --class=DemoContentSeeder --force
```

`DemoContentSeeder` is clearly labelled local development content. It is **not** live availability, live pricing, a ticket, or a supplier confirmation and must never be run in production.

---

## 3. Accounts / الحسابات

- The default bootstrap super admin is created only when `MADAR_ADMIN_EMAIL` and `MADAR_ADMIN_PASSWORD` are present in `.env`.
- The password is generated and stored outside the project. `.env.example` contains only `REPLACE_WITH_LOCAL_STRONG_PASSWORD`.
- Privileged roles (Super Admin, Company Admin, Finance Officer) must configure TOTP in the `2fa/setup` screen before entering the admin area.
- Customers can self-register; registration assigns the `Customer` role in the MAIN branch.

---

## 4. Main modules / الوحدات الرئيسية

| Area | What is implemented |
| --- | --- |
| Public site | Destinations, packages, departures, flights, hotels, services, offers, blog, FAQ, contact, static pages, booking wizard, tracking with rate-limited OTP |
| Customer area | Dashboard, bookings, quote acceptance, payment evidence upload, cancellations, notifications, profile |
| Admin | Dashboard, request desk, bookings, quotes, payments, invoices, refunds, CRM, flight/hotel/service desks, supplier requests, content/CMS, media, notifications, reports, logs, settings |
| Access control | Spatie RBAC with branch scope, policies, gates, 2FA for privileged roles, audit log |
| Money & inventory | Decimal money with BCMath, FX snapshots, row-locked seat allocation, idempotency keys, separate booking/payment/supplier/allocation states |
| Integrations | Manual adapters by default; no invented live provider endpoints or credentials |

---

## 5. Tests and quality / الاختبارات والجودة

```powershell
# PHP syntax check (example)
& 'C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe' -l artisan

# Feature/unit tests (SQLite in-memory)
& 'C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe' artisan test

# Front-end build
npm run build
```

See `docs/TEST_REPORT.md` for the current test status and `docs/SECURITY_REVIEW.md` for security controls and residual risks.

---

## 6. Documentation / الوثائق

- `docs/PROGRESS.md` — implementation progress by milestone.
- `docs/TRACEABILITY.md` — FR/NFR → implementation → tests.
- `docs/DECISIONS.md` — environment and engineering decisions.
- `docs/ARCHITECTURE.md` — system and middleware architecture.
- `docs/DATABASE.md` — schema, indexes, money and snapshot rules.
- `docs/SECURITY_REVIEW.md` — threat model and controls.
- `docs/TEST_REPORT.md` — executed tests and results.
- `docs/DEPLOYMENT.md` — local and production-oriented deployment notes.
- `docs/BACKUP_RESTORE.md` — MariaDB backup/restore procedure.
- `docs/USER_GUIDE.md` — admin and customer usage guide.
- `docs/MADAR_Master_Blueprint_AI.md` — binding engineering reference.

---

## 7. External dependencies / الاعتماديات الخارجية

Flight, hotel, payment and messaging providers default to disabled/manual adapters. No live API endpoint, credential, price, ticket, voucher or confirmation is invented in source. Before accepting real money or issuing real travel documents, the owner must supply official provider documentation, sandbox/live credentials, legal company details, approved cancellation and tax policies, and contact channels.

---

## 8. License

This project is delivered for the MADAR implementation task. Laravel framework itself is MIT licensed.
