# النسخ الاحتياطي والاستعادة — MADAR
## Backup & Restore — MADAR

> **المرجع الملزم:** `docs/MADAR_Master_Blueprint_AI.md` (الأقسام 9.8، 14.4، وFR-022، وسيناريو القبول 15 في §13.1). تاريخ التوثيق: 19 نوفمبر 2026.
>
> **الحالة الحالية: خطة مقترحة فقط. لا يوجد سكربت نسخ احتياطي داخل المشروع، ولا مهمة مجدولة، ولم يُجرَ اختبار استعادة (restore drill) بعد.** لا تُعتبر هذه الوثيقة إثباتاً على وجود نسخة احتياطية صالحة.

---

## 1. النطاق Scope — ما يُنسخ وما لا يُنسخ

| العنصر | يُنسخ؟ | التفاصيل |
| --- | --- | --- |
| قاعدة `madar_travel` | **نعم** | المخطط + البيانات + العلاقات + القيود. تشمل `bookings`, `payments`, `refunds`, `activity_logs`, جداول Spatie، `sessions/cache/jobs`. |
| قواعد `sala`, `test`, `phpmyadmin` | **لا** | قواعد XAMPP أخرى لم تُلمس ويجب استبعادها صراحةً من أي أمر نسخ. |
| `storage/app/private` | **نعم** | إثباتات الدفع والوثائق الشخصية (حساسة — تُشفَّر النسخة). |
| `storage/app/public` | **نعم** | وسائط المحتوى العامة والمكتبة. |
| `.env` / `APP_KEY` / أسرار المزودين | **نعم، نسخة مشفّرة منفصلة عن Git** | كلمة مرور DB خارج المشروع في `C:\Users\ZBook\AppData\Local\Temp\opencode\madar_db_pw.txt`؛ بيانات المدير عبر `MADAR_ADMIN_*`. |
| كود التطبيق | نعم عبر Git | tag/commit + `composer.lock` + `package-lock.json`؛ لا يُنسخ `vendor/` ولا `node_modules/`. |
| السجلات `storage/logs` | اختياري | تحتوي `correlation_id` وحقولاً محجوبة؛ تُنسخ عند الحاجة للتحقيق فقط. |
| أيPAN/CVV أو رمز OTP صريح | **لا يوجد أصلاً** | لا تُخزَّن هذه القيم؛ لا تُضاف إلى النسخة. |

## 2. أهداف مقترحة Proposed RPO/RTO (تنتظر اعتماد المالك)

| البيئة | RPO (أقصى فقد مقبول) | RTO (أقصى زمن استعادة) | التكرار المقترح |
| --- | --- | --- | --- |
| التطوير المحلي الحالي | 24 ساعة | 4 ساعات | يومي + قبل كل migration أو deploy |
| إنتاج مقترح | ساعة واحدة | ساعتان | يومي + نسخة قبل كل تغيير + نسخة offsite |

> هذه **قيم مقترحة** من المخطط (14.4) وليست التزاماً تشغيلياً مُعتمداً. لا تُقاس إنتاجية حقيقية حتى يُقاس زمن الاستعادة في تمرين فعلي.

## 3. إجراء النسخ Backup procedure (نمط أوامر — لم يُنفَّذ هنا)

> المبدأ: **لا تكتب كلمة المرور في سطر الأوامر ولا في المستودع.** استخدم ملف عميل MySQL (`--defaults-extra-file`) موجوداً خارج المشروع ويملكه المالك، أو أدخلها تفاعلياً. المسار أدناه توضيحي ويجب إنشاؤه خارج المستودع.

```powershell
$php      = "C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe"
$dumpBin  = "C:\xampp\mysql\bin\mysqldump.exe"   # عدّل حسب تثبيت XAMPP
$stamp    = Get-Date -Format "yyyyMMdd_HHmmss"
$out      = "C:\Backups\madar\$stamp"
New-Item -ItemType Directory -Force -Path $out | Out-Null

# 1) قاعدة التطبيق فقط (--single-transaction لاتساق InnoDB دون قفل الجداول)
& $dumpBin --defaults-extra-file="C:\Backups\madar\client.cnf" `
    --single-transaction --quick --routines --triggers --hex-blob `
    --databases madar_travel --result-file="$out\madar_travel.sql"

# 2) الملفات (الحساسة والعامة)
Compress-Archive -Path "storage\app\private", "storage\app\public" `
    -DestinationPath "$out\storage.zip"

# 3) التهيئة/الأسرار — نسخة مشفّرة خارج Git (مثال: 7-Zip)
# 7z a -p<passphrase-from-owner> "$out\secrets.7z" .env

# 4) سجل ما تم نسخه (بدون أسرار)
& $php artisan migrate:status | Out-File "$out\migrate_status.txt"
Get-FileHash "$out\*" | Out-File "$out\hashes.txt"
```

**قواعد إلزامية:**
- نسخة قبل كل `migrate` أو نشر، والاحتفاظ بآخر نسخة معروفة صالحة خارج جهاز التطوير (offsite) حسب RPO.
- تشفير النسخة التي تحتوي `.env` و`storage/app/private`، وتقييد الوصول إليها.
- التحقق من أن النسخة ليست فارغة وأن `hashes.txt` مطابق قبل اعتبارها صالحة.
- لا تُخزَّن النسخ داخل `public/` أو في أي مجلد يمكن تنزيله عبر الويب.

## 4. إجراء الاستعادة Restore drill (في بيئة معزولة)

> **لا تستعد فوق قاعدة الإنتاج مباشرة.** أنشئ قاعدة منفصلة (`madar_travel_restore`) وبيئة `.env` منفصلة، ثم اختبر، ثم أتلف البيئة.

```powershell
$php = "C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe"

# 1) أنشئ قاعدة استعادة عبر phpMyAdmin أو mysql CLI (utf8mb4 / utf8mb4_unicode_ci)
# 2) استورد النسخة إلى القاعدة المنفصلة فقط
& "C:\xampp\mysql\bin\mysql.exe" --defaults-extra-file="C:\Backups\madar\client.cnf" `
    madar_travel_restore < "C:\Backups\madar\<stamp>\madar_travel.sql"

# 3) فك ضغط الملفات في نسخة معزولة من المشروع، ثم اضبط .env:
#    DB_DATABASE=madar_travel_restore
#    APP_URL=http://127.0.0.1:8100
#    FILESYSTEM_DISK=local  (أو أشر إلى مجلد الاستعادة المعزول)

# 4) تحقق من المخطط ثم شغّل التطبيق على منفذ آخر
& $php artisan migrate:status
& $php artisan route:list | Select-String "booking|payment|admin"
& $php artisan serve --host=127.0.0.1 --port=8100
```

**قائمة تحقّق ما بعد الاستعادة Verification checklist:**

| # | الفحص | المعيار |
| --- | --- | --- |
| 1 | `migrate:status` | كل الـ migrations مطبَّقة، لا `Pending`. |
| 2 | عدد الصفوف | مطابق للنسخة لـ `bookings`, `payments`, `refunds`, `quotes`, `customers`, `roles`, `model_has_roles`. |
| 3 | العلاقات والقيود | لا صفوف يتيمة؛ FK وunique indexes موجودة؛ لا `branch_id = NULL` في تعيينات الأدوار. |
| 4 | نطاق الفرع | `ScopePermissionsToBranch` يعمل؛ حساب المالك يرى بيانات `MAIN` فقط ما لم يختر فرعاً آخر. |
| 5 | الملفات | كل سجل في `payment_evidence` و`media` له ملف مقابل؛ تجزئة الملفات مطابقة لـ `hashes.txt`. |
| 6 | الخصوصية | القرص `private` غير قابل للتنزيل المباشر؛ الوثيقة لا تظهر في `storage/app/public`. |
| 7 | المالية | الدفعات `verified` لم تتغير؛ الاستردادات ضمن المبلغ المتحقق؛ اللقطات `fx_snapshot`/`policy_snapshot` موجودة. |
| 8 | الدخول | تسجيل الدخول + 2FA لـ Super Admin/Finance Officer يعمل؛ قائمة الحجوزات والتقارير تُعرض. |
| 9 | الأسرار | `.env` المستعاد يعمل؛ APP_KEY صحيح؛ لا أسرار في السجلات أو النسخ غير المشفّرة. |
| 10 | القياس | سُجّل الزمن الفعلي للاستعادة ومُقارن بـ RTO المقترح. |

بعد نجاح التمرين: دوّن التاريخ والنتيجة وقيمة RTO المقاسة هنا، ثم أتلف قاعدة وملفات الاستعادة بأمان.

## 5. سجل التمرين Drill log

| التاريخ | النسخة المستخدمة | زمن الاستعادة | النتيجة | الملاحظات |
| --- | --- | --- | --- | --- |
| — | — | — | **لم يُجرَ أي تمرين بعد** | يُملأ بعد أول restore drill. |

## 6. الحالة مقابل المخطط Compliance snapshot

| متطلب المخطط | الحالة |
| --- | --- |
| نسخ قاعدة يومي/قبل deploy | مُخطَّط — لا مهمة مجدولة بعد. |
| نسخ ملفات مع hashes وربط السجلات بالملفات | مُخطَّط (أمر مقترح في القسم 3). |
| أسرار/تهيئة نسخة مشفّرة منفصلة عن Git | مُخطَّط؛ المفاتيح والكلمات خارج المشروع اليوم. |
| نسخة offsite حسب RPO | لم تُنشأ. |
| restore drill شهري/ربعي مع قياس RTO | لم يُنفَّذ. |
| الاستعادة في بيئة معزولة | الإجراء موثّق أعلاه ولم يُطبَّق بعد. |

---

## English summary

No automated backup script, schedule or restore drill exists in the project yet; this document is a proposed runbook only. Backup scope is the `madar_travel` database (explicitly excluding XAMPP's `sala`, `test` and `phpmyadmin`), `storage/app/private` (payment evidence and documents), `storage/app/public` (media), an encrypted copy of `.env`/`APP_KEY`/secrets outside Git, and a known Git commit for code. The database password lives outside the repo (`madar_db_pw.txt`), and admin credentials come from `MADAR_ADMIN_*`; commands must use `--defaults-extra-file` rather than putting passwords on the command line. Proposed (unapproved) targets: RPO 24h/RTO 4h locally, RPO 1h/RTO 2h in production, with daily backups plus one before every migration/deploy and an offsite copy. The restore drill must run in an isolated environment (`madar_travel_restore`, separate `.env`, separate port), followed by a 10-point checklist covering migration status, row counts, FK/unique constraints, branch-scoped RBAC, file-to-record linkage and hashes, private-disk access, payment/refund/snapshot integrity, login/2FA and measured RTO. No drill has been performed and no result is claimed.
