<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\CompanySetting;
use App\Models\Currency;
use App\Models\ExchangeRate;
use App\Models\Faq;
use App\Models\FaqTranslation;
use App\Models\IntegrationAccount;
use App\Models\NotificationTemplate;
use App\Models\Page;
use App\Models\PageTranslation;
use App\Models\PaymentMethod;
use App\Models\ServiceType;
use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

final class CoreSeeder extends Seeder
{
    public function run(): void
    {
        $currencies = [
            ['code' => 'YER', 'name' => 'Yemeni Rial', 'name_ar' => 'ريال يمني', 'symbol' => '﷼', 'decimal_places' => 2],
            ['code' => 'USD', 'name' => 'US Dollar', 'name_ar' => 'دولار أمريكي', 'symbol' => '$', 'decimal_places' => 2],
            ['code' => 'SAR', 'name' => 'Saudi Riyal', 'name_ar' => 'ريال سعودي', 'symbol' => '﷼', 'decimal_places' => 2],
        ];
        foreach ($currencies as $currency) {
            Currency::firstOrCreate(['code' => $currency['code']], $currency);
        }

        // Local demo/reference rates only. They are dated and sourced so future
        // historical records remain reproducible; production rates must be
        // entered by the owner from an approved source.
        $referenceRates = [
            ['USD', 'YER', '250.00000000'],
            ['YER', 'USD', '0.00400000'],
            ['SAR', 'YER', '66.66666667'],
            ['YER', 'SAR', '0.01500000'],
            ['USD', 'SAR', '3.75000000'],
            ['SAR', 'USD', '0.26666667'],
        ];
        foreach ($referenceRates as [$from, $to, $rate]) {
            ExchangeRate::firstOrCreate([
                'from_currency_id' => Currency::where('code', $from)->value('id'),
                'to_currency_id' => Currency::where('code', $to)->value('id'),
                'source' => 'local_demo_reference',
            ], [
                'rate' => $rate,
                'valid_from' => now()->subYear(),
                'valid_to' => null,
                'entered_by' => null,
            ]);
        }

        $branch = Branch::firstOrCreate(['code' => 'MAIN'], [
            'name' => 'Main Branch',
            'name_ar' => 'الفرع الرئيسي',
            'timezone' => config('madar.timezone'),
            'locale' => 'ar',
            'base_currency_id' => Currency::where('code', 'YER')->value('id'),
            'is_active' => true,
        ]);

        CompanySetting::firstOrCreate(['id' => 1], [
            'company_name' => env('MADAR_COMPANY_NAME', 'MADAR Travel & Tourism'),
            'company_name_ar' => env('MADAR_COMPANY_NAME_AR', 'مَدار للسفر والسياحة'),
            'base_currency_id' => Currency::where('code', 'YER')->value('id'),
            'locale' => 'ar',
            'timezone' => config('madar.timezone'),
            'booking_prefix' => config('madar.booking_prefix'),
        ]);

        $serviceTypes = [
            ['code' => 'package', 'name' => 'Tour package', 'name_ar' => 'برنامج سياحي'],
            ['code' => 'flight', 'name' => 'Flight', 'name_ar' => 'طيران'],
            ['code' => 'hotel', 'name' => 'Hotel', 'name_ar' => 'فندق'],
            ['code' => 'visa', 'name' => 'Visa', 'name_ar' => 'تأشيرة', 'requires_documents' => true],
            ['code' => 'transport', 'name' => 'Transport', 'name_ar' => 'نقل بري'],
            ['code' => 'insurance', 'name' => 'Insurance', 'name_ar' => 'تأمين', 'requires_documents' => true],
            ['code' => 'tour', 'name' => 'Local tour', 'name_ar' => 'جولة محلية'],
        ];
        foreach ($serviceTypes as $type) {
            ServiceType::firstOrCreate(['code' => $type['code']], $type + ['is_active' => true]);
        }

        $methods = [
            ['code' => 'bank_transfer', 'name' => 'Bank transfer', 'name_ar' => 'تحويل بنكي'],
            ['code' => 'cash', 'name' => 'Cash at branch', 'name_ar' => 'نقداً في الفرع'],
        ];
        foreach ($methods as $method) {
            PaymentMethod::firstOrCreate(['code' => $method['code']], $method + [
                'currency_id' => Currency::where('code', 'YER')->value('id'),
                'is_active' => true,
            ]);
        }

        $events = [
            'booking_request.created', 'booking.request_received', 'quote.sent', 'quote.accepted',
            'payment.submitted', 'payment.approve', 'payment.reject', 'payment.clarify',
            'booking.cancelled',
        ];
        foreach (['ar', 'en'] as $locale) {
            foreach ($events as $event) {
                NotificationTemplate::firstOrCreate([
                    'event_key' => $event,
                    'locale' => $locale,
                    'channel' => 'database',
                ], [
                    'subject' => $locale === 'ar' ? 'تحديث على طلبك' : 'Update on your request',
                    'body' => ':reference',
                    'is_active' => true,
                ]);
            }
        }

        $settings = [
            ['key' => 'terms_version', 'value' => 'pending-owner-approval', 'group' => 'legal'],
            ['key' => 'privacy_version', 'value' => 'pending-owner-approval', 'group' => 'legal'],
            ['key' => 'deposit_percent', 'value' => (string) config('madar.deposit_percent_default'), 'group' => 'finance'],
            ['key' => 'default_timezone', 'value' => config('madar.timezone'), 'group' => 'general'],
            ['key' => 'default_locale', 'value' => 'ar', 'group' => 'general'],
            ['key' => 'enable_registration', 'value' => '1', 'group' => 'general'],
        ];
        foreach ($settings as $setting) {
            SystemSetting::firstOrCreate(['key' => $setting['key']], $setting + ['is_encrypted' => false]);
        }

        foreach ([['air', 'air'], ['hotel', 'hotel'], ['payment', 'payment'], ['notification', 'notification']] as [$purpose, $configKey]) {
            IntegrationAccount::firstOrCreate([
                'provider' => 'manual',
                'purpose' => $purpose,
                'environment' => 'sandbox',
            ], [
                'status' => 'disabled',
                'credentials_reference' => null,
            ]);
        }

        $pages = [
            'about' => [
                'ar' => ['title' => 'عن مَدار', 'slug' => 'about', 'body' => '<p>مَدار منصة للسفر والسياحة تعرض البرامج والخدمات المعتمدة وتتيح تقديم الطلبات ومتابعتها بشفافية.</p>'],
                'en' => ['title' => 'About MADAR', 'slug' => 'about', 'body' => '<p>MADAR is a travel and tourism platform for publishing approved programmes and services and for submitting and tracking requests transparently.</p>'],
            ],
            'privacy' => [
                'ar' => ['title' => 'سياسة الخصوصية', 'slug' => 'privacy', 'body' => '<p>تُنشر النسخة المعتمدة من السياسة بعد مراجعة المالك. لا تجمع المنصة بيانات تتجاوز المطلوب لتقديم الخدمة.</p>'],
                'en' => ['title' => 'Privacy policy', 'slug' => 'privacy', 'body' => '<p>The approved version will be published after owner review. The platform collects only the data required to deliver the service.</p>'],
            ],
            'terms' => [
                'ar' => ['title' => 'الشروط والأحكام', 'slug' => 'terms', 'body' => '<p>تُنشر النسخة المعتمدة من الشروط بعد مراجعة المالك ولا يُنشأ نص قانوني نهائي آلياً.</p>'],
                'en' => ['title' => 'Terms and conditions', 'slug' => 'terms', 'body' => '<p>The approved version will be published after owner review; no final legal wording is generated automatically.</p>'],
            ],
        ];

        foreach ($pages as $key => $translations) {
            $published = $key === 'about';
            $page = Page::firstOrCreate(['key' => $key], [
                'status' => $published ? 'published' : 'draft',
                'published_at' => $published ? now() : null,
            ]);
            foreach ($translations as $locale => $translation) {
                PageTranslation::firstOrCreate([
                    'page_id' => $page->id,
                    'locale' => $locale,
                ], $translation);
            }
        }

        $faqs = [
            ['category' => 'general', 'ar' => ['السعر معروض هل هو نهائي؟', 'السعر المعروض مرتبط بموعد وعملة محددين ويصبح نهائياً بعد إصدار عرض سعر رسمي من الشركة.'], 'en' => ['Is the displayed price final?', 'A displayed price belongs to a specific departure and currency. It becomes final only after the company issues an official quote.']],
            ['category' => 'booking', 'ar' => ['هل إرسال الطلب يعني تأكيد الحجز؟', 'لا. إرسال الطلب يعني استلامه فقط، ويجب انتظار عرض السعر ثم الدفع وتأكيد المورد حيث يلزم.'], 'en' => ['Does submitting a request confirm my booking?', 'No. Submission only means the request was received. A quote, payment and supplier confirmation are still required where applicable.']],
            ['category' => 'payment', 'ar' => ['هل رفع إثبات الدفع يعني احتساب الدفعة؟', 'لا. يُراجع الإثبات من الجهة المالية ويُحتسب فقط بعد اعتماده.'], 'en' => ['Does uploading payment evidence mean the payment is counted?', 'No. Evidence is reviewed by finance and counted only after approval.']],
        ];

        foreach ($faqs as $index => $faq) {
            $record = Faq::firstOrCreate(['category' => $faq['category'], 'sort_order' => $index], ['status' => 'active']);
            foreach (['ar', 'en'] as $locale) {
                FaqTranslation::firstOrCreate([
                    'faq_id' => $record->id,
                    'locale' => $locale,
                ], [
                    'question' => $faq[$locale][0],
                    'answer' => $faq[$locale][1],
                ]);
            }
        }

        $branch->update(['is_active' => true]);
    }
}
