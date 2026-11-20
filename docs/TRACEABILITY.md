# مصفوفة التتبع — MADAR
## Requirements Traceability Matrix — MADAR

> **المرجع الملزم:** `docs/MADAR_Master_Blueprint_AI.md` (FR-001…FR-022، NFR، الأقسام 5 و6 و9 و13 و16).
>
> **تنويه الحالة:** الربط أدناه ربط **كودي + دليلي**، مُحدَّث بعد التشغيل النهائي المحلي في 20 نوفمبر 2026: **71 اختباراً ناجحاً / 2330 تأكيداً**، **203 مساراً**، **918/918 مفتاح ترجمة**، **30/30** دخان عام، **48/48** دخان موثّق، **8/8** فحص متصفح. «مُغطّى» تعني اختباراً فعلياً ناجحاً أو دليلاً تشغيلاً موثّقاً في `docs/TEST_REPORT.md` و`docs/MADAR_VISUAL_QA_REPORT.md`. ما لم يُنفّذ موسوم صراحةً.

---

## 1. المتطلبات الوظيفية Functional requirements

| المعرف | المتطلب (مختصر) | موضع التنفيذ | الحالة | الدليل |
| --- | --- | --- | --- | --- |
| FR-001 | عربي/إنجليزي مع RTL/LTR | `config/madar.php`، `SetLocale`، `layouts/app.blade.php`، `lang/{ar,en}` | مُغطّى | `LocalizationTest` + 8/8 متصفح + 918/918 تماثل |
| FR-002 | دول/مدن/وجهات/صور/ترجمات/SEO | core/catalog migrations، `Destination*`，`Media`، controllers | مُغطّى | فحص عام 30/30؛ لقطات الوجهات |
| FR-003 | برامج ويوميات ومشمول/غير مشمول | `travel_packages`، `package_translations`، `package_itinerary_days` | مُغطّى | `ProviderFlowTest` + لقطات البرامج |
| FR-004 | مواعيد مستقلة وسعة وأسعار وإغلاق بيع | `departures`، `departure_prices`، `departure_inventory`، `SeatAllocator` | مُغطّى جزئياً | `InventoryTest`؛ تزامن MariaDB متبقٍ |
| FR-005 | بحث وتصفية | `Public/PackageController`، `Public/DestinationController` | مُغطّى | صفحات 200؛ فحص متصفح |
| FR-006 | طلب بمرجع غير قابل للتخمين + منع تكرار | `madar_reference()`، `idempotency_keys`، `CreateBookingRequest` | مُغطّى | `BookingRequestTest` + `MoneyTest` |
| FR-007 | عروض بإصدارات وعملة وصلاحية وشروط | `quotes`، `IssueQuote`، `QuoteController` | مُغطّى | `QuoteTest` (FX يحلّه الخادم) |
| FR-008 | حجوزات ومسافرون ووثائق عند الحاجة | `bookings`، `booking_items`، `booking_travelers`، `CrmController` | مُغطّى | `RbacTest` + `EngineeringReviewTest` نطاق الفرع؛ مسح IDOR آلي متبقٍ |
| FR-009 | طلبات طيران وعروض وشرائح | `flight_search_requests`، `flight_offers`، `TravelDeskController` | مسار يدوي | `ProviderFlowTest`؛ لا مزود حي |
| FR-010 | طلبات فنادق وغرف وتأكيدات | `hotel_search_requests`، `hotel_offers`، `HotelController` | مسار يدوي | `ProviderFlowTest`؛ لا مزود حي |
| FR-011 | خدمات إضافية قابلة للتكوين | `service_types`، `service_products`، `ServiceDeskController` | مُغطّى | لقطات الخدمات + فحص عام |
| FR-012 | دفعات وإثباتات ومراجعات متعددة العملات | `payments`، `payment_evidence`، `SubmitPaymentEvidence`، `ReviewPayment` | مُغطّى | `PaymentTest` + `EngineeringReviewTest` (Demo لا يُرفق) |
| FR-013 | فواتير واستردادات وتسويات | `IssueInvoice`، `ProcessRefund`، `RefundController` | مُغطّى | `RefundTest` + `EngineeringReviewTest` (ربط الدفعة و`requested_by`) |
| FR-014 | منع تجاوز السعة ذرياً | `SeatAllocator`، `inventory_movements`، `madar:expire-holds` | مُغطّى جزئياً | `InventoryTest` + مجدول مسجّل؛ تزامن حقيقي متبقٍ |
| FR-015 | الموردون وعقود وطلبات | `suppliers`، `SupplierAdminController` | مُغطّى | `SupplierFlowTest` |
| FR-016 | إشعارات داخلية ومحولات | `NotificationService`، `app/Integrations/Notifications/`، `notification_deliveries` | مُغطّى صادقاً | `EngineeringReviewTest` (التسليم يُوسم `skipped`) |
| FR-017 | CMS صفحات/مدونة/FAQ/عروض | `000006_create_cms_tables.php`، `Public/LegalController` | مُغطّى | صفحات قانونية تعرض نص المالك فقط؛ فحص عام |
| FR-018 | مستخدمون/فروع/أدوار/صلاحيات | Spatie `branch_id`، `ScopePermissionsToBranch`، `BranchScope` | مُغطّى | `RbacTest` + `EngineeringReviewTest` (team-before-roles، رفض تبديل الفرع) |
| FR-019 | تقارير حجوزات/إيرادات/مدفوعات | `Admin/ReportController`، `admin.reports.export` | مُغطّى جدولياً | فحص موثّق 48/48؛ مكتبة رسوم متبقية |
| FR-020 | سجل تدقيق للعمليات الحساسة | `madar_audit()`، `activity_logs`، `LogController` | مُغطّى | `SecurityBasicsTest` + `CancellationTest` |
| FR-021 | إعدادات العملة/FX/الرسوم/السياسات | `exchange_rates`، `App\Support\Fx`، `SettingController` | مُغطّى | `EngineeringReviewTest` (FX من المصدر/التاريخ، تجاهل مدخلات العميل) |
| FR-022 | تصدير ونسخ احتياطي واستعادة | `admin.reports.export`، `docs/BACKUP_RESTORE.md` | إجراء موثّق | **Restore drill لم يُنفّذ** |

## 2. المتطلبات غير الوظيفية Non-functional requirements

| المجال | المعيار | التنفيذ | الحالة / الفجوة |
| --- | --- | --- | --- |
| الأداء | WebP/AVIF، صور محلية، build | `config/madar_images.php`، `npm run build`، preload hero | صور 80 مفتاح/280 متغير، 80/80 مُتحقّق حياً؛ **LCP لم يُقَس** |
| الاعتمادية | Transactions، FK، unique، idempotency | `DB::transaction`، `Idempotency::run`، FK | مُغطّى؛ تزامن MariaDB متعدد العمليات متبقٍ |
| الأمان | CSRF، XSS، rate limits، branch scope | Policies، `madar_sanitize_html`، OTP مقفل، تنزيل خاص مخول | `SecurityBasicsTest` + `EngineeringReviewTest`؛ **مسح IDOR/XSS آلي كامل متبقٍ** |
| الإتاحة | WCAG 2.2 AA، reduced-motion | مكوّنات field/alert/empty-state، `prefers-reduced-motion` | تحقق بصري/مصدر؛ **axe/keyboard audit لم يُنفّذ** |
| الترجمة | بلا نصوص UI صلبة | `lang/{ar,en}`، جداول `*_translations` | **918/918**، صفر مفقود |
| التوسع | Actions/adapters/queues | `app/Actions`، `ProviderAdapter`، `app/Jobs`، قرص private | منفذ؛ **عامل طابور إنتاجي متبقٍ** |
| النسخ | نسخة + restore drill | `docs/BACKUP_RESTORE.md`، `madar:expire-holds` مجدول | **restore drill متبقٍ** |
| الصيانة | naming، README، decisions | `docs/DECISIONS.md`، README خاص بـ MADAR | محدّث 20 نوفمبر 2026 |

## 3. متطلبات إعادة التصميم (قسم 16 من المخطط) — Redesign requirements

| المتطلب | موضع التنفيذ | الحالة / الدليل |
| --- | --- | --- |
| باليتة Obsidian/Ivory/Clay/Forest/Sand/Brass/White فقط | `docs/MADAR_DESIGN_BIBLE.md` §3، `resources/css/app.css` | مُغطّى — مسح عالمي + لقطات نهائية |
| منع تدرجات أزرق/أخضر ساطع ومنع شبكة 3-بطاقات متكررة | home.blade.php، offer-card.blade.php | مُغطّى — إصلاح 768px موثّق |
| خطوط Alexandria / IBM Plex Sans Arabic / DM Serif Display / Manrope | `public/fonts/fonts.css`، Design Bible §4 | مُغطّى — ملفات محلية + fallbacks |
| شعار «العالم، على إيقاعك.» / "See the world differently." | Design Bible §1، header/footer، lang files | مُغطّى — نص مطابق |
| بطل «هناك أماكن لا تُنسى... ورحلات تبدأ بقصة.» / EN | `public/home.blade.php`، lang files | مُغطّى — نص مطابق |
| ترتيب الصفحة 01–15 | `public/home.blade.php` (14 `<section id>`) + `site-footer` | مُغطّى — سجل في التقرير البصري §2 |
| Transform path Attention→Interest→Desire→Trust→Action | ترتيب الأقسام + `final-conversion` | مُغطّى بنيوياً |
| ثقة صادقة بلا آراء/أرقام/شهادات مختلقة | Legal pages، Demo labels، seeder منفصل | مُغطّى للمنشور؛ لم يُراجع آلياً |
| Discover by Mood → باقات مرتبطة بـ `package_translations.title` | `public/home.blade.php` + HomeController | مُغطّى |
| صور hero ≥2400، featured ≥1800، cards ≥1200، WebP/AVIF | `docs/IMAGE_SOURCES.md`، manifest | مُغطّى — 80/80 حي، 4 مستبعدات أُعيد فحصها 404 |
| حركات micro/UI/panel/hero + reduced-motion | `docs/MADAR_MOTION_SYSTEM.md`، app.css/app.js | مُغطّى للتنفيذ؛ قياس LCP متبقٍ |
| كل نصوص الواجهة في ملفات ترجمة | `lang/{ar,en}` | مُغطّى — 918/918 |
| تطبيق النظام على التفاصيل/العميل/البحث/النماذج/الدخول/الإدارة/الحالات | views + smoke | مُغطّى — 30/30 عام + 48/48 موثّق |
| بيانات Demo محلية موسومة/idempotent/لا تشغيل تلقائي في production | `DemoSeeder`، `DemoContentSeeder`، labels | مُغطّى |

## 4. صفحات الموقع العام Public pages — القسم 5

| الصفحة | المسار | التحكم/العرض | الحالة |
| --- | --- | --- | --- |
| 5.1 الرئيسية | `/{locale?}` | `Public/HomeController` → `public.home` | 15 قسماً، فحص متصفح 8/8 |
| 5.2/5.3 الوجهات | `/destinations`, `/destinations/{slug}` | `Public/DestinationController` | مُغطّى |
| 5.4/5.5 البرامج | `/packages`, `/packages/{slug}` | `Public/PackageController` | مُغطّى |
| 5.6–5.8 الطيران | `/flights`, `/flights/offers/{offer}` | `Public/FlightController` | مسار يدوي، عروض Demo غير قابلة للحجز |
| 5.9/5.10 الفنادق | `/hotels`, `/hotels/offers/{offer}` | `Public/HotelController` | مسار يدوي |
| 5.11 الخدمات | `/services`, `/services/{service}` | `Public/ServiceController` | بلا ضمان تأشيرة/تأمين |
| 5.12/5.13 الحجز والاستلام | `/booking`, `/booking/confirmation/{reference}` | `Public/BookingController` | idempotency جلسة |
| 5.14 المصادقة | `/login`, `/register`, `/2fa/*` | `Auth/*` | 2FA للأدوار الامتيازية |
| 5.15/5.16 منطقة العميل | `/customer`, `/customer/bookings/*` | `Customer/*` | `auth` + `verified` + ملكية |
| 5.17 التتبع | `/track`, `/track/send`, `/track/verify`, `/track/{reference}` | `Public/TrackController` | OTP مشفّر، قفل بعد كل فشل |
| 5.18 الدفع | `/customer/bookings/{booking}/payment` | `Customer/PaymentController` | الإثبات ≠ تحقق |
| 5.19–5.25 المحتوى/الأخطاء | `/pages/{slug}`, `/offers`, `/blog*`, `/faq`, `/contact`, `errors/*` | `Public/ContentController`, `LegalController` | نصوص قانونية منشورة فقط |

## 5. شاشات لوحة الإدارة Admin screens — القسم 6

| الشاشة | المسار | التحكم | الحالة |
| --- | --- | --- | --- |
| Dashboard | `admin.dashboard` | `DashboardController` | KPI بلا خلط عملات |
| Requests & Bookings | `admin.requests.*`, `admin.bookings.*` | `RequestController`, `BookingController` | سجل تغيير + نطاق فرع |
| Quotes/Payments/Invoices/Refunds | `admin.quotes.*`, `admin.payments.*`, `admin.invoices.*`, `admin.refunds.*` | respective controllers | صلاحيات منفصلة، استرداد محصّن |
| CRM والمسافرون | `admin.customers.*`, `admin.travelers.*` | `CrmController` | وثائق خاصة |
| الكتالوج | `admin.destinations.*`, `admin.packages.*`, `admin.departures.*` | `*AdminController` | slug لكل locale، بلا فهرس عام قديم |
| المكاتب | `admin.flight-desk.*`, `admin.hotel-desk.*`, `admin.services.*` | `TravelDeskController`, `ServiceDeskController` | لا تأكيدات وهمية |
| الموردون/الوسائط/CMS | `admin.suppliers.*`, `admin.media.*`, `admin.pages.*` | respective controllers | تنزيل خاص مخول |
| العملة/العروض/الإشعارات | `admin.currencies.*`, `admin.promotions.*`, `admin.notifications.*` | respective controllers | FX من `exchange_rates` |
| التقارير/السجلات/الإعدادات/المستخدمون | `admin.reports.*`, `admin.logs.*`, `admin.settings.*`, `admin.users.*` | respective controllers | فحص موثّق 48/48 |

## 6. جداول قاعدة البيانات Database tables

الجداول في `database/migrations/2026_01_01_000001…000007`، `2026_11_18_212104_create_permission_tables.php`، `2026_11_19_000001_create_demo_content_tables.php`، `2026_11_20_000001_fix_schema_deviations.php`، `2026_11_20_000002_drop_global_destination_slug_unique.php`. التفاصيل في `docs/DATABASE.md`.

| المجموعة | الجداول |
| --- | --- |
| الأساس | `currencies`, `exchange_rates`, `branches`, `company_settings`, `countries`, `cities`, `cancellation_policies`, `media`, `idempotency_keys`, `otp_codes` |
| الكتالوج/المخزون | `destinations`, `destination_translations` (slug لكل locale), `travel_packages`, `package_translations`, `departures`, `departure_inventory`, `inventory_movements` |
| الحجوزات | `customers`, `travelers`, `booking_requests`, `bookings`, `booking_items`, `quotes`, `booking_policy_acceptances` (FK سياسة) |
| المالية | `payments`, `payment_evidence`, `invoices`, `refunds`, `financial_adjustments` |
| الموردون/الخدمات | `suppliers`, `flight_offers`, `flight_tickets`, `hotel_offers`, `service_orders` |
| المحتوى/التشغيل | `pages`, `blog_posts`, `faqs`, `reviews`, `coupons`, `notifications`, `notification_deliveries` (provider_reference), `activity_logs` |
| Demo محلي | `testimonials`, `hotel_profiles`, `flight_routes` — جداول إضافة فقط |
| RBAC | `roles`, `permissions`, `model_has_roles` بعمود `branch_id` |

## 7. سيناريوهات القبول Acceptance scenarios — القسم 13.1

| # | السيناريو | الحالة النهائية |
| --- | --- | --- |
| 1 | تبديل اللغة يحافظ على المحتوى والاتجاه | مُغطّى + متصفح 8/8 |
| 2 | البحث عن برنامج وموعد قبل الطلب | صفحات 200؛ اختبار فلاتر مخصص متبقٍ |
| 3 | الطلب لا يخصم المقاعد | مُغطّى |
| 4 | إعادة الإرسال بلا تكرار | مُغطّى |
| 5 | عميلان لا يتجاوزان السعة | منطق مغطّى؛ تزامن MariaDB متبقٍ |
| 6 | تعديل السعر لا يغيّر الماضي | مُغطّى بلقطات FX/شروط |
| 7 | الإثبات لا يحقق الدفع | مُغطّى |
| 8/9 | محرر المحتوى/عميل لا يتجاوزان الصلاحية بـ URL | Gate/Policy + نطاق فرع؛ مسح IDOR آلي متبقٍ |
| 10/11 | عرض منتهي/API فاشل بلا تأكيد وهمي | مُغطّى بالتصميم + اختبارات |
| 12 | الاسترداد المحدود | مُغطّى + منع انتحال `requested_by` |
| 13 | تقارير العملات بمصدر | FX خادمي؛ تقارير جدولية |
| 14 | وثيقة خاصة ليست في public | مُغطّى + مسار تنزيل مخول |
| 15 | استعادة النسخة | **لم يُنفّذ** |

---

## English summary

This matrix binds every blueprint FR (001–022), NFR area, public page (§5), admin screen (§6), database group (§9), acceptance scenario (§13.1) and the owner's redesign requirements (§16) to actual routes, controllers, actions, models and migrations, with final local evidence: 71 passing tests / 2330 assertions, 203 routes, 918/918 translation keys, 30/30 public and 48/48 authenticated HTTP smoke checks, and 8/8 Chromium locale × viewport checks. Explicitly open: true MariaDB multi-process concurrency, full automated IDOR/XSS, LCP/axe/E2E, restore drill, live providers, production queue worker, and owner decisions on legal/business policies.

> **ملاحظة لغوية:** تم توحيد المصطلحات في هذا الملف؛ أي نص إنجليزي داخل جداول عربية هو اسم معرّف تقني فقط.
