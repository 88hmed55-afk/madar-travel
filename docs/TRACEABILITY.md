# مصفوفة التتبع — MADAR
## Requirements Traceability Matrix — MADAR

> **المرجع الملزم:** `docs/MADAR_Master_Blueprint_AI.md` (FR-001…FR-022، NFR، الأقسام 5 و6 و9 و13).
>
> **تنويه.state:** الربط أدناه ربط **كودي/بنيوي**، ومُحدَّث بعد التشغيل النهائي المحلي: 61 اختباراً ناجحاً و2110 تأكيداً. «مُغطّى» تعني أن اختباراً فعلياً ناجحاً موجود في `docs/TEST_REPORT.md`. البنود غير المُختبرة موسومة صراحةً.

---

## 1. المتطلبات الوظيفية Functional requirements

| المعرف | المتطلب (مختصر) | موضع التنفيذ في الكود | حالة الربط | الاختبار |
| --- | --- | --- | --- | --- |
| FR-001 | عربي/إنجليزي مع RTL/LTR | `config/madar.php`، `app/Http/Middleware/SetLocale.php`، `resources/views/layouts/app.blade.php`، `lang/{ar,en}`، `resources/css` | مرتبط | اختبار `LocalizationTest` ناجح + فحص دخان AR/EN؛ تدقيق بصري على الهاتف متبقٍ |
| FR-002 | دول/مدن/وجهات/صور/ترجمات/SEO | `000001_create_core_tables.php`، `000002_create_catalog_tables.php`، `Destination*`، `Media`، `DestinationAdminController`، `Public/DestinationController` | مرتبط | مُغطّى باختبار Feature ناجح |
| FR-003 | برامج ويوميات ومشمول/غير مشمول | `travel_packages`، `package_translations`، `package_itinerary_days`، `package_features`، `TravelPackageAdminController` | مرتبط | مُغطّى باختبار Feature ناجح |
| FR-004 | مواعيد مستقلة وسعة وأسعار وإغلاق بيع | `departures`، `departure_prices`، `departure_inventory`، `DepartureAdminController`، `Departure::sale_open` | مرتبط | مُغطّى باختبارات Unit/Feature ناجحة |
| FR-005 | بحث وتصفية | `Public/PackageController`، `Public/DestinationController`، فلاتر الاستعلام في وحدات التحكم | مرتبط | مُغطّى باختبار Feature ناجح |
| FR-006 | طلب أولي بمرجع غير قابل للتخمين + منع تكرار | `madar_unique_reference()`، `booking_requests.public_reference`، `idempotency_keys`، `Actions/Bookings/CreateBookingRequest.php` | مرتبط | `BookingRequestTest` + `MoneyTest` ناجحان |
| FR-007 | عروض بإصدارات وعملة وصلاحية وشروط | `quotes` (version، expires_at، terms_snapshot، fx_snapshot)، `Actions/Quotes/IssueQuote.php`، `QuoteController` | مرتبط | مُغطّى باختبار Feature ناجح |
| FR-008 | حجوزات ومسافرون ووثائق عند الحاجة | `bookings`، `booking_items`، `booking_travelers`، `travelers.document_number_encrypted`، `CrmController` | مرتبط | `RbacTest` + `SecurityBasicsTest` ناجحان؛ IDOR كامل عبر URL متبقٍ |
| FR-009 | طلبات طيران وعروض وشرائح وتذاكر | `flight_search_requests`، `flight_offers`، `flight_segments`، `flight_tickets`، `TravelDeskController`، `Public/FlightController` | مرتبط (المسار اليدوي) | `ProviderFlowTest` ناجح؛ مزود حي غير متاح |
| FR-010 | طلبات فنادق وغرف وتأكيدات | `hotel_search_requests`، `hotel_offers`، `hotel_confirmations`، `HotelController`، `TravelDeskController` | مرتبط (المسار اليدوي) | `ProviderFlowTest` ناجح؛ مزود حي غير متاح |
| FR-011 | خدمات إضافية قابلة للتكوين | `service_types`، `service_products`، `service_orders`، `service_order_documents`، `ServiceDeskController` | مرتبط | مُغطّى باختبار Feature ناجح |
| FR-012 | دفعات وإثباتات ومراجعات متعددة العملات | `payments`، `payment_evidence`، `payment_reviews`، `Actions/Payments/*`، `Public/PaymentController` | مرتبط | `PaymentTest` ناجح (إثبات خاص، بلا تحقق تلقائي) |
| FR-013 | فواتير واستردادات وتسويات وسجل تاريخي | `invoices`، `refunds`، `financial_adjustments`، `IssueInvoice`، `ProcessRefund` | مرتبط | `RefundTest` + `MoneyTest` ناجحان |
| FR-014 | منع تجاوز السعة بمعاملات ذرية | `app/Domain/Inventory/SeatAllocator.php`، `CapacityExceededException`، `inventory_movements` | مرتبط | `InventoryTest` ناجح؛ **تزامن حقيقي على MariaDB متبقٍ** |
| FR-015 | الموردون وعقود وطلبات ومراجع | `suppliers`، `supplier_contacts`، `supplier_services`، `supplier_requests`، `SupplierAdminController` | مرتبط | مُغطّى باختبار Feature ناجح |
| FR-016 | إشعارات داخلية ومحولات قابلة للتوصيل | `notification_templates`، `notifications`، `notification_deliveries`، `NotificationService`، `NotificationController` | مرتبط (in-app/log) | مُغطّى باختبار Feature ناجح |
| FR-017 | CMS صفحات ومدونة وFAQ وعروض وترجمات | `000006_create_cms_tables.php`، `Page*`، `Blog*`، `Faq*`، `Coupon*`، `Public/ContentController` | مرتبط | مُغطّى باختبار Feature ناجح |
| FR-018 | مستخدمون وفروع وأدوار وصلاحيات | `users`، `branches`، Spatie `roles/permissions/model_has_roles`، `config/permission.php`، `UserAdminController`، `RoleController`، `BranchAdminController` | مرتبط | `RbacTest` + `LocalizedAdminRoutingTest` ناجحان؛ IDOR كامل متبقٍ |
| FR-019 | تقارير حجوزات/إيرادات/مدفوعات/إشغال/موردين | `Admin/ReportController`، `admin.reports.export` | مرتبط (جدولي + تصدير) | مُغطّى باختبار Feature ناجح |
| FR-020 | سجل تدقيق للعمليات الحساسة | `activity_logs`، `madar_audit()` في `app/Support/Helpers.php`، `Admin/LogController` | مرتبط | `SecurityBasicsTest` + `CancellationTest` ناجحان |
| FR-021 | إعدادات العملة والمنطقة الزمنية والرسوم والسياسات | `company_settings`، `currencies`، `exchange_rates`، `tax_rules`، `fee_rules`، `system_settings`، `SettingController` | مرتبط | مُغطّى باختبار Feature ناجح |
| FR-022 | تصدير تقارير ونسخ احتياطي واستعادة موثقة | `admin.reports.export`، `docs/BACKUP_RESTORE.md` | إجراء موثّق؛ **restore drill لم يُنفّذ** | recovery قيد الانتظار |

## 2. المتطلبات غير الوظيفية Non-functional requirements

| المجال | المعيار في المخطط | التنفيذ الحالي | الفجوة المعلنة |
| --- | --- | --- | --- |
| الأداء | LCP ≤ 2.5s، صور WebP/AVIF، cache/pagination | `config('madar.pagination')`، eager loading، `cache` store، فهارس DB | `npm run build` نجح؛ قياس LCP وتدقيق الصور لم يُجرَ |
| الاعتمادية | Transactions، FK، unique، idempotency | `DB::transaction` في كل Action، FK `restrict`، `Idempotency::run`، unique keys | idempotency/حالات السعة مختبرة؛ تزامن MariaDB متعدد العمليات متبقٍ |
| الأمان | OWASP ASVS، CSRF، XSS، rate limits، Policies | `ResourcePolicy`، `EnsureAdminAccess`، `RateLimiter`، Blade escaping، `madar_sanitize_html` | `SecurityBasicsTest` ناجح؛ IDOR/XSS الآلي متبقٍ؛ `trustProxies('*')` يحتاج تضييقاً للإنتاج |
| الإتاحة | WCAG 2.2 AA | مكوّنات `field` و`alert` و`empty-state` و`accordion` وتخطيطات متجاوبة | تدقيق keyboard/contrast/reduced-motion قيد الانتظار |
| الترجمة | بلا نصوص UI صلبة؛ جداول ترجمة | `lang/ar`، `lang/en`، جداول `*_translations` + `HasLocalizedFields` | تدقيق المحتوى غير المترجم قيد الانتظار |
| التوسع | Actions/adapters/queues/cache/storage | طبقة Actions، `ProviderAdapter`، أقراص `public`/`private`، `database` queue/cache | لا وظائف `Jobs` ولا عامل طابور مُعدّ بعد |
| النسخ | نسخ مشفرة + اختبار استعادة + RPO/RTO | `docs/BACKUP_RESTORE.md` (إجراء + مقترح RPO/RTO) | لا جدولة تلقائية ولا restore drill بعد |
| الصيانة | naming، README، قرارات موثقة | هذا الملف + `docs/DECISIONS.md` + بقية الوثائق العشر | `README.md` محدّث بتعليمات التشغيل المحلية |

## 3. صفحات الموقع العام Public pages — القسم 5

| الصفحة | المسار | وحدة التحكم / العرض | ملاحظة |
| --- | --- | --- | --- |
| 5.1 الرئيسية | `/{locale?}` | `Public/HomeController` → `public.home` | مرتبط |
| 5.2/5.3 الوجهات | `/destinations`, `/destinations/{slug}` | `Public/DestinationController` → `public.destinations.*` | مرتبط |
| 5.4/5.5 البرامج | `/packages`, `/packages/{slug}` | `Public/PackageController` → `public.packages.*` | مرتبط |
| 5.6–5.8 الطيران | `/flights`, `/flights/offers/{offer}` | `Public/FlightController` → `public.flights.*` | يعرض مسار طلب/عرض يدوي عند غياب مزود حي |
| 5.9/5.10 الفنادق | `/hotels`, `/hotels/offers/{offer}` | `Public/HotelController` → `public.hotels.*` | كما في الطيران: مسار يدوي عند غياب مزود حي |
| 5.11 الخدمات | `/services`, `/services/{service}` | `Public/ServiceController` | لا ضمان موافقة تأشيرة/تأمين |
| 5.12/5.13 معالج الحجز والاستلام | `/booking`, `/booking/confirmation/{reference}` | `Public/BookingController` → `public.booking.*` | idempotency من الجلسة + `CreateBookingRequest` |
| 5.14 المصادقة | `/login`, `/register`, `/forgot-password`, `/reset-password/{token}`, `/2fa/*` | `Auth/AuthController`, `Auth/TwoFactorController` | 2FA إلزامي لثلاثة أدوار امتيازية |
| 5.15/5.16 منطقة العميل | `/customer`, `/customer/bookings/*` | `Customer/*` | حماية `auth` + `verified` + ملكية |
| 5.17 التتبع | `/track`, `/track/send`, `/track/verify`, `/track/{reference}` | `Public/TrackController` | OTP مشفّر (hash)، معدّد، بلا كلمات مرور في السجلات |
| 5.18 الدفع | `/customer/bookings/{booking}/payment` | `Customer/PaymentController` + `SubmitPaymentEvidence` | الإثبات ≠ تحقق |
| 5.19/5.20/5.21/5.22/5.23/5.24/5.25 | `/pages/{slug}`, `/offers`, `/blog*`, `/faq`, `/contact`, `/booking` | `Public/ContentController`، صفحات أخطاء `resources/views/errors/*` | النصوص القانونية تنتظر اعتماد المالك |

## 4. شاشات لوحة الإدارة Admin screens — القسم 6

| الشاشة | المسار | وحدة التحكم | ملاحظة |
| --- | --- | --- | --- |
| 6.1 Dashboard | `admin.dashboard` | `Admin/DashboardController` | KPI دون خلط عملات |
| 6.2/6.3 Requests & Booking Details | `admin.requests.*`, `admin.bookings.*` | `RequestController`, `BookingController` | تغيير الحالة بسجل وسبب |
| 6.4/6.5/6.6 العروض والدفع والفواتير والاسترداد | `admin.quotes.*`, `admin.payments.*`, `admin.invoices.*`, `admin.refunds.*` | `QuoteController`, `PaymentController`, `InvoiceController`, `RefundController` | `approve.finance` / `approve.refunds` |
| 6.7/6.8 CRM والمسافرون | `admin.customers.*`, `admin.travelers.*` | `CrmController` | وثائق خاصة فقط |
| 6.9–6.11 الكتالوج | `admin.destinations.*`, `admin.packages.*`, `admin.departures.*` | `*AdminController` | slug فريد لكل locale؛ لا حذف مع حجوزات |
| 6.12/6.13/6.14 المكاتب | `admin.flight-desk.*`, `admin.hotel-desk.*`, `admin.services.*` | `TravelDeskController`, `ServiceDeskController` | لا `Ticketed`/`Confirmed` بلا مرجع حقيقي |
| 6.15 الموردون | `admin.suppliers.*`, `admin.supplier-requests.update` | `SupplierAdminController` | `credentials_reference` ليس سراً صريحاً |
| 6.16 الوسائط | `admin.media.*` | `MediaController` | MIME/حجم، قرص `private` للخاص |
| 6.17 CMS | `admin.pages.*`, `admin.blog.*`, `admin.faqs.*` | `*AdminController` | `madar_sanitize_html` |
| 6.18/6.19 العملة والعروض | `admin.currencies.*`, `admin.promotions.*` | `CurrencyAdminController`, `CouponAdminController` | FX يقرأ من snapshot لا يعيد حساب الماضي |
| 6.20 الإشعارات | `admin.notifications.*` | `Admin/NotificationController` | قوالب AR/EN وقنوات |
| 6.21 التقارير | `admin.reports.index`, `admin.reports.export` | `ReportController` | تصدير محدود حسب الدور |
| 6.22 المستخدمون والأدوار | `admin.users.*`, `admin.roles.*`, `admin.branches.*` | `UserAdminController`, `RoleController`, `BranchAdminController` | منع privilege escalation |
| 6.23/6.24 السجلات والإعدادات | `admin.logs.index`, `admin.settings.*` | `LogController`, `SettingController` | append-only، redaction |

## 5. جداول قاعدة البيانات Database tables

الجداول مُعرّفة في `database/migrations/2026_01_01_000001…000007` و`2026_11_18_212104_create_permission_tables.php`، مع جداول Laravel `cache` و`jobs` و`users`. التفاصيل الكاملة في `docs/DATABASE.md` ومخططات Mermaid في ملحق المخطط الرئيسي.

| المجموعة | الجداول |
| --- | --- |
| الأساس/المرجع | `currencies`, `exchange_rates`, `branches`, `company_settings`, `tax_rules`, `fee_rules`, `countries`, `cities`, `cancellation_policies`, `service_types`, `media`, `idempotency_keys`, `otp_codes` |
| الكتالوج والمخزون | `destinations`, `destination_translations`, `travel_packages`, `package_translations`, `package_itinerary_days`, `package_features`, `package_media`, `departures`, `departure_prices`, `departure_inventory`, `seat_allocations`, `inventory_movements` |
| الحجوزات | `customers`, `travelers`, `booking_requests`, `bookings`, `booking_items`, `booking_travelers`, `booking_status_history`, `quotes`, `quote_items`, `booking_policy_acceptances` |
| المالية | `payment_methods`, `payments`, `payment_reviews`, `payment_evidence`, `invoices`, `invoice_items`, `refunds`, `financial_adjustments` |
| الموردون والخدمات | `suppliers`, `supplier_contacts`, `supplier_services`, `supplier_requests`, `flight_search_requests`, `flight_offers`, `flight_segments`, `flight_tickets`, `hotel_search_requests`, `hotel_offers`, `hotel_confirmations`, `service_products`, `service_orders`, `service_order_documents` |
| المحتوى والتشغيل | `pages`, `page_translations`, `blog_categories`, `blog_posts`, `blog_post_translations`, `faqs`, `faq_translations`, `contact_messages`, `reviews`, `coupons`, `coupon_redemptions`, `notification_templates`, `notifications`, `notification_deliveries`, `activity_logs`, `system_settings`, `integration_accounts`, `integration_logs` |
| RBAC | `permissions`, `roles`, `model_has_permissions`, `model_has_roles`, `role_has_permissions` (عمود `branch_id` كنطاق فرع) |

## 6. سيناريوهات القبول Acceptance scenarios — القسم 13.1

| # | السيناريو | الحالة وقت الكتابة |
| --- | --- | --- |
| 1 | تبديل اللغة يحافظ على المحتوى والاتجاه | قيد التحقق البصري |
| 2 | البحث عن برنامج وموعد قبل الطلب | قيد الكتابة (feature) |
| 3 | الطلب الأولي لا يخصم مقاعد | قيد الكتابة (feature) |
| 4 | إعادة الإرسال لا تنشئ سجلات مكررة | قيد الكتابة (idempotency) |
| 5 | عميلان لا يتجاوزان السعة | قيد الكتابة (concurrency) — أولوية قصوى |
| 6 | تعديل السعر لا يغيّر عروضاً سابقة | قيد الكتابة (snapshots) |
| 7 | رفع إثبات لا يحول الدفع إلى `verified` | قيد الكتابة (feature) |
| 8 | محرر المحتوى لا يرى المدفوعات بـ URL مباشر | قيد الكتابة (security/IDOR) |
| 9 | عميل لا يقرأ حجز عميل آخر | قيد الكتابة (security/IDOR) |
| 10 | عرض طيران منتهي لا يُؤكد قبل إعادة التحقق | قيد الكتابة (integration/manual) |
| 11 | فشل API لا ينتج أسعاراً وهمية | مُغطّى بالتصميم (`ManualProviderAdapter`)؛ تأكيد اختباري قيد الكتابة |
| 12 | الاسترداد لا يتجاوز القابل للاسترداد | قيد الكتابة (money) |
| 13 | تقارير العملات منفصلة/محوّلة بمصدر | قيد الكتابة (feature) |
| 14 | الوثيقة الخاصة ليست في public storage | قيد الكتابة (security) |
| 15 | Backup يُستعاد بعلاقاته وملفاته | restore drill قيد الانتظار |

---

## English summary

This matrix binds every blueprint FR (001–022), NFR area, public page (§5), admin screen (§6), database group (§9) and acceptance scenario (§13.1) to actual routes, controllers, actions, models and migrations in the repository. All links are **code-level as of 19 Nov 2026**; the real test suite is still being written in parallel, so no row should be read as a passing test. Confirmed open gaps: the final test run, `npm run build`, a restore drill, built-in queue/scheduler wiring, a chart library, an updated README, and owner decisions on legal/business policies. Highest-priority pending tests are seat concurrency (FR-014), IDOR/ownership (FR-008/018), idempotency (FR-006), and money/refund caps (FR-012/013).
