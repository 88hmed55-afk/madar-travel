# تقرير الاختبارات — MADAR
## Test Report — MADAR

> **المرجع الملزم:** `docs/MADAR_Master_Blueprint_AI.md` (الأقسام 13، 13.1، 13.2، 14.1).
>
> **حالة هذا التقرير: تشغيل نهائي ناجح محلياً (LOCAL FINAL RUN PASSED).**
> التاريخ: 19 نوفمبر 2026، 01:25 (+03:00). هذا التقرير يوثّق نتائج تشغيل فعلية، وليست تقديرات. أي بند لم يُشغّل يظل موسوماً صراحةً كفتوة متبقية.

---

## 1. ملخص الحالة Status snapshot

| البند | النتيجة الفعلية |
| --- | --- |
| `php -l` على PHP التطبيق/المسارات/قاعدة البيانات/الاختبارات/التهيئة | **نجح: 214 ملفاً** |
| `php artisan route:list` | **نجح: 198 مساراً** |
| `php artisan migrate --force` على `madar_travel` (MariaDB 10.4.32) | **نجح: "Nothing to migrate"** (الـ migrations مطبقة سابقاً) |
| `php artisan db:seed --force` | **نجح: `CoreSeeder` و`RolePermissionSeeder`** |
| `php artisan route:cache` / `route:clear` | **نجح** |
| `php artisan view:cache` / `view:clear` | **نجح** |
| `npm run build` | **نجح** — Vite 7.3.8، Tailwind 4، Alpine |
| `php artisan test` | **نجح: 61 اختباراً، 2110 تأكيداً** |
| فحص دخان HTTP على المسارات العامة AR/EN | **جميع المسارات المختبرة أعادت 200** |
| مسارات الإدارة/العميل بدون مصادقة | **302 إلى login** كما متوقع، بلا 500 |
| Restore drill (السيناريو 15) | **لم يُنفّذ** — الإجراء موثّق في `docs/BACKUP_RESTORE.md` |
| اختبار اختراق آلي كامل (IDOR/CSRF/XSS/رفع) | **جزئي**؛ CSRF، rate limits، redaction، ورفع إثبات مغطاة. IDOR عبر URL كامل وXSS آلي غير منفذين. |
| E2E/هاتف/LCP | **لم يُنفّذ** |

> إصدار PHP المستخدم في كل الأوامر:
> `C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe`
> **لم يُستخدم PHP 8.2.12 الخاص بـ XAMPP/Apache**؛ تثبيت XAMPP لم يُعدَّل.

## 2. بيئة الاختبار Test environment (`phpunit.xml`)

| الإعداد | القيمة | الأثر |
| --- | --- | --- |
| `APP_ENV` | `testing` | رسائل/سلوك اختباري. |
| `DB_CONNECTION` / `DB_DATABASE` | `sqlite` / `:memory:` | قاعدة اختبار في الذاكرة، **ليست MariaDB**. |
| `CACHE_STORE` / `SESSION_DRIVER` / `QUEUE_CONNECTION` | `array` / `array` / `sync` | لا تبعية على خدمات خارجية. |
| `MAIL_MAILER` / `BROADCAST_CONNECTION` | `array` / `null` | لا إرسال حقيقي. |
| `BCRYPT_ROUNDS` | `4` | تسريع تجزئة كلمات المرور في الاختبار فقط. |
| `PULSE_ENABLED` / `TELESCOPE_ENABLED` / `NIGHTWATCH_ENABLED` | `false` | تعطيل أدوات المراقبة. |

**التركيب (fixtures):**
- `tests/TestCase.php` يستخدم `RefreshDatabase`، يبذر `CoreSeeder`، ثم مصفوفة أدوار/صلاحيات ثابتة (`seedRolesAndPermissions()`) لا تعتمد على متغيرات بيانات اعتماد المدير.
- `CreatesMadarFixtures` يوفّر `makeUser()`, `makeCustomer()`, `makeBooking()`, `makeDeparture()`, `evidenceFile()`, ومساعد نطاق Spatie.
- `withoutVite()` لأن manifest الخاص بـ Vite مُختبر بشكل منفصل عبر `npm run build`.
- لا تُكتب كلمات مرور حقيقية في الاختبارات؛ `TEST_PASSWORD` ثابت اختباري داخل الذاكرة فقط.

> **فجوة معلنة:** SQLite في الذاكرة لا يغطي سلوك MariaDB الخاص بـ `DECIMAL(19,4)` وأقفال `lockForUpdate` و`restrictOnDelete`. تم التحقق من migrations/b seeding على MariaDB، لكن اختبار التزامن متعدد العمليات على MariaDB لم يُنفّذ.

## 3. المجموعة النهائية Final suite

| الملف | الحالات | التغطية |
| --- | --- | --- |
| `tests/Unit/MoneyTest.php` | 4 | حساب عشري بلا انحراف، منع خلط العملات، لقطة FX، التحقق من مفاتيح idempotency. |
| `tests/Feature/AuthTest.php` | 9 | تسجيل/تحقق بريد، تحقق من صحة المدخلات، دخول مع تدوير الجلسة، رسائل خطأ موحّدة، logout، استعادة كلمة المرور لمرة واحدة، حماية `verified`، إعداد/تفعيل 2FA، تحقق TOTP ورموز الاسترداد. |
| `tests/Feature/BookingRequestTest.php` | 4 | طلب أولي بلا خصم مقاعد، idempotency replay، رفض مفتاح غير صالح، المسار العام للطلب والتأكيد. |
| `tests/Feature/CancellationTest.php` | 2 | إلغاء يحرّر المقاعد ويسجّل تدقيقاً بلا استرداد، منع الإلغاء المكرر. |
| `tests/Feature/InventoryTest.php` | 5 | hold/confirm/release/expiry، رفض تجاوز السعة، إعادة نفس التخصيص عند تكرار المفتاح. |
| `tests/Feature/LocalizationTest.php` | 4 | RTL/LTR، تبديل اللغة عبر `POST /language/{locale}`، رفض لغة غير مدعومة. |
| `tests/Feature/LocalizedAdminRoutingTest.php` | 3 | تحديثات إدارة مع بادئة `{locale?}` تمرّر النموذج/المعرّف الصحيحين (سجل خدمات، طلب مورد، Crud). |
| `tests/Feature/PaymentTest.php` | 6 | إثبات على القرص الخاص لا يحقق الدفع، رفض ملف غير مدعوم، دفع كلي/جزئي، مراجعات reject/clarify، منع المراجعة الصامتة بعد التسوية. |
| `tests/Feature/ProviderFlowTest.php` | 3 | مزود غير مُهيأ يعود للمسار اليدوي، بحث طيران/فنادق يخزّن طلباً بلا عروض وهمية. |
| `tests/Feature/QuoteTest.php` | 4 | حساب decimal وFX snapshot، إصدار يحل محل السابق، رفض عرض منتهي، قبول العرض يحجز المقاعد. |
| `tests/Feature/RbacTest.php` | 8 | بوابة `access.admin`، إلزام 2FA للأدوار الامتيازية، المستخدم غير النشط، Policy، فصل الصلاحيات، super admin، السجلات المالية append-only. |
| `tests/Feature/RefundTest.php` | 3 | استرداد محدّد بالمبلغ المتحقق، رفض صفر/سالب/تجاوز، الدفعات المتحقق منها فقط. |
| `tests/Feature/SecurityBasicsTest.php` | 4 | CSRF، rate limiters، تقييد محاولات الدخول، غياب كلمات مرور تجريبية في المصدر/السجلات. |
| `tests/Feature/SupplierFlowTest.php` | 2 | طلب مورد بحمولة مُخفاة، ربط طلب خدمة بحجز ومنتج ومورد. |

**الإجمالي: 61 اختباراً — 2110 تأكيداً — 11.16 ثانية.**

## 4. سيناريوهات القبول من المخطط §13.1 Acceptance scenarios

| # | السيناريو | الحالة |
| --- | --- | --- |
| 1 | تبديل عربي/إنجليزي مع الحفاظ على المحتوى والاتجاه | **مغطّى** (`LocalizationTest`) + فحص دخان AR/EN. |
| 2 | البحث عن برنامج وموعد وعرض السعر والشروط قبل الطلب | صفحات البحث والتفاصيل تعمل (200)؛ اختبار feature مخصص للفلاتر لم يُكتب. |
| 3 | الطلب الأولي لا يخصم السعة ولا يؤكد الرحلة | **مغطّى** (`BookingRequestTest`). |
| 4 | إعادة إرسال النموذج لا ينشئ سجلات مكررة | **مغطّى** (`BookingRequestTest` + `InventoryTest`). |
| 5 | عميلان متزامنان لا يتجاوزان السعة | **منطق السعة مغطّى** (`InventoryTest`)؛ تزامن HTTP متعدد العمليات على MariaDB لم يُنفّذ. |
| 6 | تعديل سعر البرنامج لا يغيّر عروضاً/حجوزات سابقة | **مغطّى جزئياً** عبر اختبارات لقطات FX/الشروط في `QuoteTest`/`MoneyTest`. |
| 7 | رفع إثبات دفع لا يجعله `verified` تلقائياً | **مغطّى** (`PaymentTest`). |
| 8 | محرر المحتوى لا يفتح المدفوعات عبر URL مباشر | **مغطّى على مستوى Gate/Policy** (`RbacTest`)؛ اختبار IDOR عبر URL كامل لم يُنفّذ. |
| 9 | عميل لا يقرأ حجز عميل آخر بتغيير ID/reference | **مغطّى على مستوى Policy** (`RbacTest`)؛ اختبار IDOR عبر URL كامل لم يُنفّذ. |
| 10 | عرض طيران منتهى لا يُؤكَّد قبل إعادة التحقق | **مغطّى بالتصميم** (`ManualProviderAdapter`)؛ لا توجد تأكيدات وهمية. |
| 11 | فشل API لا ينتج أسعاراً/تأكيدات وهمية | **مغطّى** (`ProviderFlowTest`). |
| 12 | الاسترداد لا يتجاوز المبلغ القابل للاسترداد | **مغطّى** (`RefundTest`). |
| 13 | تقارير العملات منفصلة/محوّلة بمصدر وتاريخ واضح | التقارير جدولية وتصدير موجودة؛ اختبار feature مخصص لم يُكتب. |
| 14 | الوثيقة الشخصية لا تظهر في public storage ولا تُنزَّل بلا تفويض | **مغطّى جزئياً**: الإثبات يُخزَّن على القرص الخاص (`PaymentTest`)؛ تنزيل غير مصرّح به لم يُختبر آلياً. |
| 15 | Backup يُستعاد بعلاقاته وملفاته | **لم يُنفّذ** (انظر `docs/BACKUP_RESTORE.md`). |

## 5. المستويات المتبقية Levels still open

| المستوى | الحالة |
| --- | --- |
| Unit | **مكتمل** (Money/idempotency). |
| Feature | **مكتمل للجوهر**: auth، 2FA، RBAC، booking، quote، payment، refund، cancellation، inventory، providers، localization، admin routing. |
| Integration | المسار اليدوي مغطّى؛ تكاملات حية غير متاحة (بلا credentials)، لم تُختبر. |
| Concurrency | منطق القفل/السعة مختبر تسلسلياً؛ تزامن حقيقي على MariaDB متبقٍ. |
| Security | أساسيات مغطّاة؛ IDOR عبر URL كامل وفحص XSS آلي ومسح تبعيات متبقية. |
| E2E / mobile / LCP | لم تُنفّذ. |
| Recovery | restore drill لم يُنفّذ. |

## 6. الأوامر المنفذة فعلياً Commands executed

```powershell
$php = "C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe"

# فحص نحوي شامل
Get-ChildItem -Recurse -File -Include *.php app,routes,database,tests,config |
  ForEach-Object { & $php -l $_.FullName }
# => Checked 214 PHP files / All PHP files passed php -l

& $php artisan route:list --json        # => 198 routes
& $php artisan migrate --force          # => Nothing to migrate
& $php artisan db:seed --force          # => CoreSeeder + RolePermissionSeeder OK
& $php artisan route:cache              # => OK
& $php artisan route:clear              # => OK
& $php artisan view:cache               # => OK
& $php artisan view:clear               # => OK
& $php artisan test --no-ansi           # => Tests: 61 passed (2110 assertions)
npm run build                           # => built in ~1s
composer validate --no-check-publish    # => ./composer.json is valid
```

فحص دخان HTTP على الخادم المحلي (`php artisan serve --host=127.0.0.1 --port=8000`):

```text
200 /ar  /ar/destinations  /ar/packages  /ar/flights  /ar/hotels
200 /ar/services  /ar/offers  /ar/blog  /ar/faq  /ar/contact
200 /ar/track  /ar/login  /ar/register  /en  /en/packages
302 /ar/admin  /ar/admin/bookings  /ar/admin/reports  /ar/admin/settings
302 /ar/customer  /ar/customer/bookings  /ar/admin/payments
```

## 7. بوابة الاكتمال Definition of Done (§13.2)

| الشرط | الحالة |
| --- | --- |
| Migration/FK/index + factory/seed | migrations مطبقة على MariaDB؛ seed ناجح؛ اختبارات تستخدم RefreshDatabase. |
| Model relationships/casts/scopes | مغطّاة عبر الاختبارات ذات الصلة. |
| Form Requests + رسائل AR/EN | مفاتيح الترجمة متطابقة (724/724)؛ تحقق المدخلات مغطّى. |
| Policy لكل route | Gate/Policy مغطّاة؛ IDOR عبر URL كامل متبقٍ. |
| Action/Service | الإجراءات الحرجة مغطّاة باختبارات فعلية. |
| واجهات loading/empty/error/success responsive | تم بناء الأصول؛ فحص دخان AR/EN؛ تدقيق بصري/هاتف كامل متبقٍ. |
| Unit/Feature tests ناجحة | **نعم: 61 passed / 2110 assertions.** |
| README وDecision Log محدثان | نعم. |
| مراجعة الاستعلامات والسجلات والهواتف | مراجعة ثابتة فقط؛ قياس أداء/هاتف متبقٍ. |

## 8. ملاحظات واكتشافات أثناء التشغيل

- تم إصلاح خلل حقيقي في `app/Http/Middleware/SetLocale.php`: كان فحص البادئة الاختيارية يستخدم `in_array()` على مفاتيح `getOptionalParameterNames()` بدل `array_key_exists()`، فلا تُحذف `{locale?}` ويصل كمعامل أول للـ controller، ما يسبب `TypeError` في تحديثات الإدارة المترجمة. أُضيف اختبار انحدار `LocalizedAdminRoutingTest` يغطي ثلاث حالات.
- أُصلح كذلك: `User::$fillable` لإضافة `email_verified_at`، التعامل مع `idempotency_key` في `BookingController`، وتمرير معاملات route بالاسم في إشعارات Actions، ودعم الاسترداد الجزئي في `ProcessRefund`.
- أُصلحت طبقة العرض: أقسام `@forelse` بلا `@empty` في `public/home.blade.php`، و`@apply` لأصناف مخصصة غير مدعومة في Tailwind v4 داخل `resources/css/app.css`.
- `trustProxies(at: '*')` يحتاج تضييقاً في الإنتاج (راجع `docs/SECURITY_REVIEW.md`).
- الدفع الزائد (`partially_paid` عند تجاوز المبلغ) يحتاج تأكيد سياسة المالك.

---

## English summary

**Local final validation passed.** Using CLI PHP 8.3.36: 214 PHP files passed `php -l`; `route:list` loaded 198 routes; `migrate --force` and `db:seed --force` succeeded on MariaDB 10.4.32; `route:cache` and `view:cache` succeeded; `npm run build` succeeded; `composer validate` passed. The real suite is **61 tests / 2110 assertions / 11.16s**, all passing on in-memory SQLite. Coverage includes money/FX, auth/2FA, RBAC, localized admin routing regression, booking/idempotency, quotes, payments, refunds, cancellations, seat inventory, manual providers, supplier flows, CSRF/rate limiting and redaction. Public AR/EN smoke checks returned 200; unauthenticated admin/customer routes redirect 302. Open items remain: true multi-process concurrency on MariaDB, full HTTP IDOR/XSS security testing, E2E/mobile/LCP validation, restore drill, scheduler/queue worker, live provider credentials, owner-approved legal policies, and Apache PHP 8.3+ (XAMPP itself was not modified).

## Final validation — exact results

| الحقل | القيمة |
| --- | --- |
| التاريخ / الوقت | 2026-11-19 01:25 +03:00 |
| إصدار PHP المستخدم | CLI PHP 8.3.36 (`C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe`) |
| الأمر المنفَّذ | `php artisan test --no-ansi` (مع أوامر الفحص في القسم 6) |
| عدد الاختبارات / الناجحة / الفاشلة / المتخطاة | 61 / 61 / 0 / 0 |
| عدد التأكيدات | 2110 |
| نتيجة `npm run build` | ناجح — `public/build/manifest.json` + أصول CSS/JS |
| نتيجة `route:list` وعدد المسارات | ناجح — 198 مساراً |
| نتيجة `migrate --force` + `db:seed --force` على MariaDB | ناجح — migrations مطبقة، `CoreSeeder` و`RolePermissionSeeder` ناجحان |
| نتيجة `php -l` | 214 ملفاً، بلا أخطاء |
| نتيجة اختبار التزامن (السيناريو 5) | منطق السعة/القفل مغطّى تسلسلياً؛ تزامن حقيقي متعدد العمليات لم يُنفّذ |
| نتيجة اختبارات الأمان (IDOR/CSRF/XSS/رفع الملفات) | CSRF/rate limits/رفع إثبات/redaction مغطّاة؛ IDOR عبر URL كامل وXSS آلي متبقيان |
| نتيجة اختبار الاستعادة (السيناريو 15) | لم يُنفّذ — إجراء موثّق فقط |
| الملاحظات / المخالفات المتبقية | انظر القسم 8 والوثائق `SECURITY_REVIEW.md` و`BACKUP_RESTORE.md` و`DECISIONS.md` |
| اعتماد QA | QA محلي مكتمل للنطاق المُختبر؛ الاعتماد النهائي للإنتاج ينتظر بنود القسم 5 والقرارات التجارية للمالك |
