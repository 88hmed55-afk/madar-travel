# المعمارية التقنية — MADAR
## Technical Architecture — MADAR

> **المرجع الملزم:** `docs/MADAR_Master_Blueprint_AI.md` (الأقسام 8–11). تاريخ التوثيق: 19 نوفمبر 2026.
>
> منتج واحد متكامل، لا إصدارات ناقصة. الطبقات أدناه موجودة فعلياً في `app/` و`routes/` و`resources/`.

---

## 1. نظرة عامة Overview

| الطبقة | التقنية | المسؤولية في هذا المشروع |
| --- | --- | --- |
| Presentation | Blade + Tailwind 4 + Alpine.js + Vite | SSR للصفحات العامة والإدارة ومنطقة العميل؛ AR/EN مع RTL/LTR؛ مكوّنات مشتركة (`resources/views/components`). |
| HTTP | `routes/web.php` + Controllers + Form Requests | 195 مساراً مُحمّلة؛ تحقق `FormRequest`؛ ترجمة رسائل الأخطاء AR/EN؛ `throttle` على الطلبات الحساسة. |
| Application | `app/Actions/{Bookings,Quotes,Payments}` | حالات الاستخدام المركّبة: إنشاء طلب، تحويله إلى حجز، إصدار/قبول عرض، رفع إثبات، مراجعة دفع، فاتورة، استرداد، إلغاء. |
| Domain | `app/Enums` + `app/Domain/Inventory/SeatAllocator.php` + `app/Support/Money.php` | قواعد الحالات، السعة، المال العشري، idempotency، المراجع غير القابلة للتخمين. |
| Infrastructure | Eloquent Models + `app/Integrations` + Filesystem + Spatie Permission | قاعدة MariaDB، `ManualProviderAdapter`، أقراص `public`/`private`، RBAC بنطاق فرع. |
| Cross-cutting | Policies/Gates + Middleware + Audit + Localization + Rate limiting | تفويض server-side، نطاق الفرع، 2FA، سجل تدقيق، correlation id، حماية من التكرار. |

```mermaid
flowchart LR
    A[Blade / Vite] --> B[routes/web.php]
    B --> C[Middleware: locale → branch → auth → admin]
    C --> D[FormRequest validation]
    D --> E[Controller]
    E --> F[Action / Service]
    F --> G[Domain: Money · SeatAllocator · Enums]
    G --> H[Eloquent → MariaDB]
    F --> I[ManualProviderAdapter / NotificationService]
    F --> J[Audit + Idempotency + Snapshots]
```

## 2. خريطة المجلدات Directory map

| المسار | المحتوى |
| --- | --- |
| `app/Actions/Bookings/` | `CreateBookingRequest`, `ConvertRequestToBooking`, `CancelBooking` |
| `app/Actions/Quotes/` | `IssueQuote`, `AcceptQuote` |
| `app/Actions/Payments/` | `SubmitPaymentEvidence`, `ReviewPayment`, `IssueInvoice`, `ProcessRefund` |
| `app/Domain/Inventory/` | `SeatAllocator` — كل تعديلات السعة داخل transaction مع قفل صف |
| `app/Enums/` | `BookingStatus`, `PaymentStatus`, `QuoteStatus`, `SeatAllocationStatus`, `ServiceOrderStatus`, `ContentStatus` |
| `app/Support/` | `Money` (bcmath)، `Idempotency`، `Helpers` (مراجع، تدقيق، تعقيم HTML، تنسيق عملة) |
| `app/Http/Controllers/{Public,Customer,Admin,Auth}/` | وحدات تحكم رقيقة نسبياً تفوّض المنطق إلى Actions |
| `app/Http/Requests/` | `StoreBookingRequest`, `StoreSearchRequest`, `StoreContactRequest`, `IssueQuoteRequest`, `SubmitEvidenceRequest`, `ReviewPaymentRequest`, `ProcessRefundRequest`, `CancelBookingRequest` |
| `app/Http/Middleware/` | `SetLocale`, **`ScopePermissionsToBranch`**, `EnsureAdminAccess` |
| `app/Policies/ResourcePolicy.php` | سياسة موحّدة تُسجَّل لكل النماذج عبر `AppServiceProvider` |
| `app/Integrations/` | `ProviderAdapter` (contract)، `ManualProviderAdapter`، `ProviderFactory` |
| `app/Models/` | ~80 نموذج Eloquent للكتالوج والحجز والمالية والموردين والمحتوى والتشغيل |
| `app/Services/NotificationService.php` | إشعارات داخلية + قوالب مترجمة + سجل تسليم |
| `resources/views/` | `layouts`, `public`, `customer`, `admin`, `components`, `errors` |
| `lang/{ar,en}/` | رسائل النظام والتحقق |
| `database/migrations/` | 7 migrations مجالية + RBAC + `cache`/`jobs`/`users` |
| `database/seeders/` | `CoreSeeder`، `RolePermissionSeeder`، `DemoContentSeeder` |
| `storage/app/{private,public}/` | وثائق/إثباتات خاصة مقابل وسائط عامة |

## 3. سلسلة الطلب والقبول Request pipeline

1. **Web middleware stack:** `bootstrap/app.php` يضيف `locale` ثم **`branch`** إلى group الويب:
   - `SetLocale` يضبط اللغة من الجلسة/المسار (`ar|en`) ويضبط الاتجاه.
   - **`ScopePermissionsToBranch`** ينفّذ `PermissionRegistrar::setPermissionsTeamId()` قبل أي فحص دور أو صلاحية. يعتمد على `user()->branch_id`، ويقع back إلى معرّف الفرع `MAIN` للزائر/المستخدم غير المرتبط بفرع. هذا يمنع سقوط تعيينات الأدوار إلى pivot بـ `branch_id = NULL`. (مُسجَّل أيضاً باسم `branch` للاستخدام الصريح.)
2. **Authentication / admin gate:** المسارات المحمية بـ `auth` ثم `verified` للعميل، أو `auth` + `admin` للوحة الإدارة. `EnsureAdminAccess`:
   - يرفض غير المسجّل، ويتحقق من `Gate::access.admin`؛
   - يخرج الحساب غير النشط ويبطل الجلسة؛
   - يفرض 2FA على `Super Admin` و`Company Admin` و`Finance Officer` قبل السماح بالدخول.
3. **Validation:** كل إدخال حساس يمر عبر `FormRequest` برسائل AR/EN (مثال: `StoreBookingRequest` يتحقق من `service_type` و`travelers_count` و`consent` وصيغة `idempotency_key`).
4. **Controller → Action:** لا يُوضع منطق الأعمال في Blade؛ Actions تنفّذ داخل `DB::transaction` وتكتب `activity_logs` عبر `madar_audit()`.
5. **Response:** إعادة توجيه برسالة نجاح/خطأ أو عرض Blade مع حالات loading/empty/error/success.

> مسارات المصادقة: **GET/POST `/login`** باسمين `login` و**`login.store`**، و**GET/POST `/register`** باسمين `register` و**`register.store`**، إضافة إلى `password.request/email/reset/store` و`logout` و`2fa.*`.

## 4. نطاق الفرع وRBAC Branch-scoped RBAC

| العنصر | التنفيذ |
| --- | --- |
| بيانات النطاق | `config/permission.php`: `teams=true` و`team_foreign_key=branch_id`؛ جداول `roles` و`model_has_roles` و`model_has_permissions` تحوي عمود `branch_id`. |
| تعيين النطاق وقت الطلب | `ScopePermissionsToBranch` (عام لكل طلبات الويب) — انظر القسم 3. |
| نطاق بيانات التطبيق | `madar_current_branch_id()` في `Helpers.php`: الفرع المختار في الجلسة لـ Super Admin/Company Admin، وإلا `user()->branch_id`. scopes مثل `Booking::forBranch()`. |
| الصلاحيات | 9 صلاحيات: `manage.content`, `manage.bookings`, `manage.finance`, `manage.suppliers`, `manage.users`, `manage.settings`, `manage.secrets`, `approve.finance`, `approve.refunds`. |
| الأدوار | 11 دوراً (Super Admin … Customer/Supplier) تُعرَّف في `RolePermissionSeeder`. |
| Policy | `ResourcePolicy` يربط نماذج المالية بـ `manage.finance` والحجوزات بـ `manage.bookings`، ويتحقق من الملكية (`isOwner`)، ويرفض الحذف المنطقي للسجلات المالية/الحجوزات، ويمنع `Content Editor` من الوصول للمالية. |
| بوابة الإدارة | `access.admin` + 2FA مشروطة حسب الدور. |

> **ترتيب البذر مهم:** `DatabaseSeeder` ينفّذ `CoreSeeder` **أولاً** ثم `RolePermissionSeeder`، لأن `CoreSeeder` ينشئ الفرع `MAIN` والعملات ووسائل الدفع وأنواع الخدمات، بينما يحتاج تعيين الأدوار/franchise إلى معرّف الفرع قبل الإنشاء. `DemoContentSeeder` مستقل ولا يدخل السلسلة الافتراضية.

## 5. تدفقات العملية الحرجة Critical flows

### 5.1 طلب حجز أولي
`Public/BookingController@store` → `StoreBookingRequest` → `CreateBookingRequest::handle()` → `Idempotency::run('booking_request', …)` → `DB::transaction` (إنشاء/إيجاد Customer + BookingRequest بمرجع `REQ-…`) → `madar_audit` → إشعار دور `Reservations Agent`. **لا تُخصم مقاعد في هذه المرحلة.**

### 5.2 قبول عرض وتخصيص مقعد
`Customer/BookingController@acceptQuote` → `AcceptQuote::handle()` → قفل العرض والحجز `lockForUpdate` → فحص الصلاحية والانتهاء → تحديث الحالة إلى `awaiting_payment` → `SeatAllocator::allocate(status: held)` داخل transaction مع تحديث شرطي ذري وتسجيل `inventory_movements`. idempotency key بادئة `quote:`.

### 5.3 إثبات دفع → مراجعة → تأكيد
`Customer/PaymentController@store` → `SubmitPaymentEvidence` (تحقق MIME/حجم، تخزين على القرص `private` باسم عشوائي، `status=submitted`، حالة الحجز `payment_review`) → `Admin/PaymentController@review` → `ReviewPayment` (`approve/reject/clarify`) → عند اكتمال المبلغ المُتحقّق منه: `status=confirmed` وتحويل holds إلى `confirmed`. الدفعة المُتحقّق منها لا تُعدَّل بصمت.

### 5.4 استرداد
`Admin/RefundController@store` → `ProcessRefund` → قفل الدفعة والحجز والعملة → حساب المتبقي عبر `Money` → رفض أي مبلغ يتجاوز المتحقق غير المسترد → إنشاء `refunds` بـ `policy_snapshot` وتحديث `payment_status` إلى `partially_refunded` أو `refunded`.

### 5.5 تتبع الطلب
`Public/TrackController`: إرسال OTP بمعدّل 3/10 دقائق، تخزين `code_hash` فقط، عدم كشف وجود المرجع في الاستجابة، تحقق ثم تخزين جلسة `madar.tracked.{reference}` قبل عرض التفاصيل المختصرة.

## 6. الفصل بين الحالات State separation

| البند | الحالات/القيم |
| --- | --- |
| `bookings.status` | `new_request → under_review → quote_sent → quote_accepted → awaiting_payment → payment_review → confirmed → in_progress → completed`، مع `cancelled/rejected/expired`. الانتقالات المسموحة في `BookingStatus::allowedTransitions()`، والسجل في `booking_status_history`. |
| `bookings.payment_status` | `initiated, submitted, under_review, verified, partially_paid, failed, rejected, partially_refunded, refunded, cancelled` — مستقل عن حالة الحجز. |
| `bookings.supplier_status` | `not_required` افتراضياً؛ لا تتغير إلى `Ticketed`/`Confirmed` إلا بمرجع مورد حقيقي (غير متوفر حالياً). |
| `seat_allocations.status` | `held → confirmed` أو `released/expired` مع `expires_at` وحركات مخزون. |

اللقطات `fx_snapshot` و`policy_snapshot` و`terms_snapshot` و`description_snapshot` تحمي العروض والحجوزات السابقة من تغيّر الأسعار/السياسات لاحقاً.

## 7. التكاملات الخارجية Integrations

`ProviderFactory` يعيد `ManualProviderAdapter` دائماً في التهيئة الحالية (`manual`/`log`/`disabled`)، ويسجّل `report()` لأي اسم مزود غير مسجّل ثم يعود إلى المسار اليدوي. adapter يدعم `search()` و`recheck()` و`confirm()` لكنه يُعيد صراحةً `isLive()=false` و`manual_review`/`pending_manual_confirmation` بلا أسعار أو مراجع وهمية. الإشعارات تعمل داخل التطبيق + قناة `log`؛ لا SMTP/SMS/WhatsApp مُعدّ.

## 8. التخزين وإدارة الملفات Storage & files

- `config/filesystems.php`: القرص `public` (`storage/app/public`) للوسائط العامة، والقرص **`private`** (`storage/app/private`) للإثباتات والمستندات. `MediaController` يتحقق من `mimes` و`max:12288` ويستخدم أسماء عشوائية عبر `store()`.
- `SubmitPaymentEvidence` يتحقق من الامتداد وMIME و8MB ويستخدم `storeAs(..., ['disk' => 'private', 'visibility' => 'private'])`.
- `madar_audit()` يحجب الحقول الحساسة ويضيف `correlation_id` و`ip_address`؛ فشل كتابة التدقيق يُبلَّغ ولا يفسد المعاملة.

## 9. قيود معمارية معروفة Known limitations

1. لا توجد وظائف `app/Jobs` ولا Event/Listener ولاqueue worker فعّال؛ `QUEUE_CONNECTION=database` وجدول `jobs` موجودان لكن لا مهام مُرسَلة.
2. لا يوجد cron scheduler؛ انتهاء holds يحدث داخل `SeatAllocator` عند التخصيص فقط (انظر `docs/DECISIONS.md` D-013).
3. لا مزود حي ولا webhook مُوقّع؛ لا PAN/CVV ولا بوابة دفع.
4. التقارير جدولية + تصدير؛ لا مكتبة رسوم بيانية موصولة.
5. `bootstrap/app.php` يضبط `trustProxies(at: '*')` — يجب تضييقه قبل النشر العام (انظر `docs/SECURITY_REVIEW.md`).
6. طبقة Blade والبناء النهائي كانا قيد الاستكمال بالتوازي؛ `npm run build` لم يُشغّل بعد.

---

## English summary

MADAR follows a layered Laravel 13 architecture: Blade/Vite presentation → thin HTTP controllers with Form Requests → application Actions → domain rules (`Money`, `SeatAllocator`, status enums) → Eloquent/infrastructure → cross-cutting policies, audit and idempotency. Every web request passes `SetLocale` then **`ScopePermissionsToBranch`**, which calls `PermissionRegistrar::setPermissionsTeamId()` using `user()->branch_id` (falling back to branch `MAIN`) so Spatie's `teams=true`/`branch_id` RBAC never resolves against a NULL team. Admin access additionally requires the `access.admin` gate and 2FA for Super Admin, Company Admin and Finance Officer. Auth routes include both `login`/`login.store` and `register`/`register.store`. `DatabaseSeeder` runs `CoreSeeder` before `RolePermissionSeeder` so the MAIN branch exists before role assignment. Critical flows (booking request, quote acceptance with atomic seat hold, payment evidence/review, capped refunds, OTP tracking) are transactional, idempotent and audited, with booking/payment/supplier/seat states kept separate and FX/policy snapshots preserved. External providers are manual-only. Known gaps: no queue jobs or scheduler for hold expiry, no live adapters, tabular-only reports, broad `trustProxies('*')` to tighten before production, and final build/tests still pending.
