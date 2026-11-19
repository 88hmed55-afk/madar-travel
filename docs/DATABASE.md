# قاعدة البيانات — MADAR
## Database Reference — MADAR

> **المرجع الملزم:** `docs/MADAR_Master_Blueprint_AI.md` (الأقسام 8.1، 9، 9.8). تاريخ التوثيق: 19 نوفمبر 2026.
>
> الوصف أدناه مطابق لملفات `database/migrations/` الفعلية، لا للجداول المقترحة في المخطط فقط.

---

## 1. بيئة الاتصال Connection environment

| العنصر | القيمة الفعلية |
| --- | --- |
| المحرك | **MariaDB 10.4.32-MariaDB** داخل XAMPP (يظهر في لوحة التحكم باسم MySQL). |
| تعريف Laravel | `DB_CONNECTION=mysql` + PDO MySQL؛ **لا يعني** أن المحرك Oracle MySQL. |
| المضيف/المنفذ | `127.0.0.1:3306`؛ يُتحقق أن المنفذ غير مستخدم من خدمة ثانية. |
| القاعدة | `madar_travel` بترميز `utf8mb4` و`utf8mb4_unicode_ci` (`DB_CHARSET`/`DB_COLLATION` في `.env.example`). |
| المستخدم | `madar_app` — صلاحياته مقتصرة على `madar_travel` فقط؛ لا يُستخدم `root` لتشغيل التطبيق. |
| كلمة المرور | خارج المشروع: `C:\Users\ZBook\AppData\Local\Temp\opencode\madar_db_pw.txt`. `.env.example` يحوي `REPLACE_WITH_LOCAL_STRONG_PASSWORD`. |
| قواعد أخرى | `sala` و`test` و`phpmyadmin` **لم تُلمس**. |
| غير مستخدم | MySQL Workbench، Oracle MySQL Server، PostgreSQL، Docker، قاعدة سحابية. |
| إعدادات ذات صلة | `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database` → جداول `sessions` (من Laravel), `cache`, `jobs`. |

> Laravel 13 يتطلب PHP 8.3+؛ CLI PHP 8.3.36 يُستخدم للتشغيل، بينما Apache/XAMPP على PHP 8.2.12 لم يُعدَّل. تفاصيل في `docs/DEPLOYMENT.md`.

## 2. مبادئ التصميم Design rules

- **InnoDB** و`utf8mb4`؛ مفاتيح داخلية `BIGINT AUTO_INCREMENT`، ومعرفات عامة عشوائية غير قابلة للتخمين (`REQ-`, `MDR-`, `CUS-`, `PAY-`, `REF-`, `INV-` عبر `madar_unique_reference()`).
- المبالغ **`DECIMAL(19,4)`** — لا FLOAT/DOUBLE؛ أسعار الصرف `DECIMAL(19,8)` مع `source`/`valid_from`/`valid_to`/`entered_by`.
- **FK حقيقية**: `restrictOnDelete()` للحجوزات والمدفوعات والفواتير والاسترداد والكتالوج المرجعي؛ `cascadeOnDelete()` فقط لجداول الترجمة/Timeline التابعة بلا تاريخ مستقل.
- **Unique** على: `currencies.code`، `booking_no`، `public_reference`، `payment_no`، `invoice_no`، `refund_no`، `locale+slug` للصفحات/البرامج/المقالات، `(scope, idempotency_key)`، `(departure_id, inventory_key)`، `(name, version)` لسياسات الإلغاء.
- **Indexes** على `status+created_at`، `branch_id+status`، `customer_id+created_at`، `departure_id+starts_at`، `supplier_id+status`، `otp(channel,destination,purpose,expires_at)` وغيرها.
- **Soft deletes** على `destinations`, `travel_packages`, `departures`, `customers`, `bookings`, `suppliers` — أرشفة لا مسح.
- **Snapshots** في `bookings.fx_snapshot/policy_snapshot/terms_snapshot`، `quotes.fx_snapshot/terms_snapshot`، `payments.fx_snapshot`، `refunds.policy_snapshot`، `booking_items.description_snapshot`، `flight_offers.snapshot_redacted`، `hotel_offers.snapshot_redacted`.
- **حساسية**: `travelers.document_number_encrypted` و`flight_tickets.ticket_number_encrypted` تُخزَّن مشفّرة؛ `otp_codes.code_hash` hash فقط؛ `system_settings.is_encrypted`؛ لا PAN/CVV في أي جدول.

## 3. قاموس الجداول Tables by group

### 3.1 الأساس والمرجع — `000001_create_core_tables.php`

| الجدول | الحقول الأساسية | الغرض |
| --- | --- | --- |
| `currencies` | `code` (3, unique), `name`, `name_ar`, `symbol`, `decimal_places`, `is_active` | YER/USD/SAR كخيارات قابلة للتعديل. |
| `branches` | `code` unique, `name`, `timezone` (افتراضي `Asia/Aden`), `locale`, `base_currency_id`, `is_active` | **الفرع `MAIN` يُنشأ في `CoreSeeder` ويُستخدم كنطاق RBAC افتراضي.** |
| `company_settings` | `company_name(_ar)`, `legal_name`, `base_currency_id`, `booking_prefix`, `tax_registration`, `working_hours` | هوية الشركة/الإعدادات (تنتظر اعتماد المالك). |
| `exchange_rates` | `from_currency_id`, `to_currency_id`, `rate`, `source`, `valid_from/to`, `entered_by` | أسعار مؤرخة؛ لا تُعيد حساب الماضي. |
| `tax_rules` / `fee_rules` | `rate`/`amount`, `type`, `applies_to`, `jurisdiction`, `effective_from/to`, `conditions_json` | قواعد قابلة للتكوين. |
| `countries` / `cities` | `iso2/iso3`, `name(_ar)`, `continent`, `country_id`, `timezone`, `latitude/longitude` | شجرة جغرافية. |
| `cancellation_policies` | `name`, `version`, `rules_json`, `effective_from/to` | نسخ السياسات؛ تُحفظ اللقطة وقت الحجز. |
| `service_types` | `code` unique, `requires_documents`, `default_workflow` | قاموس الخدمات (package/flight/hotel/visa/transport/insurance/tour). |
| `media` | `disk`, `path`, `mime`, `size`, `width/height`, `alt_text(_ar)`, `visibility` | مكتبة الوسائط؛ `disk=private` للوثائق. |
| `idempotency_keys` | `scope`, `idempotency_key`, `response_reference`, `result_snapshot`, `expires_at` | unique `(scope, key)`. |
| `otp_codes` | `channel`, `destination`, `purpose`, `code_hash`, `attempts`, `expires_at`, `used_at` | تتبع الطلب؛ لا رمز صريح. |

### 3.2 الكتالوج والمخزون — `000002_create_catalog_tables.php`

| الجدول | الحقول الأساسية | الغرض |
| --- | --- | --- |
| `destinations` | `city_id`, `parent_id`, `slug` unique, `status`, `cover_media_id`, `is_featured`, soft deletes | منع cycles Parent، أرشفة لا حذف. |
| `destination_translations` | `destination_id`, `locale`, `title`, `summary`, `body`, `best_time`, SEO | unique `(destination_id, locale)`. |
| `travel_packages` | `code` unique, `destination_id`, `cancellation_policy_id`, `status`, `duration_days/nights`, `meeting_point` | البرنامج مستقل عن مواعيده. |
| `package_translations` | `package_id`, `locale`, `title`, `slug`, `summary`, `description`, SEO | unique `(package_id, locale)` و`(locale, slug)`. |
| `package_itinerary_days` / `package_features` / `package_media` | `day_no`, `feature_type`, `sort_order`, `is_cover` | اليوميات، المشمول/غير المشمول، المعرض. |
| `departures` | `package_id`, `branch_id`, `code`, `starts_at/ends_at`, `timezone`, `sales_cutoff_at`, `status`, `sale_open`, `deposit_amount` | موعد تنفيذ مستقل. |
| `departure_prices` | `departure_id`, `currency_id`, `passenger_type`, `price`, `fees`, `valid_from/to` | سعر الموعد بالعملة. |
| `departure_inventory` | `departure_id`, `inventory_key`, `total_capacity`, `held_count`, `confirmed_count`, `version` | unique `(departure_id, inventory_key)`؛ قفل الصف في `SeatAllocator`. |
| `seat_allocations` | `booking_id`, `departure_id`, `quantity`, `status`, `expires_at`, `confirmed_at`, `idempotency_key` unique | holds/converted/released/expired. |
| `inventory_movements` | `departure_id`, `allocation_id`, `movement_type`, `quantity`, `actor_id`, `reason` | سجل append-only لحركة المقاعد. |

### 3.3 العملاء والحجوزات — `000003_create_booking_tables.php`

| الجدول | الحقول الأساسية | الغرض |
| --- | --- | --- |
| `customers` | `user_id` unique nullable, `branch_id`, `customer_no` unique, `preferred_locale`, `consents`, `lead_status`, `internal_notes` | CRM، موافقات، ملاحظات داخلية. |
| `travelers` | `customer_id`, `first/last_name`, `birth_date`, `nationality`, `document_type`, `document_number_encrypted`, `document_expiry` | أقل قدر مطلوب من الوثائق. |
| `booking_requests` | `public_reference` unique, `customer_id`, `branch_id`, `service_type`, `contact_snapshot`, `status`, `idempotency_key` unique | طلب أولي بلا خصم سعة. |
| `bookings` | `booking_no` unique, `booking_request_id` unique, `customer_id`, `branch_id`, `currency_id`, **`status`, `payment_status`, `supplier_status`**، `subtotal/fees/tax/discount/total/base_total`, `fx_snapshot`, `policy_snapshot`, `terms_snapshot` | ملف الحجز؛ الحالات منفصلة؛ لا حذف cascade. |
| `booking_items` | `booking_id`, `item_type`, `item_ref`, `description_snapshot`, `qty`, `unit_price`, `total`, `currency_id` | بنود الخدمة مجمّدة الوصف. |
| `booking_travelers` | `booking_id`, `traveler_id`, `item_id`, `traveler_role` | unique ثلاثي. |
| `booking_status_history` | `from_status`, `to_status`, `reason`, `actor_id`, `occurred_at`, `metadata` | سجل انتقالات الحجز. |
| `quotes` | `booking_id`, `quote_no` unique, `version`, `currency_id`, `subtotal/fees/taxes/discount/total/deposit`, `fx_snapshot`, `expires_at`, `status`, `terms_snapshot` | عروض immutable بإصدارات. |
| `quote_items` | `quote_id`, `description`, `qty`, `unit_price`, `tax`, `discount`, `total`, `service_ref` | بنود العرض. |
| `booking_policy_acceptances` | `booking_id`, `policy_id`, `version_snapshot`, `accepted_by/at`, `ip_address` | إثبات قبول الشروط. |

### 3.4 المالية — `000004_create_finance_tables.php`

| الجدول | الحقول الأساسية | الغرض |
| --- | --- | --- |
| `payment_methods` | `code` unique, `name(_ar)`, `instructions(_ar)`, `currency_id`, `is_active` | تحويل بنكي/نقداً في الفرع (افتراضياً). |
| `payments` | `booking_id`, `payment_no` unique, `method_id`, `currency_id`, `amount`, `base_amount`, `fx_snapshot`, `status`, `external_reference`, `idempotency_key` unique | الدفع؛ رفع الإثبات لا يعني `verified`. |
| `payment_reviews` | `payment_id`, `reviewer_id`, `decision`, `reason`, `reviewed_at` | approve/reject/clarify. |
| `payment_evidence` | `payment_id`, `media_id`, `uploaded_by/at` | الإثبات على القرص `private`. |
| `invoices` / `invoice_items` | `invoice_no` unique, `booking_id`, `currency_id`, `subtotal/tax/total`, `issued_at/by` | فاتورة ببنودها. |
| `refunds` | `payment_id`, `booking_id`, `refund_no` unique, `amount`, `base_amount`, `policy_snapshot`, `status`, `requested_by/approved_by/processed_at` | استرداد محدود بالمبلغ المتحقق. |
| `financial_adjustments` | `booking_id`, `type` (charge/credit), `amount`, `reason`, `approved_by` | تسوية موثقة بدل التعديل الصامت. |

### 3.5 الموردون والخدمات — `000005_create_supplier_tables.php`

`suppliers`, `supplier_contacts`, `supplier_services`, `supplier_requests` (بـ `redacted_payload`)؛ `flight_search_requests`, `flight_offers`, `flight_segments`, `flight_tickets`؛ `hotel_search_requests`, `hotel_offers`, `hotel_confirmations`؛ `service_products`, `service_orders`, `service_order_documents`. كل طلبات الطيران/الفنادق تبدأ كـ `pending` وتعرض عروضاً يدوية؛ لا تُملأ `offer_reference`/`ticket_number_encrypted` إلا ببيان مورد حقيقي.

### 3.6 المحتوى والتشغيل — `000006_create_cms_tables.php` و`000007_create_operations_tables.php`

`pages/page_translations`، `blog_categories/blog_posts/blog_post_translations`، `faqs/faq_translations`، `contact_messages` (منفصلة عن الحجز)، `reviews` (تُعتدل)، `coupons/coupon_redemptions`؛ ثم `notification_templates/notifications/notification_deliveries`، `activity_logs` (actor/action/subject/before/after/IP/correlation)، `system_settings`، `integration_accounts/integration_logs` (بـ `credentials_reference` و`redacted_request/response`).

### 3.7 RBAC — `2026_11_18_212104_create_permission_tables.php`

جداول Spatie: `permissions`, `roles`, `model_has_permissions`, `model_has_roles`, `role_has_permissions`. مع `teams=true` و`team_foreign_key=branch_id` تحوي جداول الأدوار/pivots عمود **`branch_id`**، فيصبح تعيين الدور ضمن فرع. middleware عام (`ScopePermissionsToBranch`) يضبط `team id` لكل طلب ويمنع pivot بقيمة NULL. التفاصيل في `docs/ARCHITECTURE.md` و`docs/SECURITY_REVIEW.md`.

### 3.8 جداول Laravel الافتراضية

`users` (مع `branch_id`, `status`, `two_factor_*`, `preferred_locale`, `timezone`)، `cache`, `jobs`، `sessions` (عند أول تشغيل بـ `SESSION_DRIVER=database`).

## 4. البذر Seeding — الترتيب important

```
DatabaseSeeder
  ├── CoreSeeder            ← أولاً: العملات، الفرع MAIN، شركة، أنواع الخدمات، وسائل الدفع، قوالب، صفحات/FAQ
  └── RolePermissionSeeder  ← ثانياً: الصلاحيات والأدوار ثم Super Admin من MADAR_ADMIN_EMAIL/PASSWORD
  (DemoContentSeeder)       ← خارج السلسلة، صريح، محلي فقط
```

**لماذا هذا الترتيب؟** RBAC مقيّد بالفرع؛ `RolePermissionSeeder` يحتاج معرّف الفرع `MAIN` ليُنشئ الأدوار وتعييناتها ضمن نطاق صالح. لذلك يسبق `CoreSeeder` الأدوار. أي تشغيل يدوي لـ `RolePermissionSeeder` وحده على قاعدة فارغة سيترك تعيينات الأدوار بلا فرع صالح.

أوامر شائعة (باستخدام CLI PHP 8.3.36):

```powershell
& "C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe" artisan migrate:fresh --seed
& "C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe" artisan db:seed --class=DemoContentSeeder
```

> تحذير: `migrate:fresh` يحذف كل الجداول؛ يُستخدم فقط في بيئة محلية/اختبار. لا يُشغّل `DemoContentSeeder` في production.

## 5. مخططات ERD

المرجع الكامل للمخططات الأربعة (Catalog / Booking / Suppliers / CMS) في ملحق `docs/MADAR_Master_Blueprint_AI.md`. نسخة مختصرة:

```mermaid
erDiagram
  BRANCHES ||--o{ USERS : assigns
  DESTINATIONS ||--o{ TRAVEL_PACKAGES : features
  TRAVEL_PACKAGES ||--o{ DEPARTURES : schedules
  DEPARTURES ||--|| DEPARTURE_INVENTORY : tracks
  DEPARTURES ||--o{ SEAT_ALLOCATIONS : allocates
  BOOKING_REQUESTS ||--o| BOOKINGS : converts
  BOOKINGS ||--o{ QUOTES : receives
  BOOKINGS ||--o{ PAYMENTS : paid_by
  PAYMENTS ||--o{ REFUNDS : refunded
  SUPPLIERS ||--o{ FLIGHT_OFFERS : returns
  HOTEL_SEARCH_REQUESTS ||--o{ HOTEL_OFFERS : returns
  ROLES }o--o{ PERMISSIONS : grants
  BRANCHES ||--o{ ROLES : "branch_id scope"
```

## 6. ملاحظات تشغيلية وقيود Operations notes

- الـ migrations نجحت سابقاً على `madar_travel`؛ لا تُطبَّق تعديلات مخطط مباشرةً عبر phpMyAdmin.
- لا توجد stored procedures أو triggers أو views مخصصة؛ المنطق كله في طبقة التطبيق.
- لا يوجد ملف DBML مستقل بعد؛ Mermaid في المخطط الرئيسي هو مرجع المخططات.
- ملف `system_settings.value` نصي مع علم `is_encrypted`؛ التشفير الفعلي للحقول الحساسة يتم في النماذج/التطبيق، لا على مستوى عمود SQL.
- النسخ الاحتياطي/الاستعادة وإجراءات ما قبل الترحيل في `docs/BACKUP_RESTORE.md` و`docs/DEPLOYMENT.md`.

---

## English summary

MADAR runs on MariaDB 10.4.32 inside XAMPP, reached through Laravel's `mysql` connection and PDO MySQL. The database is `madar_travel` with the limited user `madar_app`; `utf8mb4`, InnoDB, `DECIMAL(19,4)` money and `DECIMAL(19,8)` FX rates are used throughout. Schema is defined in seven domain migrations plus Spatie RBAC and Laravel's cache/jobs/users tables; financial and booking records use `restrictOnDelete`, translations use cascade, and catalog/booking tables use soft deletes. Money, FX and policy snapshots protect historical quotes and bookings; booking, payment, supplier and seat states are separate columns. Spatie's `teams=true`/`branch_id` model now includes a globally applied `ScopePermissionsToBranch` middleware that sets the permissions team ID per request (falling back to `MAIN`), preventing NULL-branch role pivots. `DatabaseSeeder` deliberately runs `CoreSeeder` first — creating the MAIN branch — then `RolePermissionSeeder`; `DemoContentSeeder` stays outside the chain and is local-only. Password is stored outside the repo and other XAMPP databases were untouched. Open items: no DBML file, no stored procedures, and a restore drill has not yet been executed.
