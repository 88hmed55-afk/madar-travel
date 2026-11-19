# مراجعة الأمن والخصوصية — MADAR
## Security & Privacy Review — MADAR

> **المرجع الملزم:** `docs/MADAR_Master_Blueprint_AI.md` (الأقسام 2.2، 9.7، 11، 13.1). تاريخ المراجعة: 19 نوفمبر 2026.
>
> **نوع المراجعة:** مراجعة تصميم/كود ثابتة (static review) قائمة على الملفات الموجودة. **لم تُجرَ بعد اختبارات الاختراق/IDOR/CSRF الآلية**؛ النتائج الواردة هنا ليست شهادة امتثال نهائية. راجع `docs/TEST_REPORT.md`.

---

## 1. نموذج التهديد Threat model (مختصر)

| التهديد | الأصل المعني | الضابط الحالي |
| --- | --- | --- |
| تسجيل دخول بالتخمين/تعداد الحسابات | `AuthController@login` | `RateLimiter` (5/دقيقة/IP+بريد)، رسالة موحّدة `invalid_credentials`، لا كشف لوجود الحساب، إعادة توليد الجلسة. |
| وصول موظف لبيانات فرع آخر | كل موارد الإدارة | `ScopePermissionsToBranch` + Spatie `branch_id` + `madar_current_branch_id()` + `Booking::forBranch()`. |
| IDOR بتغيير المعرّف/المرجع | حجوزات العملاء، التتبع | `ResourcePolicy::isOwner`، scopes `ownedBy`، جلسة `madar.tracked.{reference}` إلزامية قبل عرض التتبع. |
| تصعيد امتياز/وصول إدارة غير مصرّح | `admin.*` | `Gate::access.admin` + `EnsureAdminAccess` + Policy لكل نموذج + منح الصلاحيات من seeder فقط. |
| XSS عبر محتوى CMS | pages/blog/FAQ | Blade escaping افتراضي + `madar_sanitize_html()` (قائمة وسوم مسموحة، كل الخصائص تُزال). |
| CSRF على النماذج | كل POST/PATCH/DELETE | حماية CSRF المدمجة في مجموعة middleware الويب Laravel. |
| رفع ملف خبيث/تنفيذي | `MediaController`, إثباتات الدفع | `mimes` + `max` + تحقق MIME/امتداد + أسماء عشوائية + قرص `private`. |
| تسريب أسرار في السجلات | `activity_logs`, `notification_deliveries`, `integration_logs` | `madar_audit()` يحجب الحقول الحساسة؛ `redacted_payload/redacted_error/redacted_request/response`؛ لا PAN/CVV. |
| احتيال دفع/استرداد | `payments`, `refunds` | الإثبات ≠ `verified`؛ مراجعة مالية؛ idempotency؛ استرداد محدود بالمبلغ المتحقق؛ لا تعديل صامت. |
| تجاوز السعة | `departure_inventory` | `SeatAllocator` transaction + `lockForUpdate` + تحديث شرطي ذري. |
| كشف OTP/تخمينه | `otp_codes`, `TrackController` | `code_hash` (Hash::make) + انتهاء 10 دقائق + 3 محاولات إرسال/10 دقائق + رسالة «أُرسل إن وُجد» + عدم تسجيل الرمز. |

## 2. المصادقة Authentication

- كلمات المرور عبر `Hash::make` و`BCRYPT_ROUNDS=12` (و4 في بيئة الاختبار).
- مسارات المصادقة: `login` (GET) و**`login.store`** (POST)، `register` (GET) و**`register.store`** (POST)، `password.request/email/reset/store`، `logout`، و`2fa.setup/enable/verify/verify.post/disable`.
- **2FA إلزامية** لـ `Super Admin` و`Company Admin` و`Finance Officer` (حزمة `pragmarx/google2fa`)؛ `AuthController` يوجّه إلى setup أو verify بعد الدخول، و`EnsureAdminAccess` يمنع دخول الإدارة قبل تحقق الجلسة `madar.2fa_verified_at`.
- استعادة كلمة المرور تُعيد دائماً الرسالة نفسها؛ الرابط أحادي الاستخدام؛ تدوير `remember_token` وتدوير الجلسة عند الدخول.
- الحساب غير النشط (`status !== active`) يُخرَج وتُبطل جلساته فيmiddleware الإدارة و`Policy::before`.

## 3. التفويض ونطاق الفرع Authorization & branch scope

| الضابط | التنفيذ |
| --- | --- |
| تعيين نطاق الصلاحيات لكل طلب | **`app/Http/Middleware/ScopePermissionsToBranch.php`** مُضاف إلى web stack في `bootstrap/app.php` (`$middleware->web(append: ['locale','branch'])`). يستدعي `PermissionRegistrar::setPermissionsTeamId($branchId)` قبل أي فحص Spatie؛ يستخدم `user()->branch_id` أو الفرع `MAIN`. يمنع سقوط الأدوار إلى pivot بـ `branch_id=NULL`. |
| إعداد Spatie | `config/permission.php`: `teams=true`, `team_foreign_key=branch_id`؛ جداول `roles`/pivots تحوي العمود. |
| نطاق بيانات التطبيق | `madar_current_branch_id()` يقرأ الفرع المختار للجلسة للمسؤولين، وإلا فرع المستخدم؛ `Booking::forBranch()` و`Customer.branch_id` و`booking_requests.branch_id` و`departures.branch_id`. |
| بوابة الإدارة | `admin` alias → `EnsureAdminAccess` يتحقق من `access.admin` و`status` و2FA. |
| Policy موحّدة | `ResourcePolicy` تُسجَّل لكل `App\Models\*` في `AppServiceProvider`؛ `viewAny/create/update` حسب الصلاحية؛ `delete` يرفض Booking/BookingRequest/Payment/Invoice/Refund؛ `approve` يتطلب `approve.finance` أو Super Admin؛ `Content Editor` ممنوع صراحةً من المالية. |
| أدوار الامتياز | Super Admin يتجاوز الفحص في `before()` **بعد** فحص `status`؛ `manage.secrets` و`approve.refunds` بوابات منفصلة. |

> ملاحظة تصميم: أدوار `Branch Manager` و`Reservations Agent` وغيرها تدخل لوحة الإدارة دون 2FA لأن 2FA مُقيّدة بالأدوار الثلاثة الامتيازية؛ تُعاد مراجعتها مع سياسة الأمان المعتمدة من المالك.

## 4. سلامة الإدخال والملفات Input & files

- `FormRequest` لكل عملية حساسة مع رسائل AR/EN (`lang/ar/validation.php`, `lang/en/validation.php`).
- Eloquent/Query Builder مع معاملات مُربطة (parameterized)؛ لا بناء SQL من إدخال المستخدم.
- `madar_sanitize_html()` يسمح بقائمة وسوم تحريرية محدودة ويُزيل كل الخصائص (بما فيها event handlers) — يُطبَّق على `pages.show`.
- `MediaController@store`: `file|mimes:jpg,jpeg,png,webp,gif,pdf|max:12288`، مجلد يُطابق `^[a-zA-Z0-9_-]+$`، تخزين باسم عشوائي، منع حذف وسائط مرجعية من حجوزات/إثباتات/قسائم.
- `SubmitPaymentEvidence`: jpg/jpeg/png/webp/pdf فقط مع فحص MIME فعلي وحد 8MB؛ `storeAs` على القرص `private` بـ `visibility=private` واسم عشوائي (48 حرفاً).
- **لا فحص malware/فيروسات بعد**؛ يُوصى بإضافته قبل رفع إثباتات عامة.

## 5. البيانات الحساسة والخصوصية Sensitive data

- `travelers.document_number_encrypted` و`flight_tickets.ticket_number_encrypted` أعمدة مشفّرة؛ تقليل الجمع إلى ما يلزم بعد الحاجة.
- `otp_codes` يخزّن `code_hash` فقط؛ **لا رمز OTP في الكود أو logs أو screenshots**.
- `madar_audit()` يحجب: `password`, `password_confirmation`, `token`, `secret`, `api_key`, `cvv`, `card_number`, `document_number`, `ticket_number`، ويضيف `correlation_id` (من header `X-Correlation-ID` أو UUID). فشل الكتابة يُبلَّغ ولا يُفشل المعاملة.
- `integration_logs` و`supplier_requests` و`notification_deliveries` تحوي حقول `redacted_*` فقط؛ `credentials_reference` مرجع لا قيمة سرية.
- أسرار التهيئة: `.env` غير مرفوع؛ `.env.example` يحوي placeholders؛ كلمة مرور DB في ملف خارج المشروع؛ بيانات admin عبر متغيرات بيئة خارجية.
- موافقة الخصوصية مطلوبة في معالج الحجز (`StoreBookingRequest.consent = accepted`) وتُحفظ في `customers.consents`.
- **سياسة الاحتفاظ/الحذف وسياسة الخصوصية النهائية تنتظر اعتماد المالك**؛ لا يُنشئ النظام نصوصاً قانونية.

## 6. المدفوعات والمالية Payments

- وسائل الدفع الافتراضية تحويل بنكي/نقداً في الفرع؛ لا تخزين PAN/CVV ولا بوابة حيّة.
- رفع الإثبات يضع الدفعة `submitted` والحجز `payment_review` — **لا يحوّله إلى `verified`**؛ `ReviewPayment` وحده يفعل ذلك بعد فحص المالية.
- الدفعة `verified`/`refunded`/`partially_refunded` لا تُعدَّل بصمت؛ `financial_adjustments` و`refunds` تسجّل التصحيح.
- `ProcessRefund` يقفل الصفوف ويحسب المتبقي بـ `Money` (bcmath) ويرفض أي تجاوز؛ البلاغات محفوظة `policy_snapshot`.
- idempotency: `unique(scope, key)` + `lockForUpdate` في `Idempotency::run`؛ مفاتيح holds بادئة `quote:` في `SeatAllocator`.
- سجلات `activity_logs` و`booking_status_history` و`inventory_movements` تُقرأ ولا تُعدَّل صامتةً.

## 7. النقل والإنتاج Transport & production

- HTTPS إلزامي في الإنتاج مع cookies `Secure/HttpOnly/SameSite` وHSTS بعد ضبط HTTPS.
- `APP_DEBUG=true` محلياً فقط؛ `APP_ENV=production` و`APP_DEBUG=false` و`composer install --no-dev` في الإنتاج.
- XAMPP بيئة تطوير محلية فقط؛ لا تعريض لوحة XAMPP أو phpMyAdmin للعامة.
- **إعداد حالي يحتاج تضييق:** `bootstrap/app.php` يضبط `trustProxies(at: '*')` — مقبول محلياً لكنه يسمح بثقة رؤوس `X-Forwarded-*` من أي مصدر في الإنتاج؛ يُستبدل بقائمة IPs للـ proxy الموثوق.
- لا CSP مُفعّل بعد؛ يُوصى بإضافة Policy تدرّجية قبل النشر العام.

## 8. Findings وفتوحات مفتوحة Open findings

| # |Finding | الخطورة | الحالة |
| --- | --- | --- | --- |
| F-1 | `trustProxies('*')` في `bootstrap/app.php` | متوسطة (إنتاج) | يُضيَّق قبل النشر |
| F-2 | لا CSP ولا HSTS مُعدّان | متوسطة | يُضافان في طبقة الويب/الخادم |
| F-3 | لا فحص malware للملفات المرفوعة | متوسطة | موصى به |
| F-4 | لا مجدول لتحرير holds؛ التحرير عند التخصيص فقط | منخفضة/تشغيلية | مسجّل D-013 |
| F-5 | 2FA غير مفروض على أدوار تشغيلية غير مالية | منخفضة/سياسات | قرار المالك |
| F-6 | `ReviewPayment` يعيّن `partially_paid` عند `verified > total` (حالة دفع زائد) | منخفضة/قاعدة عمل | يُراجع في الاختبار النهائي |
| F-7 | اختبارات IDOR/CSRF/XSS/concurrency/restore لم تُشغّل بعد | عالية (للتحقق) | مجموعة الاختبارات قيد الكتابة |

## 9. خلاصة المطابقة Compliance snapshot

| الضابط (OWASP ASVS) | الحالة |
| --- | --- |
| V2 Authentication | مفروض (hash، rate limit، session rotation، 2FA للأدوار العليا) — اختبار آلي قيد الكتابة |
| V4 Authorization | مفروض server-side (Spatie + Policy + Gate + branch scope) — اختبار IDOR قيد الكتابة |
| V3 Input validation | FormRequests + escaping + sanitizer |
| V12 Files | MIME/حجم/أسماء عشوائية/private disk — فحص malware مفقود |
| V6 Sensitive data | تشفير/hashing/redaction؛ مفاتيح خارج Git |
| V7 Error handling & logging | صفحات أخطاء بلا stack trace + correlation ID + redaction |
| V14 Config & transport | placeholders في `.env.example`؛ HTTPS وCSP وHSTS وtrustProxies تحتاج ضبط إنتاج |

---

## English summary

This is a static security review of the implemented MADAR code, not a final penetration-test certificate. Authentication uses hashed passwords, rate limits, session rotation and mandatory 2FA for Super Admin, Company Admin and Finance Officer. Authorization is enforced server-side by `ResourcePolicy`, the `access.admin` gate, and — newly — **`ScopePermissionsToBranch`**, a globally registered web middleware that calls `PermissionRegistrar::setPermissionsTeamId()` on every request (using `user()->branch_id`, falling back to `MAIN`) so Spatie's `teams=true`/`branch_id` RBAC never resolves against a NULL branch. Auth routes include `login.store` and `register.store` for POST. Sensitive data is protected with encrypted document columns, hashed OTPs, redacted audit logs (`password/token/cvv/card_number/document_number/ticket_number`) and a private storage disk for payment evidence; evidence submission never verifies a payment, and refunds are capped by verified amounts with `Money`. Open findings: broad `trustProxies('*')`, no CSP/HSTS, no malware scanning, an overpayment status edge case, no scheduled hold expiry, and the automated IDOR/CSRF/concurrency/security suite still to be run.
