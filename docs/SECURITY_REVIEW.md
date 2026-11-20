# مراجعة الأمن والخصوصية — MADAR
## Security & Privacy Review — MADAR

> **المرجع الملزم:** `docs/MADAR_Master_Blueprint_AI.md` (الأقسام 2.2، 9.7، 11، 13.1، 16). تاريخ المراجعة: 20 نوفمبر 2026.
>
> **نوع المراجعة:** مراجعة كود + اختبارات انحدار + فحص دخان محلي. ** ليست شهادة اختراق نهائية**؛ مسح IDOR/XSS الآلي الكامل وتقييم الإنتاج لم يُنفّذا. الدليل الكامل في `docs/TEST_REPORT.md`.

---

## 1. نموذج التهديد Threat model

| التهديد | الأصل | الضابط الحالي | الحالة |
| --- | --- | --- | --- |
| تسجيل بالتخمين/تعداد حسابات | `AuthController@login` | `RateLimiter`، رسالة موحّدة، بلا كشف وجود الحساب، تدوير الجلسة | مُختبَر (`SecurityBasicsTest`) |
| وصول موظف لبيانات فرع آخر | كل شاشات الإدارة | `ScopePermissionsToBranch` + Spatie `branch_id` + `BranchScope` + `madar_assert_branch()` | مُختبَر (`EngineeringReviewTest`) |
| IDOR بتغيير المعرّف/المرجع | حجوزات العملاء، التتبع، التنزيل | `ResourcePolicy`، scopes، جلسة التتبع، `admin.media.download` | جزئي — Policy مغطّاة؛ مسح آلي كامل متبقٍ |
| تصعيد امتياز | `admin.*` | `Gate::access.admin` + `EnsureAdminAccess` + 2FA + Policy | مُختبَر (`RbacTest`) |
| XSS عبر CMS | pages/blog/FAQ | Blade escaping + `madar_sanitize_html()` | مصدر فقط؛ مسح XSS آلي متبقٍ |
| CSRF | POST/PATCH/DELETE | حماية Laravel المدمجة | مُختبَر |
| رفع ملف خبيث | Media، إثباتات الدفع | `mimes` + `max` + فحص MIME + أسماء عشوائية + قرص `private` | مُختبَر جزئياً؛ لا malware scanner |
| تسريب أسرار في السجلات | `activity_logs`، `notification_deliveries` | `madar_audit()` يحجب الحقول الحساسة؛ `redacted_*` | مُختبَر |
| احتيال دفع/استرداد | `payments`، `refunds` | الإثبات ≠ `verified`؛ مراجعة مالية؛ ربط الدفعة بالحجز؛ `requested_by` مشتق من الخادم | مُختبَر (`RefundTest` + `EngineeringReviewTest`) |
| تزوير FX من العميل | quotes/payments/refunds/reviews | `fx_rate`/`fx_source` المُرسَلة من العميل **تُتجاهل**؛ الحل من `exchange_rates` المؤرخة والمُصدرّة | مُختبَر |
| تجاوز السعة | `departure_inventory` | `SeatAllocator` transaction + `lockForUpdate` + تحديث شرطي | منطق مغطّى؛ تزامن حقيقي متبقٍ |
| كشف OTP/تخمينه | `otp_codes` | `code_hash`، انتهاء 10 دقائق، قفل بعد كل رمز خاطئ قبل `Hash::check()`، مفتاح limiter بالمرجع | مُختبَر (`EngineeringReviewTest`) |

## 2. المصادقة Authentication

- كلمات المرور عبر `Hash::make`؛ `BCRYPT_ROUNDS=12` (4 في الاختبار).
- مسارات POST الفعلية: `login.store` و`register.store`؛ استعادة كلمة المرور تُعيد الرسالة نفسها دائماً، الرابط لمرة واحدة، تدوير الجلسة.
- **2FA إلزامية** لـ Super Admin وCompany Admin وFinance Officer؛ `EnsureAdminAccess` يمنع الإدارة قبل `madar.2fa_verified_at`.
- الحساب غير النشط يُخرَج وتُبطل جلساته.
- مستخدمو QA المحليون (`qa.review.admin@madar.local`، `qa.review.customer@madar.local`) كائنات محلية بكلمات مرور عشوائية **خارج المستودع**؛ لا توجد بيانات دخول صالحة في Git.

## 3. التفويض ونطاق الفرع Authorization & branch scope

| الضابط | التنفيذ | الحالة |
| --- | --- | --- |
| تعيين فريق Spatie لكل طلب | `ScopePermissionsToBranch` مُلحق بـ web stack. **يُعيّن `team id` أولاً ثم يستدعي `BranchScope::currentId()`**؛ ترتيب عكسي كان يُخزّن أدواراً فارغة ويسبب 403 لكل مسارات الإدارة. | مُصلَح + اختبار انحدار |
| `teams=true`، `team_foreign_key=branch_id` | `config/permission.php`؛ pivots تحوي العمود. | مُعتمد |
| نطاق بيانات التطبيق | `BranchScope::allowedBranchIds/currentId/apply/authorize` + `madar_branch_scope()` + `madar_assert_branch()`. | مُختبَر |
| تبديل الفرع | `admin.branch.switch` يتحقق من الفرع المُسند والنشط ويغيّر **نطاق البيانات فقط**، لا مصدر الأدوار. | مُختبَر |
| بوابة الإدارة | alias `admin` → `EnsureAdminAccess` (`access.admin` + `status` + 2FA). | مُختبَر |
| Policy موحّدة | `ResourcePolicy` تُسجَّل لكل `App\Models\*`؛ حذف Booking/Payment/Invoice/Refund ممنوع؛ `approve` يتطلب `approve.finance` أو Super Admin. | مُختبَر |
| تنزيل وسائط خاصة | `admin.media.download` يتحقق من `admin.media.download` + تطابق الفرع، ويبثّ الملف بدل كشف رابط `private`. | مُختبَر |

## 4. سلامة الإدخال والملفات Input & files

- `FormRequest` لكل عملية حساسة مع رسائل AR/EN؛ استعلامات مُربطة؛ لا SQL من إدخال المستخدم.
- `madar_sanitize_html()` يسمح بقائمة وسوم تحريرية ويُزيل كل الخصائص.
- رفع الوسائط: `file|mimes:jpg,jpeg,png,webp,gif,pdf|max:12288`، مجلد مُقيَّد بـ regex، اسم عشوائي، منع حذف وسائط مرجعية.
- إثباتات الدفع: jpg/jpeg/png/webp/pdf + فحص MIME فعلي + 8MB + قرص `private` + اسم عشوائي.
- **لا فحص malware**؛ يُوصى بإضافته قبل استقبال إثباتات عامة.

## 5. البيانات الحساسة والخصوصية Sensitive data

- `travelers.document_number_encrypted` و`flight_tickets.ticket_number_encrypted` مشفّرة.
- `otp_codes` يخزّن `code_hash` فقط؛ **لا رمز OTP في المصدر أو السجلات أو اللقطات**؛ في `local` يعرض `TrackController` الرمز للمطوّر على الشاشة فقط.
- `madar_audit()` يحجب `password/password_confirmation/token/secret/api_key/cvv/card_number/document_number/ticket_number` ويضيف `correlation_id`.
- الأسرار: `.env` غير مرفوع؛ `.env.example` placeholders؛ كلمات مرور DB/admin في ملفات خارج المشروع.
- الصفحات القانونية تعرض **فقط** نص `Page` المنشور المعتمد من المالك؛ الصفحة غير المنشورة تظهر رسالة «غير منشورة». AI لا يصيغ نصوصاً قانونية نهائية.
- سياسة الاحتفاظ/الحذف تنتظر اعتماد المالك.

## 6. المدفوعات والمالية Payments

- وسائل افتراضية تحويل بنكي/نقداً؛ لا PAN/CVV ولا بوابة حيّة.
- الإثبات يضع الدفعة `submitted` والحجز `payment_review`؛ `ReviewPayment` وحده يُحوّل إلى `verified`، ويعالج الدفع الزائد عبر `PaymentStatus::Overpaid`.
- `ProcessRefund`: `requested_by` **مشتق من `booking.customer.user_id`** ولا يُقبل من الطلب؛ يتحقق أن الدفعة تخص الحجز؛ يقفل الصفوف، يحسب بـ `Money`، يرفض التجاوز، ويحفظ `policy_snapshot`.
- `ReviewPayment` و`Fx` يتجاهلان أي `fx_rate`/`fx_source` من العميل ويستخدمان `exchange_rates` المؤرخة والمُصدرّة (`local_demo_reference` للبيانات المحلية).
- idempotency: `unique(scope, key)` + `lockForUpdate`؛ سجلات `activity_logs` و`booking_status_history` و`inventory_movements` append-only.

## 7. النقل والإنتاج Transport & production

- HTTPS إلزامي في الإنتاج مع `Secure/HttpOnly/SameSite` وHSTS بعد ضبط HTTPS.
- `APP_ENV=production`، `APP_DEBUG=false`، `composer install --no-dev`.
- **تم تضييق `trustProxies`:** يقرأ قائمة `TRUSTED_PROXIES` من البيئة بدلاً من `'*'`؛ يجب ضبط عناوين الـ proxy الموثوقة فعلياً قبل النشر.
- XAMPP بيئة تطوير محلية فقط؛ لا تعريض لوحة XAMPP أو phpMyAdmin.
- لا CSP بعد؛ يُوصى بسياسة تدريجية قبل النشر العام.
- مجدول `madar:expire-holds` مسجّل في `bootstrap/app.php` كل دقيقة؛ **تشغيل cron/queue worker في الإنتاج متبقٍ**.

## 8. Findings — الحالة النهائية

| # | Finding | الخطورة | الحالة |
| --- | --- | --- | --- |
| F-1 | `trustProxies('*')` | متوسطة (إنتاج) | **مُصلَح جزئياً** — الآن قائمة بيئية؛ ضبط القيم متبقٍ |
| F-2 | لا CSP/HSTS | متوسطة | مفتوح — طبقة الويب/الخادم |
| F-3 | لا فحص malware للمرفوعات | متوسطة | مفتوح |
| F-4 | انتهاء holds دون مجدول | منخفضة/تشغيلية | **مُصلَح** — command مجدول؛ نشر cron متبقٍ |
| F-5 | 2FA غير مفروضة على أدوار تشغيلية | منخفضة/سياسة | قرار المالك |
| F-6 | الدفع الزائد | منخفضة/قاعدة عمل | **مُصلَح** — `PaymentStatus::Overpaid` + معالجة في `ReviewPayment` |
| F-7 | اختبارات IDOR/CSRF/XSS/concurrency/restore | عالية للتحقق | **CSRF/concurrency logic/انحدار الأمان مُختبَرة**؛ IDOR/XSS الآلي + restore drill مفتوحة |
| F-8 | ربط الاسترداد بالحجز وانتقال `requested_by` | عالية | **مُصلَح** + اختبار انحدار |
| F-9 | FX من مدخلات العميل | عالية | **مُصلَح** + اختبار انحدار |
| F-10 | كشف رابط `private` مباشر | متوسطة | **مُصلَح** — مسار تنزيل مخول + اختبار |
| F-11 | OTP يُحصي المحاولات الصحيحة فقط | متوسطة | **مُصلَح** — كل رمز خاطئ يُحصى قبل `Hash::check()` |
| F-12 | محتوى قانوني مُولَّد آلياً | عالية | **مُصلَح** — نصوص المالك المنشورة فقط |

## 9. خلاصة المطابقة Compliance snapshot

| الضابط (OWASP ASVS) | الحالة |
| --- | --- |
| V2 Authentication | مُفروض ومُختبَر (hash، rate limit، session rotation، 2FA). |
| V4 Authorization | مُفروض server-side (Spatie + Policy + Gate + branch scope + تنزيل مخول)؛ IDOR آلي كامل متبقٍ. |
| V3 Input validation | FormRequests + escaping + sanitizer. |
| V12 Files | MIME/حجم/أسماء عشوائية/قرص خاص؛ malware scanner متبقٍ. |
| V6 Sensitive data | تشفير/hashing/redaction؛ أسرار خارج Git. |
| V7 Error/logging | صفحات أخطاء بلا stack trace + correlation ID + redaction. |
| V14 Config/transport | `TRUSTED_PROXIES` بيئي؛ HTTPS/CSP/HSTS وضبط القيم متبقية للإنتاج. |

---

## English summary

Local security review updated 20 Nov 2026. Authentication uses hashed passwords, rate limits, session rotation and mandatory 2FA for privileged roles. Authorization is enforced server-side by `ResourcePolicy`, the `access.admin` gate, and `ScopePermissionsToBranch` — now with the critical fix that the Spatie team id is set **before** `BranchScope` reads roles (the previous order cached empty roles and caused 41×403). Branch switching changes data scope only. Newly hardened in this pass: refund `requested_by` is derived from the booking and the payment must belong to the route booking; client-supplied FX values are ignored in favour of dated, sourced `exchange_rates`; private media is streamed through an authorized `admin.media.download` route; every failed OTP counts toward lockout before hashing; legal pages render only owner-approved published text; `trustProxies` reads an env allow-list; overpayment uses `PaymentStatus::Overpaid`; and scheduled hold expiry is registered. Final evidence: 71 tests / 2330 assertions, 48/48 authenticated smoke, 8/8 browser checks. Open: full automated IDOR/XSS, malware scanning, CSP/HSTS, production proxy values and cron/queue worker, restore drill, live providers, and owner policy decisions.
