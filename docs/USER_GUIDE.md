# دليل المستخدم — MADAR
## User Guide — MADAR

> **المرجع الملزم:** `docs/MADAR_Master_Blueprint_AI.md` (الأقسام 5، 6، 9). تاريخ التوثيق: 19 نوفمبر 2026.
>
> يشرح هذا الدليل ما يمكن للمستخدم فعله **في النظام المبني فعلاً**. البيانات التجريبية محلية فقط ولا تمثل توفراً أو أسعاراً أو تأكيدات حقيقية، والمزودون الخارجيون معطّلون/يدويون حالياً.

---

## 1. البداية Getting started

| الموقع | العنوان المحلي |
| --- | --- |
| الواجهة العامة | `http://127.0.0.1:8000` (عبر `php artisan serve` بـ PHP 8.3.36) |
| النسخة العربية | `/ar` — الاتجاه RTL، اللغة الافتراضية |
| النسخة الإنجليزية | `/en` — الاتجاه LTR |
| تبديل اللغة | زر اللغة في الترويسة (POST إلى `language.switch`)؛ يُحفظ الاختيار في الجلسة |
| منطقة العميل | `/customer` (تتطلب تسجيل دخول) |
| لوحة الإدارة | `/admin` (تتطلب صلاحية موظف + 2FA للأدوار الامتيازية) |

> تشغيل Apache/XAMPP غير كافٍ حالياً لأن PHP الخاص به 8.2.12؛ راجع `docs/DEPLOYMENT.md`.

## 2. للزائر For visitors

### 2.1 التصفح والاكتشاف
- **الرئيسية `/`:** تعريف بالشركة، وجهات وبرامج مميزة، روابط الخدمات والمقالات والأسئلة الشائعة.
- **الوجهات `/destinations` ثم `/destinations/{slug}`:** صفحات وجهات مترجمة مع صور وأفضل وقت للزيارة ومحتوى SEO.
- **البرامج `/packages` ثم `/packages/{slug}`:** تفاصيل البرنامج، اليوميات، المشمولات، الصور، وسياسة الإلغاء المرتبطة. **المواعيد والأسعار تظهر من مواعيد فعلية (`departures` + `departure_prices`) قبل إنشاء أي طلب.**
- **العروض `/offers`، المدونة `/blog`، الأسئلة الشائعة `/faq`، الصفحات `/pages/{slug}`** — محتوى مُعتدل، لا تظهر المسودات للعامة.
- **اتصل بنا `/contact`:** نموذج منفصل يُحفظ في `contact_messages`؛ **لا ينشئ حجزاً**. معدّل الإرسال محدود.
- **المحتوى القانوني:** الشروط/الخصوصية/الإلغاء تُنشأ كصفحات، لكن **النصوص النهائية تنتظر اعتماد المالك**؛ النظام لا يكتب سياسات قانونية.

### 2.2 طلب حجز أولي (Booking request)
1. افتح `/booking` أو اضغط «اطلب الآن» من برنامج/موعد.
2. اختر نوع الخدمة والموعد وعدد المسافرين وأدخل بيانات الاتصال ووافق على الخصوصية.
3. عند الإرسال تُنشأ `BookingRequest` برقم مرجعي عام مثل `REQ-…` وتُعرض صفحة تأكيد `/booking/confirmation/{reference}`.
4. **مهم:** هذه الخطوة طلب فقط — **لا تُخصم مقاعد ولا تُؤكَّد الرحلة**، ولن ترى سعراً نهائياً أو تذكرة. يتولى موظف الحجوزات مراجعته وإصدار عرض.

### 2.3 البحث عن طيران وفنادق (مسار يدوي)
- `/flights` و`/hotels` يستقبلان معايير البحث ويعرضان سجلات حالة تدفق `pending` / عروضاً يدوية.
- **لا توجد أسعار حية ولا تأكيدات ولا أرقام تذاكر وهمية**؛ أي عرض مرتبط بمزود يدوي يبقى قيد المراجعة حتى يُحدَّث ببيان مورد حقيقي. البحث محمي بمعدّل طلبات (`throttle:requests`).

### 2.4 تتبع الطلب (OTP)
1. افتح `/track` وأدخل المرجع ووسيلة الاتصال.
2. `/track/send` يرسل رمز تحقق (محلياً عبر قناة log/إشعار داخلي؛ لا SMS حقيقي). limiting: 3 محاولات إرسال/10 دقائق.
3. أدخل الرمز في `/track/verify`. الرسالة لا تكشف إن كان المرجع موجوداً أم لا؛ الرمز يُخزَّن كـ hash وينتهي بعد 10 دقائق ولا يُسجَّل في السجلات.
4. بعد التحقق تُفتح صفحة `/track/{reference}` بملخص الحالة. لا يمكن فتحها بمجرّد تخمين المرجع دون جلسة تحقّق.

## 3. منطقة العميل For customers

تتطلب تسجيل الدخول عبر `login.store` (التسجيل عبر `register.store` ينشئ حساباً ويُعتبر بريده مُتحققاً).

| القسم | المسار | ما يمكن فعله |
| --- | --- | --- |
| لوحة العميل | `/customer` | نظرة على الحجوزات والإشعارات. |
| حجوزاتي | `/customer/bookings` | قائمة حجوزاتك فقط (لا يمكن رؤية حجوزات الآخرين). |
| تفاصيل الحجز | `/customer/bookings/{booking}` | الحالة، البنود، العروض، المدفوعات، الوثائق المسموح لك بها. |
| قبول عرض | `/customer/quotes/{quote}/accept` | بعد استلام عرض من الموظف: قبول يحدّث الحجز إلى `awaiting_payment` ويخصم المقاعد كـ `held`. |
| إثبات الدفع | `/customer/bookings/{booking}/payment` | رفع صورة/ملف إثبات (jpg/png/webp/pdf، ≤8MB) يُخزَّن على القرص **private**. |
| إلغاء | `POST /customer/bookings/{booking}/cancel` | طلب إلغاء وفق سياسة مُثبَّتة؛ لا حذف للسجلات المالية. |
| الإشعارات | `/customer/notifications` | قراءة الإشعارات الداخلية وتعليمها كمقروءة. |
| الملف الشخصي | `/customer/profile` | تعديل الاسم/بيانات الاتصال/التفضيلات. |

> **تنبيه مهم:** رفع الإثبات يجعل الدفعة `submitted` والحجز `payment_review` — **لا يعني أن الدفع اكتمل**. لا تعتبر الرحلة مؤكدة حتى يعتمد قسم المالية الدفعة ويصبح الحجز `confirmed`.

## 4. لوحة الإدارة For staff

الوصول يتطلب تسجيل دخول + بوابة `access.admin`. **2FA إلزامية لـ Super Admin وCompany Admin وFinance Officer** قبل دخول أي صفحة إدارية (يُعاد التوجيه إلى `/2fa/verify` أو `/2fa/setup`). الموظف غير النشط يُخرَج فوراً. نطاق الفرع يُضبط تلقائياً لكل طلب عبر `ScopePermissionsToBranch`، ويستطيع المسؤول المخوّل اختيار فرع آخر من الجلسة.

### 4.1 مكتب الحجوزات والعروض
- `/admin/requests`: مراجعة الطلبات الواردة، تحويلها إلى حجز (`convert`) أو رفضها (`reject`).
- `/admin/bookings`: قائمة الحجوزات في نطاق الفرع، تحديث الحالة، الإسناد لموظف، الإلغاء.
- `/admin/quotes`: إنشاء إصدار عرض (`quotes.create/store`) وإرساله (`send`). الأسعار والعملة والشروط تُجمَّد في لقطات حتى لا تتغير بأثر رجعي.

### 4.2 المالية
- `/admin/payments` + `/payments/{payment}/review`: اعتماد الإثبات أو رفضه أو طلب توضيح (`approve/reject/clarify`). الدفع المعتمد لا يُعدَّل بصمت.
- `/admin/invoices`: إصدار فاتورة للحجز وعرضها.
- `/admin/refunds`: استرداد محدود بالمبلغ **المتحقّق** غير المسترد؛ أي زيادة مرفوضة.

### 4.3 CRM والمكاتب التشغيلية
- `/admin/customers` و`/admin/travelers`: ملفات العملاء والمسافرين والملاحظات الداخلية.
- `/admin/flight-desk`, `/admin/hotel-desk`, `/admin/service-orders`: متابعة طلبات المزودين والخدمات المرتبطة؛ كل شيء يدوي/pending حتى يرد المورد ببيان حقيقي.
- `/admin/suppliers` و`/admin/supplier-requests.update`: بيانات الموردين وطلباتهم (الحمولات masking).

### 4.4 المحتوى والإعلام والتقارير
- `/admin/media`: رفع الصور والملفات (browse/رفع/حذف مع حماية الملفات المرجعية).
- `/admin/notifications`: إشعارات داخلية وقوالب مترجمة AR/EN؛ لا إرسال خارجي مُعدّ.
- `/admin/reports` + `/admin/reports/export`: تقارير جدولية وتصدير (لا رسوم بيانية بعد). العملات تُعرض منفصلة أو محوّلة بمصدر/تاريخ واضح.
- `/admin/logs`: سجل التدقيق مع correlation ID وحقول محجوبة.
- `/admin/contacts` و`/admin/reviews`: الرد على رسائل التواصل واعتدال التقييمات.
- `/admin/settings`: هوية الشركة والإعدادات؛ الإجراءات الحساسة تتطلب صلاحية.

### 4.5 الإدارة النظامية
- `/admin/users`, `/admin/branches`, `/admin/roles`: المستخدمون، الفروع، الأدوار والصلاحيات (11 دوراً و9 صلاحيات، ضمن نطاق الفرع).
- محررات الكتالوج: `/admin/destinations`, `/admin/packages`, `/admin/departures`, `/admin/currencies`, `/admin/suppliers`, `/admin/service-products`, `/admin/payment-methods`, `/admin/pages`, `/admin/blog`, `/admin/faqs`, `/admin/promotions`, `/admin/policies`.
- **محرر المحتوى لا يستطيع فتح المدفوعات أو الوثائق المالية** حتى عبر إدخال URL مباشر.

## 5. فهم الحالات Understanding statuses

| الحقل | القيم المهمة |
| --- | --- |
| `bookings.status` | `new_request → under_review → quote_sent → quote_accepted → awaiting_payment → payment_review → confirmed → in_progress → completed`، مع `cancelled/rejected/expired`. |
| `bookings.payment_status` | `initiated, submitted, under_review, verified, partially_paid, failed, rejected, partially_refunded, refunded, cancelled` — **مستقل** عن حالة الحجز. |
| `bookings.supplier_status` | `not_required` افتراضياً؛ لا يتغير إلى Confirmed/Ticketed بلا مرجع مورد حقيقي. |
| `seat_allocations.status` | `held → confirmed` أو `released/expired`. |

## 6. قيود يجب معرفتها Honest limitations

1. **لا مزودين حيّين:** الطيران والفنادق والدفع والإشعارات تعمل يدوياً/عبر السجل (log) فقط؛ لا أسعار أو تذاكر أو تأكيدات حقيقية.
2. **المحتوى التجريبي محلي فقط** (`DemoContentSeeder` خارج البذر الافتراضي)؛ لا يُستخدم في الإنتاج.
3. **النصوص القانونية والسياسات التجارية تنتظر اعتماد المالك**؛ النظام يعرض نسخاً ويُثبّت قبولها وقت الحجز لكنه لا يصيغها.
4. **لا تقارير رسومية**؛ التصدير جدولي.
5. **لا معالجة خلفية مجدولة**؛ انتهاء المقاعد يُعالَج عند محاولة تخصيص لاحقة.
6. **لا نسخ احتياطي مؤتمت ولا اختبار استعادة بعد**؛ راجع `docs/BACKUP_RESTORE.md`.
7. التشغيل المحلي عبر `php artisan serve` بسبب تعارض PHP 8.2.12 مع Laravel 13؛ راجع `docs/DEPLOYMENT.md`.

---

## English summary

Visitors browse AR/EN pages (RTL/LTR), see packages/departures with real stored prices and terms, submit an initial booking request that receives a `REQ-…` reference **without deducting seats or confirming travel**, and can track it through an OTP-gated page (hashed, expiring codes, rate-limited, no account enumeration). Flight and hotel searches return manual/pending records only — never invented prices or confirmations. Registered customers use `/customer` to view only their bookings, accept a quote (which converts the booking to `awaiting_payment` and holds seats), upload payment evidence to private storage (status stays `submitted`, not `verified`), cancel, read notifications and edit their profile. Staff use `/admin` with the `access.admin` gate and mandatory 2FA for Super Admin, Company Admin and Finance Officer; branch scope is applied per request. Desks cover requests/bookings/quotes, payments/invoices/refunds, CRM, flight/hotel/service orders, suppliers, media, notifications, tabular reports/export, audit logs, contacts/reviews, settings, users/branches/roles and catalog editors. Booking, payment, supplier and seat states are separate. Known limits: manual-only providers, local-only demo content, legal texts pending owner approval, no charts, no scheduler/worker, no automated backup/restore drill, and Apache serving blocked by XAMPP PHP 8.2 versus Laravel 13's PHP 8.3+ requirement.
