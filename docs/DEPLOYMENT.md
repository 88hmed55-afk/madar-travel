# النشر والتشغيل — MADAR
## Deployment & Operations — MADAR

> **المرجع الملزم:** `docs/MADAR_Master_Blueprint_AI.md` (الأقسام 14، 14.1–14.3). تاريخ التوثيق: 19 نوفمبر 2026.
>
> يصف هذا الملف **التهيئة الفعلية المحلية** كما هي، ثم قائمة تحقّق للإنتاج لم تُنفَّذ بعد. لا يُادَّعى أن الموقع منشور على خادم عام.

---

## 1. حقائق البيئة الحالية Current environment facts

| العنصر | الحالة الفعلية |
| --- | --- |
| إطار العمل | Laravel 13 — **يتطلب PHP 8.3+**. |
| PHP الخاص بـ XAMPP/Apache | **8.2.12 لم يُعدَّل** (لا يكفي Laravel 13). |
| PHP المستخدم للتشغيل | **CLI PHP 8.3.36** في `C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe`، مع `php artisan serve`. |
| المحرك | MariaDB 10.4.32-MariaDB داخل XAMPP، عبر `DB_CONNECTION=mysql` + PDO MySQL. |
| قاعدة التطبيق | `madar_travel`، المستخدم المحدود `madar_app`. قواعد `sala` و`test` و`phpmyadmin` لم تُلمس. |
| كلمة مرور DB | خارج المشروع: `C:\Users\ZBook\AppData\Local\Temp\opencode\madar_db_pw.txt`. |
| كلمة مرور المدير | تُولَّد خارج المستودع وتُمرَّر عبر `MADAR_ADMIN_EMAIL` / `MADAR_ADMIN_PASSWORD`؛ `.env.example` يحوي placeholders فقط. |
| حتى تاريخ التوثيق | `npm run build` لم يُشغّل؛ لا queue worker ولا cron scheduler؛ لا نسخ احتياطي مؤتمت. |

> **خلاصة:** التشغيل المحلي الممكن اليوم هو `php artisan serve` بـ PHP 8.3.36 + MariaDB من XAMPP. **خدمة Apache من XAMPP لا يمكنها تشغيل Laravel 13 ما لم تُرقَّى حزمة PHP الخاصة بـ XAMPP إلى 8.3+ — وهذا خارج نطاق تعديلات المشروع.** لم تُجرَ هذه الترقية.

## 2. التشغيل المحلي Local development runbook

### 2.1 المتطلبات المسبقة
- Composer 2، Node.js LTS، Git، XAMPP مع MariaDB، وCLI PHP 8.3.36.
- التأكد من أن `php -v` في الطرفية يشير إلى 8.3.36 قبل كل أمر Artisan (لا تعتمد على `php` العام في PATH).
- running Apache وMySQL من XAMPP Control Panel (Apache ليس مطلوباً لـ `artisan serve`، لكن MariaDB مطلوبة).

### 2.2 الخطوات

```powershell
$php = "C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe"

# 1) تهيئة المتغيرات
Copy-Item .env.example .env
#   عدّل .env محلياً: ضع كلمة مرور DB من الملف الخارجي،
#   وأنشئ APP_KEY، واضبط MADAR_ADMIN_EMAIL/PASSWORD من خارج المستودع.
& $php artisan key:generate

# 2) تأكيد الاتصال (1251/1045 تعني كلمة مرور/مستخدم غير صحيحين)
& $php artisan db:show

# 3) المخطط والبذر الأساسي
& $php artisan migrate
& $php artisan db:seed
#   DatabaseSeeder => CoreSeeder (MAIN branch) ثم RolePermissionSeeder
#   ملاحظة: محلياً فقط يمكن استخدام migrate:fresh --seed (يحذف كل الجداول).

# 4) بيانات تجريبية — محلي/اختبار فقط، NEVER في production
# & $php artisan db:seed --class=DemoContentSeeder

# 5) الأصول
npm install
npm run build          # لم يُنفَّذ بعد؛ إلزامي قبل الاعتماد النهائي
# npm run dev          # أثناء التطوير فقط

# 6) التحقق ثم التشغيل
& $php artisan route:list
& $php artisan test
& $php artisan serve --host=127.0.0.1 --port=8000
```

ثم افتح `http://127.0.0.1:8000` (الافتراضي في `.env.example`). اللغة الافتراضية `ar` مع RTL؛ النسخة الإنجليزية على `/en`.

### 2.3 ما يلزم لخدمة ApacheVirtualHost (مؤجَّل)
يطلب المخطط VirtualHost مع `DocumentRoot` إلى مجلد `public` فقط وتفعيل `mod_rewrite` و`AllowOverride All` واسم `madar.local`. **هذا غير مُطبَّق حالياً** لأن Apache يعمل بـ PHP 8.2.12. بعد ترقية PHP في XAMPP (خارج نطاق المشروع) يُطبَّق:

```apache
<VirtualHost *:80>
    ServerName madar.local
    DocumentRoot "C:/path/to/madar/public"
    <Directory "C:/path/to/madar/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

لا تعرّض XAMPP أو phpMyAdmin للشبكة العامة.

## 3. المكونات التي تحتاج تشغيلاً إضافياً Missing runtime pieces

| العنصر | الحالة | الأثر |
| --- | --- | --- |
| `QUEUE_CONNECTION=database` + جدول `jobs` | موجود، لكن **لا توجد مهمات `app/Jobs` ولا queue worker مُشغَّل**. | لا معالجة خلفية للإشعارات/المهام المؤجلة. |
| انتهاء حجوزات المقاعد (hold expiry) | لا cron scheduler؛ يحدث داخل `SeatAllocator` عند محاولة تخصيص لاحقة (`expireHoldsForDeparture`). | مقاعد منتهية قد تبقى `held` في قاعدة البيانات حتى تخصيص جديد. راجع `docs/DECISIONS.md` D-013. |
| الإشعارات | `MAIL_MAILER=log` / `NOTIFICATION_PROVIDER=log`؛ إشعارات داخلية فقط. | لا بريد/SMS/WhatsApp حقيقي. |
| المزودون الخارجيون | `AIR/HOTEL/PAYMENT_PROVIDER=manual`، `NOTIFICATION_PROVIDER=log`. | لا أسعار أو تأكيدات حيّة. |
| Backup مجدول | لا يوجد سكربت/مهمة نسخ احتياطي داخل المشروع. | انظر `docs/BACKUP_RESTORE.md`. |

> عند تفعيل المهام لاحقاً:
> ```powershell
> & $php artisan queue:work --tries=3 --stop-when-empty
> # scheduler تحتاج إدخال cron في Linux أو Task Scheduler على Windows:
> # * * * * * cd /path-to-madar && php artisan schedule:run >> /dev/null 2>&1
> ```

## 4. قائمة تحقّق الإنتاج Production checklist (لم تُنفَّذ)

| # | الإجراء | الحالة |
| --- | --- | --- |
| 1 | استضافة Linux/VPS أو منصة PHP مستقرة بـ PHP 8.3+ (لا XAMPP كإنتاج عام). | لم يُنفَّذ |
| 2 | `DocumentRoot` على `public` فقط؛ منع الوصول إلى `.env` و`storage` و`vendor`. | لم يُنفَّذ |
| 3 | HTTPS إلزامي + HSTS + cookies `Secure/HttpOnly/SameSite`. | لم يُنفَّذ |
| 4 | `APP_ENV=production` و`APP_DEBUG=false` و`composer install --no-dev --optimize-autoloader`. | لم يُنفَّذ |
| 5 | `config:cache` و`view:cache` بعد ضبط المتغيرات. | لم يُنفَّذ |
| 6 | `route:cache` يعمل الآن بعد نقل مسار `language.switch` إلى `Public\LanguageController`. | مُنجز محلياً |
| 7 | تضييق `trustProxies(at: '*')` في `bootstrap/app.php` إلى IPs الموثوقة. | عائق معروف (F-1) |
| 8 | إضافة CSP تدريجية ورفع فيروسات للملفات المرفوعة. | لم يُنفَّذ (F-2/F-3) |
| 9 | queue worker تحت supervisor/systemd وcron للـ scheduler ومراقبة uptime/logs/queue. | لم يُنفَّذ |
| 10 | تخزين ملفات مستقر مع قرص `private` خارج مجلد الويب. | جزئي (القرص `private` مُعرَّف محلياً) |
| 11 | نسخ احتياطي + staging + خطة rollback قبل كل migration حساسة. | لم يُنفَّذ |
| 12 | أسرار في secret store؛ لا `.env` في Git؛ DB password خارج المشروع. | محلياً نعم / إنتاج لم يُنفَّذ |
| 13 | تشفير بيانات لذلك sensitive ومفاتيح محفوظة؛ أي تغيير `APP_KEY` يحتاج خطة ترحيل للبيانات المشفرة والجلسات. | لم يُنفَّذ |
| 14 | تشغيل `artisan test` و`npm run build` بنجاح قبل النشر. | بانتظار التشغيل النهائي |

## 5. التحديث والنشر Updates & rollback

1. قبل أي نشر: نسخة احتياطية كاملة (DB + `storage/app/private` + `storage/app/public` + `.env` مشفّر) — انظر `docs/BACKUP_RESTORE.md`.
2. تفعيل وضع الصيانة: `& $php artisan down --render="errors::503"`.
3. تحديث الكود (Git tag/commit معروف)، ثم `composer install --no-dev --optimize-autoloader` و`npm run build`.
4. تطبيق `php artisan migrate --force` بعد مراجعة الـ migrations.
5. مسح/إعادة بناء الكاش: `config:cache`، `view:cache`، `route:cache`.
6. `& $php artisan up` ثم smoke test: الصفحة الرئيسية، تسجيل الدخول، 2FA، إنشاء طلب، لوحة المدفوعات، التقارير.
7. **التراجع:** أعد الكود إلى الـ commit السابق، وأعد نسخ الأصول السابقة، ثم استعد قاعدة البيانات من النسخة الاحتياطية **في بيئة معزولة أولاً** قبل تطبيقها على الإنتاج. لا تعتمد على `migrate:rollback` وحده للـ migrations الحساسة.

## 6. قيود معروفة يجب إبلاغ المالك بها Known limitations

- Laravel 13 + XAMPP PHP 8.2.12 غير متوافقين؛ التشغيل الحالي عبر CLI منفصل.
- لا واجهة مزود حي ولا بوابة دفع ولا SMTP/SMS؛ المسار اليدوي هو الوحيد العامل.
- النصوص القانونية/سياسات المالك لم تُعتمد بعد (لا يُنشئ النظام نصوصاً قانونية).
- `README.md` محدّث بتعليمات XAMPP/MariaDB والتشغيل المحلي.
- التقارير جدولية + تصدير، بلا مكتبة رسوم بيانية.

---

## English summary

MADAR currently runs locally with **CLI PHP 8.3.36** (`C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe`) via `php artisan serve`, backed by MariaDB 10.4.32 in XAMPP through Laravel's `mysql`/PDO connection. Laravel 13 requires PHP 8.3+, while Apache/XAMPP still uses PHP 8.2.12 and was deliberately left untouched; serving through Apache requires a PHP upgrade outside the project's scope and has not been done. Local setup: copy `.env.example`, inject the externally stored DB password and admin credentials, `key:generate`, `migrate` + `db:seed` (`CoreSeeder` then `RolePermissionSeeder`), `npm run build`, `route:list`, `artisan test`, then `artisan serve`. Demo content is local-only. Runtime gaps: no queued jobs/worker, no scheduler (hold expiry happens during allocation), log-only notifications, manual-only providers and no automated backup. Production is a checklist, not a deployment: HTTPS, `public`-only DocumentRoot, `APP_DEBUG=false`, `composer --no-dev`, config/view caching, tightened `trustProxies`, CSP, malware scanning, worker/cron, and backups/rollback still pending. `route:cache` now succeeds after moving `language.switch` into a controller. `README.md` documents the local setup. `npm run build` and the final test run have not yet been executed.
