# تقرير الاختبارات — MADAR
## Test Report — MADAR

> **المرجع الملزم:** `docs/MADAR_Master_Blueprint_AI.md` (الأقسام 13، 13.1، 13.2، 14.1).
>
> **حالة هذا التقرير: تشغيل نهائي ناجح محلياً (LOCAL FINAL RUN PASSED).**
> التاريخ: 20 نوفمبر 2026. جميع الأرقام أدناه نتائج تشغيل فعلية وليست تقديراً. ما لم يُشغّل يظل موسوماً صراحةً.

---

## 1. ملخص الحالة Status snapshot

| البند | النتيجة الفعلية |
| --- | --- |
| `composer validate --no-check-publish` | **نجح:** `./composer.json is valid` |
| `php -l` على `app,bootstrap,config,database,routes,tests` | **نجح: 239 ملفاً، صفر أخطاء** |
| `php artisan route:list --json` | **نجح: 203 مساراً** |
| `php artisan migrate --force` على `madar_travel` (MariaDB 10.4.32) | **نجح** — شمل `2026_11_20_000001_fix_schema_deviations` و`2026_11_20_000002_drop_global_destination_slug_unique` |
| فحص المخطط الحي | `provider_reference=true`، slug الترجمات معبّأ وفريد لكل locale، ملف `destinations.slug` unique قديم = `false`، FK السياسة موجود، يتامى السياسات = 0 |
| `php artisan db:seed --force` | **نجح** — `CoreSeeder` و`RolePermissionSeeder` |
| `php artisan view:clear` / `view:cache` | **نجح** |
| `npm run build` | **نجح** — `app-BM3xqwGz.css` (132.41 kB) و`app-BcuBykyy.js` (119.80 kB) |
| `php artisan test --no-ansi` | **نجح: 71 اختباراً، 2330 تأكيداً** |
| تماثل الترجمة | **EN=918 AR=918 MISSING_AR=0 MISSING_EN=0** |
| فحص دخان HTTP عام AR/EN | **PUBLIC_SMOKE_TOTAL=30 BAD=0** |
| فحص دخان موثّق/عميل | **AUTH_SMOKE_TOTAL=48 BAD_500=0 STATUS_200=48** |
| فحص متصفح حقيقي ( AR/EN × 4 مقاسات ) | **PUBLIC_CHECK_TOTAL=8 PUBLIC_CHECK_BAD=0** |
| لقطات نهائية | 8 `final-home-*` + 9 `final-*` في `docs/qa-screenshots/` |

> إصدار PHP المستخدم في كل الأوامر: CLI PHP **8.3.36**. **لم يُستخدم PHP 8.2.12 الخاص بـ XAMPP/Apache**؛ تثبيت XAMPP لم يُعدَّل.

## 2. بيئة الاختبار Test environment (`phpunit.xml`)

| الإعداد | القيمة | الأثر |
| --- | --- | --- |
| `APP_ENV` | `testing` | سلوك اختباري معزول. |
| `DB_CONNECTION` / `DB_DATABASE` | `sqlite` / `:memory:` | قاعدة اختبار في الذاكرة، **ليست MariaDB**. |
| `CACHE_STORE` / `SESSION_DRIVER` / `QUEUE_CONNECTION` | `array` / `array` / `sync` | بلا تبعية خدمات خارجية. |
| `MAIL_MAILER` / `BROADCAST_CONNECTION` | `array` / `null` | لا إرسال حقيقي. |
| `BCRYPT_ROUNDS` | `4` | تسريع التجزئة في الاختبار فقط. |
| `PULSE_ENABLED` / `TELESCOPE_ENABLED` / `NIGHTWATCH_ENABLED` | `false` | تعطيل أدوات المراقبة. |

**التركيب (fixtures):** `tests/TestCase.php` يستخدم `RefreshDatabase` ويبذر `CoreSeeder` + أدوار/صلاحيات ثابتة؛ `CreatesMadarFixtures` يوفّر `makeUser/makeCustomer/makeBooking/makeDeparture/evidenceFile`؛ `withoutVite()` لأن الأصول تُختبر عبر `npm run build`؛ لا كلمات مرور حقيقية في المصدر.

> **فجوة معلنة:** SQLite لا يغطي سلوك MariaDB الخاص بـ `DECIMAL(19,4)` وأقفال `lockForUpdate` و`restrictOnDelete`. التزامن متعدد العمليات على MariaDB لم يُنفّذ.

## 3. المجموعة النهائية Final suite — 71 اختباراً / 2330 تأكيداً

| الملف | الحالات | التغطية |
| --- | --- | --- |
| `tests/Unit/MoneyTest.php` | 4 | حساب عشري، منع خلط العملات، لقطة FX، مفاتيح idempotency. |
| `tests/Feature/AuthTest.php` | 9 | تسجيل/تحقق، تحقق المدخلات، تدوير الجلسة، رسائل موحّدة، logout، استعادة لمرة واحدة، `verified`، 2FA، TOTP/رموز الاسترداد. |
| `tests/Feature/BookingRequestTest.php` | 4 | طلب بلا خصم مقاعد، idempotency replay، مفتاح غير صالح، المسار العام. |
| `tests/Feature/CancellationTest.php` | 2 | تحرير المقاعد مع تدقيق بلا استرداد، منع الإلغاء المكرر. |
| `tests/Feature/InventoryTest.php` | 5 | hold/confirm/release/expiry، رفض تجاوز السعة، تكرار المفتاح. |
| `tests/Feature/LocalizationTest.php` | 4 | RTL/LTR، تبديل اللغة، رفض لغة غير مدعومة. |
| `tests/Feature/LocalizedAdminRoutingTest.php` | 3 | بادئة `{locale?}` تمرّر المعاملات الصحيحة (انحدار `SetLocale`). |
| `tests/Feature/PaymentTest.php` | 6 | إثبات خاص لا يحقق الدفع، رفض ملف غير مدعوم، دفع كلي/جزئي، reject/clarify، منع التعديل الصامت. |
| `tests/Feature/ProviderFlowTest.php` | 3 | مزود غير مُهيأ يعود للمسار اليدوي؛ بحث بلا عروض وهمية. |
| `tests/Feature/QuoteTest.php` | 4 | decimal وFX snapshot، إصدار جديد، رفض عرض منتهي، قبول يحجز المقاعد. |
| `tests/Feature/RbacTest.php` | 8 | بوابة `access.admin`، 2FA، المستخدم غير النشط، Policy، فصل الصلاحيات، super admin، السجلات المالية append-only. |
| `tests/Feature/RefundTest.php` | 3 | استرداد محدّد بالمبلغ المتحقق، رفض صفر/سالب/تجاوز، الدفعات المتحقق منها فقط. |
| `tests/Feature/SecurityBasicsTest.php` | 4 | CSRF، rate limiters، تقييد الدخول، غياب كلمات مرور تجريبية في المصدر/السجلات. |
| `tests/Feature/SupplierFlowTest.php` | 2 | طلب مورد بحمولة مُخفاة، ربط طلب الخدمة بحجز/منتج/مورد. |
| `tests/Feature/EngineeringReviewTest.php` | 10 | نطاق الفرع ومنع IDOR، **ترتيب تعيين الفريق قبل قراءة الأدوار**، رفض تبديل فرع غير مخول، تنزيل إثبات خاص، قفل OTP بعد كل محاولة فاشلة، FX من مصدر وتاريخ، تجاهل قيم FX من العميل، **ربط المسترد بالحجز ومنع انتحال `requested_by`**، صدق الإشعارات، منع إرفاق رحلة Demo. |

**الإجمالي: 71 اختباراً — 2330 تأكيداً — كلها ناجحة.**

## 4. سيناريوهات القبول من المخطط §13.1

| # | السيناريو | الحالة |
| --- | --- | --- |
| 1 | تبديل عربي/إنجليزي مع الحفاظ على المحتوى والاتجاه | **مغطّى** (`LocalizationTest`) + فحص متصفح 8/8. |
| 2 | البحث عن برنامج وموعد قبل الطلب | صفحات البحث/التفاصيل 200؛ اختبار feature مخصص للفلاتر لم يُكتب. |
| 3 | الطلب الأولي لا يخصم السعة ولا يؤكد الرحلة | **مغطّى** (`BookingRequestTest`). |
| 4 | إعادة الإرسال لا ينشئ سجلات مكررة | **مغطّى** (`BookingRequestTest` + `InventoryTest`). |
| 5 | عميلان متزامنان لا يتجاوزان السعة | **منطق السعة مغطّى تسلسلياً**؛ تزامن HTTP متعدد العمليات على MariaDB لم يُنفّذ. |
| 6 | تعديل السعر لا يغيّر عروضاً سابقة | **مغطّى** عبر لقطات FX/الشروط في `QuoteTest`/`MoneyTest`. |
| 7 | رفع إثبات لا يجعله `verified` تلقائياً | **مغطّى** (`PaymentTest`). |
| 8 | محرر المحتوى لا يفتح المدفوعات بـ URL مباشر | **مغطّى** (`RbacTest` + `EngineeringReviewTest` نطاق الفرع)؛ مسح IDOR آلي كامل لم يُنفّذ. |
| 9 | عميل لا يقرأ حجز عميل آخر | **مغطّى على مستوى Policy/الملكية**؛ مسح IDOR آلي كامل لم يُنفّذ. |
| 10 | عرض طيران منتهى لا يُؤكَّد قبل إعادة التحقق | **مغطّى بالتصميم** (`ManualProviderAdapter`) + منع إرفاق عروض Demo. |
| 11 | فشل API لا ينتج أسعاراً/تأكيدات وهمية | **مغطّى** (`ProviderFlowTest`، `ReviewPayment`، إشعارات `skipped`). |
| 12 | الاسترداد لا يتجاوز القابل للاسترداد | **مغطّى** (`RefundTest` + `EngineeringReviewTest`). |
| 13 | تقارير العملات منفصلة/محوّلة بمصدر وتاريخ | التقارير جدولية وتصدير؛ FX يُحلّ في الخادم من `exchange_rates` المؤرخة. |
| 14 | الوثيقة الخاصة ليست في public storage | **مغطّى** (`PaymentTest`) + مسار `admin.media.download` المخول؛ مسح آلي كامل لم يُنفّذ. |
| 15 | Backup يُستعاد بعلاقاته وملفاته | **لم يُنفّذ** — الإجراء موثّق في `docs/BACKUP_RESTORE.md`. |

## 5. المستويات المتبقية Levels still open

| المستوى | الحالة |
| --- | --- |
| Unit | **مكتمل**. |
| Feature | **مكتمل للجوهر** + 10 اختبارات انحدار للمراجعة الهندسية. |
| Integration | المسار اليدوي مغطّى؛ مزودون حيون غير متاحين (بلا credentials). |
| Concurrency | منطق القفل مختبر تسلسلياً؛ تزامن MariaDB حقيقي متبقٍ. |
| Security | أساسيات + نطاق فرع + استرداد + FX + OTP مغطّاة؛ مسح IDOR/XSS آلي كامل متبقٍ. |
| Browser / responsive | **8/8** على أربعة مقاسات ولغتين؛ LCP وaxe/E2E لم يُنفّذا. |
| Recovery | Restore drill لم يُنفّذ. |

## 6. الأوامر المنفذة فعلياً Commands executed

```powershell
composer validate --no-check-publish                 # => ./composer.json is valid
$files = Get-ChildItem -Path app,bootstrap,config,database,routes,tests -Recurse -File -Filter *.php
# php -l each                                        # => PHP_LINT_FILES=239 FAILURES=0
php artisan route:list --json                        # => ROUTES=203
php artisan migrate --force                          # => migrations incl. schema-deviation fixes
php artisan view:clear; php artisan view:cache       # => OK
npm run build                                        # => app-BM3xqwGz.css / app-BcuBykyy.js
php artisan test --no-ansi                           # => Tests: 71 passed (2330 assertions)
php madar_lang_check.php                             # => EN=918 AR=918 MISSING_AR=0 MISSING_EN=0
```

فحص دخان HTTP على `php artisan serve --host=127.0.0.1 --port=8000`:

```text
PUBLIC_SMOKE_TOTAL=30 BAD=0
AUTH_SMOKE_TOTAL=48 BAD_500=0 STATUS_200=48
PUBLIC_CHECK_TOTAL=8  PUBLIC_CHECK_BAD=0
```

## 7. بوابة الاكتمال Definition of Done (§13.2)

| الشرط | الحالة |
| --- | --- |
| Migration/FK/index + seed | نعم، مع إصلاح فهرس slug الحي؛ 0 يتامى سياسات. |
| Models/relationships/casts/scopes | مغطّاة بالاختبارات ذات الصلة. |
| Form Requests + رسائل AR/EN | **918/918** مفتاح متماثل. |
| Policy لكل route | Gate/Policy + نطاق فرع؛ مسح IDOR آلي كامل متبقٍ. |
| Action/Service | الإجراءات الحرجة مغطّاة باختبارات فعلية. |
| واجهات loading/empty/error/success responsive | **8/8** فحص متصفح + حفظ لقطات. |
| Unit/Feature tests ناجحة | **نعم: 71 passed / 2330 assertions.** |
| README وDecision Log محدثان | نعم (`docs/DECISIONS.md` مُحدَّث بنسخة 20 نوفمبر). |
| مراجعة الهواتف/الأداء | المقاسات اختُبرت؛ LCP/Axe/E2E لم تُنفّذ. |

## 8. ملاحظات واكتشافات أثناء التشغيل

- أُصلح ترتيب `ScopePermissionsToBranch`: كان `BranchScope::currentId()` يقرأ الأدوار قبل تعيين `team id`، فتُخزَّن علاقة فارغة وتُرفض جميع مسارات الإدارة بـ 403. أُضيف اختبار انحدار.
- أُصلح انتحال `requested_by` في الاسترداد وربط الدفعة بحجز مختلف في `ProcessRefund`/`RefundController`.
- أُصلح فهرس `destinations.slug` العام بترحيل متابعة بعد اكتشاف أن Laravel يعيد مؤشرات MySQL الفريدة بنوع `btree` وعلامة `unique` منفصلة.
- أُصلح تجاوز 768px في قسم العروض وطول كود القسيمة (`sm:grid-cols-2 lg:grid-cols-12` + `min-w-0 truncate`).
- أُصلح مسارات فحص الدخان الخاطئة (`/admin/faq` → `/admin/faqs`) وحذف مسار `/admin/reviews/create` غير الموجود من القائمة.
- أُصلح أداة الفحص المتصفحي: انتظار تمرير الصفحة لتحميل الصور، واستخدام محددات حقيقية (`section[id]`، `link[rel=preload]`).
- أُصلح التقاط الجلسات المصادَقة بقراءة قيم الكوكيز المشفّرة من ملف Netscape بدلاً من معرّف الجلسة الخام.
- `TRUSTED_PROXIES` أصبح قائمة مسموح بها من البيئة بدلاً من `'*'`؛ لا يزال يتطلب ضبط القيم في الإنتاج.

---

## English summary

**Local final validation passed** on 20 Nov 2026 using CLI PHP 8.3.36: `composer.json` valid, 239 PHP files linted with zero failures, 203 routes, migrations (including the two schema-deviation fixes) applied on MariaDB, view cache and Vite build OK, **71 tests / 2330 assertions**, 918/918 AR/EN translation keys, 30/30 public HTTP smoke, 48/48 authenticated smoke and 8/8 real-Chromium locale × viewport checks with zero overflow and zero broken images. Coverage includes money/FX, auth/2FA, RBAC and branch scope, localized admin routing, booking/idempotency, quotes, payments, refunds, cancellation, inventory, manual providers, supplier flows, security basics and ten engineering-review regressions. Open items: true MariaDB multi-process concurrency, full automated IDOR/XSS, LCP/axe/E2E, restore drill, live provider credentials, scheduler/queue worker in production, and owner-approved legal/business policies.

## Final validation — exact results

| الحقل | القيمة |
| --- | --- |
| التاريخ | 2026-11-20 |
| إصدار PHP | CLI PHP 8.3.36 |
| الاختبارات / الناجحة / الفاشلة / المتخطاة | 71 / 71 / 0 / 0 |
| التأكيدات | 2330 |
| `npm run build` | ناجح — `app-BM3xqwGz.css` + `app-BcuBykyy.js` |
| `route:list` | 203 مساراً |
| `php -l` | 239 ملفاً، 0 أخطاء |
| الترجمة | EN=918 AR=918، لا مفاتيح ناقصة |
| HTTP عام / موثّق | 30/30 · 48/48 |
| متصفح | 8/8، بلا تجاوز عرض أو صور مكسورة |
| التزامن الحقيقي / IDOR الآلي / LCP / الاستعادة | لم تُنفّذ — انظر القسم 5 |
| اعتماد QA | محلي للنطاق المُختبر؛ الإنتاج ينتظر بنود القسم 5 وقرارات المالك |
