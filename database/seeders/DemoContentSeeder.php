<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\BlogPostTranslation;
use App\Models\City;
use App\Models\Coupon;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Departure;
use App\Models\DepartureInventory;
use App\Models\DeparturePrice;
use App\Models\Destination;
use App\Models\DestinationTranslation;
use App\Models\FlightOffer;
use App\Models\FlightRoute;
use App\Models\FlightSearchRequest;
use App\Models\FlightSegment;
use App\Models\HotelOffer;
use App\Models\HotelProfile;
use App\Models\HotelProfileTranslation;
use App\Models\HotelSearchRequest;
use App\Models\Media;
use App\Models\PackageFeature;
use App\Models\PackageItineraryDay;
use App\Models\PackageMedia;
use App\Models\PackageTranslation;
use App\Models\ServiceProduct;
use App\Models\ServiceType;
use App\Models\SystemSetting;
use App\Models\Testimonial;
use App\Models\TestimonialTranslation;
use App\Models\TravelPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Clearly labelled local development content. It is not customer data, live
 * availability, a live price or a supplier confirmation. Run explicitly with
 * `php artisan db:seed --class=DemoSeeder` in a non-production database.
 */
final class DemoContentSeeder extends Seeder
{
    /** @var array<string,Country> */
    private array $countries = [];

    /** @var array<int,array<string,mixed>> */
    private array $destinations = [];

    /** @var array<string,int> */
    private array $currencies = [];

    /** @var array<string,array<string,bool>> */
    private array $usedImageKeys = [];

    private const COUNTRIES = [
        'YE' => ['Yemen', 'اليمن', 'Asia'],
        'SA' => ['Saudi Arabia', 'المملكة العربية السعودية', 'Asia'],
        'AE' => ['United Arab Emirates', 'الإمارات العربية المتحدة', 'Asia'],
        'TR' => ['Turkey', 'تركيا', 'Europe/Asia'],
        'EG' => ['Egypt', 'مصر', 'Africa'],
        'JO' => ['Jordan', 'الأردن', 'Asia'],
        'MY' => ['Malaysia', 'ماليزيا', 'Asia'],
        'ID' => ['Indonesia', 'إندونيسيا', 'Asia'],
        'TH' => ['Thailand', 'تايلاند', 'Asia'],
        'GE' => ['Georgia', 'جورجيا', 'Europe/Asia'],
        'FR' => ['France', 'فرنسا', 'Europe'],
        'IT' => ['Italy', 'إيطاليا', 'Europe'],
        'CH' => ['Switzerland', 'سويسرا', 'Europe'],
        'OM' => ['Oman', 'عُمان', 'Asia'],
        'MA' => ['Morocco', 'المغرب', 'Africa'],
    ];

    /** 24 destinations across 15 countries. */
    private const PLACES = [
        ['slug' => 'sanaa-old-city', 'iso' => 'YE', 'city' => "Sana'a", 'city_ar' => 'صنعاء', 'en' => "Old City of Sana'a", 'ar' => 'صنعاء القديمة', 'featured' => true],
        ['slug' => 'aden-coast', 'iso' => 'YE', 'city' => 'Aden', 'city_ar' => 'عدن', 'en' => 'Aden Coast', 'ar' => 'ساحل عدن', 'featured' => true],
        ['slug' => 'shibam', 'iso' => 'YE', 'city' => 'Shibam', 'city_ar' => 'شبام', 'en' => 'Shibam Old Town', 'ar' => 'شبام القديمة', 'featured' => false],
        ['slug' => 'jeddah', 'iso' => 'SA', 'city' => 'Jeddah', 'city_ar' => 'جدة', 'en' => 'Jeddah', 'ar' => 'جدة', 'featured' => true],
        ['slug' => 'makkah', 'iso' => 'SA', 'city' => 'Makkah', 'city_ar' => 'مكة المكرمة', 'en' => 'Makkah', 'ar' => 'مكة المكرمة', 'featured' => true],
        ['slug' => 'madinah', 'iso' => 'SA', 'city' => 'Madinah', 'city_ar' => 'المدينة المنورة', 'en' => 'Madinah', 'ar' => 'المدينة المنورة', 'featured' => false],
        ['slug' => 'dubai', 'iso' => 'AE', 'city' => 'Dubai', 'city_ar' => 'دبي', 'en' => 'Dubai', 'ar' => 'دبي', 'featured' => true],
        ['slug' => 'abu-dhabi', 'iso' => 'AE', 'city' => 'Abu Dhabi', 'city_ar' => 'أبوظبي', 'en' => 'Abu Dhabi', 'ar' => 'أبوظبي', 'featured' => true],
        ['slug' => 'istanbul', 'iso' => 'TR', 'city' => 'Istanbul', 'city_ar' => 'إسطنبول', 'en' => 'Istanbul', 'ar' => 'إسطنبول', 'featured' => true],
        ['slug' => 'cappadocia', 'iso' => 'TR', 'city' => 'Cappadocia', 'city_ar' => 'كابادوكيا', 'en' => 'Cappadocia', 'ar' => 'كابادوكيا', 'featured' => false],
        ['slug' => 'cairo', 'iso' => 'EG', 'city' => 'Cairo', 'city_ar' => 'القاهرة', 'en' => 'Cairo', 'ar' => 'القاهرة', 'featured' => true],
        ['slug' => 'luxor', 'iso' => 'EG', 'city' => 'Luxor', 'city_ar' => 'الأقصر', 'en' => 'Luxor', 'ar' => 'الأقصر', 'featured' => false],
        ['slug' => 'amman', 'iso' => 'JO', 'city' => 'Amman', 'city_ar' => 'عمّان', 'en' => 'Amman', 'ar' => 'عمّان', 'featured' => false],
        ['slug' => 'petra', 'iso' => 'JO', 'city' => 'Petra', 'city_ar' => 'البتراء', 'en' => 'Petra', 'ar' => 'البتراء', 'featured' => true],
        ['slug' => 'kuala-lumpur', 'iso' => 'MY', 'city' => 'Kuala Lumpur', 'city_ar' => 'كوالالمبور', 'en' => 'Kuala Lumpur', 'ar' => 'كوالالمبور', 'featured' => false],
        ['slug' => 'bali', 'iso' => 'ID', 'city' => 'Bali', 'city_ar' => 'بالي', 'en' => 'Bali', 'ar' => 'بالي', 'featured' => true],
        ['slug' => 'bangkok', 'iso' => 'TH', 'city' => 'Bangkok', 'city_ar' => 'بانكوك', 'en' => 'Bangkok', 'ar' => 'بانكوك', 'featured' => true],
        ['slug' => 'phuket', 'iso' => 'TH', 'city' => 'Phuket', 'city_ar' => 'بوكيت', 'en' => 'Phuket', 'ar' => 'بوكيت', 'featured' => false],
        ['slug' => 'tbilisi', 'iso' => 'GE', 'city' => 'Tbilisi', 'city_ar' => 'تبليسي', 'en' => 'Tbilisi', 'ar' => 'تبليسي', 'featured' => false],
        ['slug' => 'paris', 'iso' => 'FR', 'city' => 'Paris', 'city_ar' => 'باريس', 'en' => 'Paris', 'ar' => 'باريس', 'featured' => true],
        ['slug' => 'rome', 'iso' => 'IT', 'city' => 'Rome', 'city_ar' => 'روما', 'en' => 'Rome', 'ar' => 'روما', 'featured' => false],
        ['slug' => 'zurich', 'iso' => 'CH', 'city' => 'Zurich', 'city_ar' => 'زيورخ', 'en' => 'Zurich', 'ar' => 'زيورخ', 'featured' => false],
        ['slug' => 'muscat', 'iso' => 'OM', 'city' => 'Muscat', 'city_ar' => 'مسقط', 'en' => 'Muscat', 'ar' => 'مسقط', 'featured' => false],
        ['slug' => 'marrakech', 'iso' => 'MA', 'city' => 'Marrakech', 'city_ar' => 'مراكش', 'en' => 'Marrakech', 'ar' => 'مراكش', 'featured' => false],
    ];

    private const PACKAGE_STYLES = [
        ['en' => 'Heritage', 'ar' => 'التراث'],
        ['en' => 'Coast', 'ar' => 'الساحل'],
        ['en' => 'Culture', 'ar' => 'الثقافة'],
        ['en' => 'Premium', 'ar' => 'المميز'],
        ['en' => 'Nature', 'ar' => 'الطبيعة'],
        ['en' => 'Short Break', 'ar' => 'الإجازة القصيرة'],
    ];

    public function run(): void
    {
        $this->ensureCoreLookups();
        $this->seedCountriesAndDestinations();
        $this->seedPackages();
        $this->seedHotels();
        $this->seedFlightRoutes();
        $this->seedCoupons();
        $this->seedServices();
        $this->seedPosts();
        $this->seedTestimonials();
        $this->enableDemoSetting();
        $this->removeStaleDemoMedia();
    }

    /**
     * After all demo rows point at curated manifest media, drop any leftover
     * placeholder media rows (pkg-*, hotel-*, route-*, post-* and the other
     * built-in keys) from earlier seeding runs. Only unreferenced rows are
     * removed, so operational uploads are never touched.
     */
    private function removeStaleDemoMedia(): void
    {
        $manifestPaths = [];
        $config = config('madar_images');

        if (is_array($config)) {
            $walk = function ($node) use (&$walk, &$manifestPaths): void {
                foreach ($node as $value) {
                    if (is_array($value) && (isset($value['path']) || isset($value['base_path']))) {
                        $path = trim((string) ($value['base_path'] ?? $value['path']), '/');
                        if ($path !== '') {
                            $manifestPaths[$path] = true;
                        }
                    } elseif (is_array($value)) {
                        $walk($value);
                    } elseif (is_string($value) && str_starts_with($value, 'images/')) {
                        $manifestPaths[trim($value, '/')] = true;
                    }
                }
            };
            $walk($config);
        }

        if ($manifestPaths === []) {
            return;
        }

        $staleIds = Media::all()
            ->filter(static fn (Media $media): bool => ! isset($manifestPaths[$media->path]))
            ->pluck('id')
            ->map(static fn ($id): int => (int) $id)
            ->all();

        if ($staleIds === []) {
            return;
        }

        $references = [
            'blog_posts' => 'cover_media_id',
            'destinations' => 'cover_media_id',
            'hotel_confirmations' => 'voucher_media_id',
            'hotel_profiles' => 'cover_media_id',
            'package_media' => 'media_id',
            'payment_evidence' => 'media_id',
            'service_order_documents' => 'media_id',
            'testimonials' => 'media_id',
        ];

        $referencedIds = [];
        foreach ($references as $table => $column) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
                continue;
            }

            foreach (DB::table($table)->whereIn($column, $staleIds)->pluck($column) as $id) {
                $referencedIds[(int) $id] = true;
            }
        }

        $deletable = array_values(array_diff($staleIds, array_map('intval', array_keys($referencedIds))));
        if ($deletable !== []) {
            Media::whereIn('id', $deletable)->delete();
        }
    }

    private function ensureCoreLookups(): void
    {
        foreach ([
            ['code' => 'YER', 'name' => 'Yemeni Rial', 'name_ar' => 'ريال يمني', 'symbol' => '﷼', 'decimal_places' => 2],
            ['code' => 'USD', 'name' => 'US Dollar', 'name_ar' => 'دولار أمريكي', 'symbol' => '$', 'decimal_places' => 2],
            ['code' => 'SAR', 'name' => 'Saudi Riyal', 'name_ar' => 'ريال سعودي', 'symbol' => '﷼', 'decimal_places' => 2],
        ] as $currency) {
            $this->currencies[$currency['code']] = Currency::firstOrCreate(['code' => $currency['code']], $currency)->id;
        }

        foreach ([
            'package' => ['Tour package', 'برنامج سياحي'],
            'flight' => ['Flight', 'طيران'],
            'hotel' => ['Hotel', 'فندق'],
            'visa' => ['Visa', 'تأشيرة'],
            'transport' => ['Transport', 'نقل بري'],
            'insurance' => ['Insurance', 'تأمين'],
            'tour' => ['Local tour', 'جولة محلية'],
        ] as $code => [$name, $nameAr]) {
            ServiceType::firstOrCreate(['code' => $code], [
                'name' => $name,
                'name_ar' => $nameAr,
                'is_active' => true,
            ]);
        }
    }

    private function seedCountriesAndDestinations(): void
    {
        foreach (self::COUNTRIES as $iso => [$name, $nameAr, $continent]) {
            $this->countries[$iso] = Country::firstOrCreate(['iso2' => $iso], [
                'name' => $name,
                'name_ar' => $nameAr,
                'continent' => $continent,
                'is_active' => true,
            ]);
        }

        foreach (self::PLACES as $index => $place) {
            $country = $this->countries[$place['iso']];
            $city = City::firstOrCreate([
                'country_id' => $country->id,
                'name' => $place['city'],
            ], [
                'name_ar' => $place['city_ar'],
                'is_active' => true,
            ]);

            $imageKey = $this->imageKey('destinations', $index, 'destinations.'.$place['slug']);
            $destination = Destination::updateOrCreate(['slug' => $place['slug']], [
                'city_id' => $city->id,
                'status' => 'published',
                'cover_media_id' => $this->mediaId($imageKey),
                'sort_order' => $index + 1,
                'is_featured' => (bool) $place['featured'],
            ]);

            DestinationTranslation::updateOrCreate([
                'destination_id' => $destination->id,
                'locale' => 'ar',
            ], [
                'title' => $place['ar'],
                'summary' => 'وجهة '.$place['ar'].' في '.$place['city_ar'].'، '.$country->name_ar.'. محتوى تجريبي للعرض فقط.',
                'body' => '<p>التعريف بـ'.$place['ar'].' في '.$place['city_ar'].' ضمن دليل مَدار التجريبي. المواعيد والأسعار المعروضة أمثلة توضيحية وليست توفراً حياً؛ تُصدر التفاصيل النهائية في عرض سعر رسمي من الشركة.</p>',
                'best_time' => 'الربيع والخريف — أفضل الأوقات لزيارة '.$place['city_ar'],
                'seo_title' => $place['ar'].' | مَدار',
                'seo_description' => 'تعرف على '.$place['ar'].' في '.$place['city_ar'].' عبر دليل مَدار التجريبي.',
            ]);

            DestinationTranslation::updateOrCreate([
                'destination_id' => $destination->id,
                'locale' => 'en',
            ], [
                'title' => $place['en'],
                'summary' => $place['en'].' in '.$place['city'].', '.$country->name.'. Demo content for preview only.',
                'body' => '<p>An introductory guide to '.$place['en'].' in '.$place['city'].' as part of the MADAR demo catalogue. Dates and prices shown here are illustrative and are not live availability; final details are issued in an official quote.</p>',
                'best_time' => 'Spring and autumn are the recommended seasons for '.$place['city'],
                'seo_title' => $place['en'].' | MADAR',
                'seo_description' => 'Discover '.$place['en'].' in '.$place['city'].' in the MADAR demo guide.',
            ]);

            $this->destinations[] = [
                'model' => $destination,
                'country' => $country,
                'city' => $city,
                'place' => $place,
            ];
        }
    }

    private function seedPackages(): void
    {
        foreach (range(0, 29) as $index) {
            $place = $this->destinations[$index % count($this->destinations)];
            $style = self::PACKAGE_STYLES[$index % count(self::PACKAGE_STYLES)];
            $code = match ($index) {
                0 => 'LOCAL-SANA-01',
                1 => 'LOCAL-ADEN-01',
                default => 'MDR-PKG-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
            };

            $titleEn = $place['place']['city'].' '.$style['en'].' Experience';
            $titleAr = $style['ar'].' '.$place['place']['city_ar'];
            $slugBase = 'demo-'.$place['place']['slug'].'-tour-'.($index + 1);
            $days = 2 + ($index % 3);
            $priceUsd = 450 + ($index * 205);
            $priceYer = $priceUsd * 250;
            $capacity = 8 + (($index % 5) * 4);

            $package = TravelPackage::updateOrCreate(['code' => $code], [
                'destination_id' => $place['model']->id,
                'status' => 'published',
                'duration_days' => $days,
                'duration_nights' => $days - 1,
                'service_type' => 'package',
                'meeting_point' => 'To be confirmed in the official quote',
                'is_featured' => $index < 6,
            ]);

            PackageTranslation::updateOrCreate([
                'package_id' => $package->id,
                'locale' => 'ar',
            ], [
                'title' => $titleAr,
                'slug' => $slugBase.'-ar',
                'summary' => 'برنامج تجريبي لمدة '.$days.' أيام في '.$place['place']['city_ar'].'. الأسعار والمواعيد أمثلة توضيحية.',
                'description' => '<p>يشمل البرنامج زيارات سياحية وخدمة مرافق محلية وفق الجدول التجريبي. التفاصيل النهائية والتأكيدات تُصدر من الشركة في عرض سعر رسمي.</p>',
                'seo_title' => $titleAr.' | مَدار',
                'seo_description' => 'برنامج '.$titleAr.' — محتوى تجريبي للعرض.',
            ]);

            PackageTranslation::updateOrCreate([
                'package_id' => $package->id,
                'locale' => 'en',
            ], [
                'title' => $titleEn,
                'slug' => $slugBase.'-en',
                'summary' => 'A '.$days.'-day demo programme in '.$place['place']['city'].'. Prices and dates are illustrative.',
                'description' => '<p>The programme includes guided visits and local support following the demo itinerary. Final details and confirmations are issued by the company in an official quote.</p>',
                'seo_title' => $titleEn.' | MADAR',
                'seo_description' => $titleEn.' — illustrative demo content.',
            ]);

            for ($day = 1; $day <= $days; $day++) {
                PackageItineraryDay::updateOrCreate([
                    'package_id' => $package->id,
                    'day_no' => $day,
                ], [
                    'title' => 'Day '.$day.': '.$place['place']['city'].' highlights',
                    'title_ar' => 'اليوم '.$day.': معالم '.$place['place']['city_ar'],
                    'description' => 'Demo itinerary stop '.$day.' in '.$place['place']['city'].'. The confirmed schedule is published with the official quote.',
                    'description_ar' => 'محطة تجريبية رقم '.$day.' في '.$place['place']['city_ar'].'. يُنشر الجدول المعتمد مع عرض السعر الرسمي.',
                    'meals' => $day === 1 ? 'Breakfast (demo)' : 'Breakfast, dinner (demo)',
                    'accommodation' => 'Demo hotel category — to be confirmed',
                ]);
            }

            foreach ([
                ['included', 'Local guide', 'مرافق محلي', 1],
                ['included', 'Airport transfer', 'نقل من المطار', 2],
                ['excluded', 'International flights', 'الرحلات الدولية', 1],
                ['excluded', 'Personal expenses', 'النفقات الشخصية', 2],
                ['highlight', 'Photo stop', 'محطة تصوير', 1],
            ] as [$type, $label, $labelAr, $sort]) {
                PackageFeature::updateOrCreate([
                    'package_id' => $package->id,
                    'feature_type' => $type,
                    'label' => $label,
                ], [
                    'label_ar' => $labelAr,
                    'description' => 'Demo feature — confirm inclusion in the official quote.',
                    'sort_order' => $sort,
                ]);
            }

            $mediaId = $this->mediaId($this->imageKey('packages', $index, 'packages.pkg-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)));
            if ($mediaId !== null) {
                // Retarget the existing cover in place. Older demo runs left
                // pkg-* cover rows behind, and firstOrCreate() would keep both
                // the stale and the curated row, so the browser picked a 404.
                $target = PackageMedia::where('package_id', $package->id)
                    ->where('media_id', $mediaId)
                    ->first();

                if ($target !== null) {
                    // A curated row already exists: keep it and drop every
                    // other cover, avoiding the (package_id, media_id) unique
                    // key when an old pkg-* cover is retargeted.
                    $target->update(['is_cover' => true, 'sort_order' => 0]);

                    PackageMedia::where('package_id', $package->id)
                        ->where('is_cover', true)
                        ->whereKeyNot($target->getKey())
                        ->delete();
                } else {
                    $covers = PackageMedia::where('package_id', $package->id)
                        ->where('is_cover', true)
                        ->orderBy('id')
                        ->get();

                    $cover = $covers->shift();
                    if ($cover === null) {
                        PackageMedia::create([
                            'package_id' => $package->id,
                            'media_id' => $mediaId,
                            'sort_order' => 0,
                            'is_cover' => true,
                        ]);
                    } else {
                        $cover->update(['media_id' => $mediaId, 'sort_order' => 0]);
                    }

                    foreach ($covers as $staleCover) {
                        $staleCover->delete();
                    }
                }
            }

            $departure = Departure::updateOrCreate(['code' => $code.'-D1'], [
                'package_id' => $package->id,
                'starts_at' => now()->addDays(21 + ($index * 2))->setTime(8, 0),
                'ends_at' => now()->addDays(21 + ($index * 2) + $days)->setTime(18, 0),
                'sales_cutoff_at' => now()->addDays(18 + ($index * 2)),
                'status' => 'scheduled',
                'sale_open' => true,
            ]);

            DepartureInventory::updateOrCreate([
                'departure_id' => $departure->id,
                'inventory_key' => 'default',
            ], [
                'total_capacity' => $capacity,
                'held_count' => 0,
                'confirmed_count' => 0,
            ]);

            foreach ([['USD', $priceUsd], ['YER', $priceYer]] as [$currencyCode, $price]) {
                DeparturePrice::updateOrCreate([
                    'departure_id' => $departure->id,
                    'currency_id' => $this->currencies[$currencyCode],
                    'passenger_type' => 'adult',
                ], [
                    'price' => $price,
                    'fees' => 0,
                    'is_active' => true,
                ]);
            }
        }
    }

    private function seedHotels(): void
    {
        $prefixes = [
            ['en' => 'Heritage', 'ar' => 'التراث'], ['en' => 'Palace', 'ar' => 'القصر'],
            ['en' => 'Grand', 'ar' => 'الجراند'], ['en' => 'Boutique', 'ar' => 'البوتيك'],
            ['en' => 'Sky', 'ar' => 'السماء'], ['en' => 'Royal', 'ar' => 'الملكي'],
            ['en' => 'Garden', 'ar' => 'الحديقة'], ['en' => 'Seaview', 'ar' => 'إطلالة البحر'],
            ['en' => 'City', 'ar' => 'المدينة'], ['en' => 'Noble', 'ar' => 'النبيل'],
        ];

        foreach (range(0, 24) as $index) {
            $place = $this->destinations[$index % count($this->destinations)];
            $prefix = $prefixes[$index % count($prefixes)];
            $nameEn = $prefix['en'].' '.$place['place']['city'].' Hotel';
            $nameAr = 'فندق '.$prefix['ar'].' '.$place['place']['city_ar'];
            $slug = 'demo-hotel-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
            $imageKey = $this->imageKey('hotels', $index, 'hotels.hotel-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT));
            $rating = 3 + ($index % 3);
            $priceFrom = 60 + ($index * 9);

            $profile = HotelProfile::updateOrCreate(['slug' => $slug], [
                'name' => $nameEn,
                'name_ar' => $nameAr,
                'city_id' => $place['city']->id,
                'country_id' => $place['country']->id,
                'cover_media_id' => $this->mediaId($imageKey),
                'currency_id' => $this->currencies['USD'],
                'rating' => $rating,
                'amenities' => array_slice(['wifi', 'breakfast', 'parking', 'pool', 'gym', 'airport_shuttle'], 0, 3 + ($index % 4)),
                'description' => 'Demo hotel profile in '.$place['place']['city'].'. Rates are illustrative snapshots, not live availability.',
                'description_ar' => 'ملف فندق تجريبي في '.$place['place']['city_ar'].'. الأسعار لقطات توضيحية وليست توفراً حياً.',
                'price_from' => $priceFrom,
                'status' => 'published',
                'sort_order' => $index + 1,
            ]);

            foreach (['ar' => $nameAr, 'en' => $nameEn] as $locale => $localizedName) {
                HotelProfileTranslation::updateOrCreate([
                    'hotel_profile_id' => $profile->id,
                    'locale' => $locale,
                ], [
                    'name' => $localizedName,
                    'slug' => $slug.'-'.$locale,
                    'summary' => $locale === 'ar'
                        ? 'فندق تجريبي في '.$place['place']['city_ar'].'، تقييم '.$rating.' نجوم.'
                        : 'Demo hotel in '.$place['place']['city'].' with a '.$rating.'-star illustrative rating.',
                    'body' => $locale === 'ar'
                        ? '<p>يقع هذا الفندق التجريبي في '.$place['place']['city_ar'].'. الأسعار والمرافق المعروضة أمثلة للواجهة فقط، ولا تمثل حجزاً أو تأكيد مورد.</p>'
                        : '<p>This demo property is located in '.$place['place']['city'].'. Displayed rates and amenities are UI examples only and do not represent a booking or supplier confirmation.</p>',
                ]);
            }

            $checkIn = Carbon::create(2027, 1, 1)->addDays($index)->toDateString();
            $checkOut = Carbon::create(2027, 1, 1)->addDays($index + 2)->toDateString();
            $searchRequest = HotelSearchRequest::firstOrCreate([
                'destination_id' => $place['model']->id,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'rooms_count' => 1,
            ], [
                'guest_mix' => ['adults' => 2, 'children' => 0],
                'status' => 'quoted',
            ]);

            // hotel_offers has no hotel_profile_id column, so this JSON guard
            // prevents duplicate demo offers when the seeder is re-run.
            $existingOfferId = HotelOffer::where('snapshot_redacted->demo', true)
                ->where('snapshot_redacted->hotel_profile_id', $profile->id)
                ->value('id');

            $offer = $existingOfferId ? HotelOffer::find($existingOfferId) : new HotelOffer();
            $offer->fill([
                'search_request_id' => $searchRequest->id,
                'supplier_id' => null,
                'property_name' => $nameEn,
                'room_type' => 'Standard double (demo)',
                'room_capacity' => 2,
                'currency_id' => $this->currencies['USD'],
                'total_price' => $priceFrom * 2,
                'cancellation_terms' => 'Demo snapshot only — no supplier terms apply.',
                'meal_plan' => 'Breakfast included (demo)',
                'queried_at' => now(),
                'expires_at' => now()->addDays(60),
                'snapshot_redacted' => [
                    'demo' => true,
                    'hotel_profile_id' => $profile->id,
                    'image_key' => $imageKey,
                    'source' => 'demo',
                    'source_label' => 'Demo — not a live hotel offer',
                    'property_name' => $nameEn,
                ],
                'status' => 'quoted',
            ])->save();
        }
    }

    private function seedFlightRoutes(): void
    {
        $routes = [
            ['SAH', "Sana'a", 'صنعاء', 'JED', 'Jeddah', 'جدة', 'Yemenia', 'IY640', 150],
            ['SAH', "Sana'a", 'صنعاء', 'DXB', 'Dubai', 'دبي', 'Emirates', 'EK771', 175],
            ['JED', 'Jeddah', 'جدة', 'DXB', 'Dubai', 'دبي', 'Emirates', 'EK802', 185],
            ['DXB', 'Dubai', 'دبي', 'IST', 'Istanbul', 'إسطنبول', 'Turkish Airlines', 'TK761', 250],
            ['IST', 'Istanbul', 'إسطنبول', 'CDG', 'Paris', 'باريس', 'Air France', 'AF1210', 230],
            ['IST', 'Istanbul', 'إسطنبول', 'FCO', 'Rome', 'روما', 'Turkish Airlines', 'TK1863', 235],
            ['DXB', 'Dubai', 'دبي', 'BKK', 'Bangkok', 'بانكوك', 'Emirates', 'EK384', 390],
            ['DXB', 'Dubai', 'دبي', 'KUL', 'Kuala Lumpur', 'كوالالمبور', 'Emirates', 'EK344', 440],
            ['DXB', 'Dubai', 'دبي', 'DPS', 'Bali', 'بالي', 'Emirates', 'EK398', 470],
            ['DOH', 'Doha', 'الدوحة', 'IST', 'Istanbul', 'إسطنبول', 'Qatar Airways', 'QR239', 260],
            ['DOH', 'Doha', 'الدوحة', 'ZRH', 'Zurich', 'زيورخ', 'Qatar Airways', 'QR97', 400],
            ['AMM', 'Amman', 'عمّان', 'CDG', 'Paris', 'باريس', 'Royal Jordanian', 'RJ119', 320],
            ['AMM', 'Amman', 'عمّان', 'FCO', 'Rome', 'روما', 'Royal Jordanian', 'RJ101', 310],
            ['CAI', 'Cairo', 'القاهرة', 'IST', 'Istanbul', 'إسطنبول', 'Turkish Airlines', 'TK691', 195],
            ['CAI', 'Cairo', 'القاهرة', 'DXB', 'Dubai', 'دبي', 'Emirates', 'EK922', 230],
            ['CMN', 'Casablanca', 'الدار البيضاء', 'CDG', 'Paris', 'باريس', 'Air France', 'AF1397', 205],
            ['MCT', 'Muscat', 'مسقط', 'DXB', 'Dubai', 'دبي', 'Oman Air', 'WX206', 100],
            ['TBS', 'Tbilisi', 'تبليسي', 'DXB', 'Dubai', 'دبي', 'Emirates', 'EK2207', 215],
            ['BKK', 'Bangkok', 'بانكوك', 'HKT', 'Phuket', 'بوكيت', 'Thai Airways', 'TG202', 85],
            ['KUL', 'Kuala Lumpur', 'كوالالمبور', 'DPS', 'Bali', 'بالي', 'Malaysia Airlines', 'MH714', 170],
        ];

        foreach ($routes as $index => [$origin, $originEn, $originAr, $destination, $destinationEn, $destinationAr, $carrier, $flightNo, $duration]) {
            $imageKey = $this->imageKey('routes', $index, 'routes.route-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT));

            $route = FlightRoute::updateOrCreate([
                'origin' => $origin,
                'destination' => $destination,
                'flight_no' => $flightNo,
            ], [
                'origin_en' => $originEn,
                'origin_ar' => $originAr,
                'destination_en' => $destinationEn,
                'destination_ar' => $destinationAr,
                'carrier' => $carrier,
                'duration_minutes' => $duration,
                'image_key' => $imageKey,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);

            $departureDate = Carbon::create(2027, 2, 1)->addDays($index)->toDateString();
            $searchRequest = FlightSearchRequest::firstOrCreate([
                'origin' => $origin,
                'destination' => $destination,
                'departure_date' => $departureDate,
            ], [
                'trip_type' => 'one_way',
                'passenger_mix' => ['adults' => 1, 'children' => 0, 'infants' => 0],
                'cabin' => 'economy',
                'status' => 'quoted',
            ]);

            $reference = 'DEMO-FO-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
            $offer = FlightOffer::updateOrCreate(['offer_reference' => $reference], [
                'search_request_id' => $searchRequest->id,
                'supplier_id' => null,
                'currency_id' => $this->currencies['USD'],
                'price' => 120 + ($index * 35),
                'taxes' => 25,
                'queried_at' => now(),
                'expires_at' => now()->addDays(60),
                'snapshot_redacted' => [
                    'demo' => true,
                    'source' => 'demo-route',
                    'source_label' => 'Demo — not a live flight offer',
                    'flight_route_id' => $route->id,
                    'image_key' => $imageKey,
                    'origin' => $origin,
                    'destination' => $destination,
                ],
                'status' => 'quoted',
            ]);

            $departsAt = Carbon::create(2027, 2, 1)->addDays($index)->setTime(9, 30);
            FlightSegment::updateOrCreate([
                'flight_offer_id' => $offer->id,
                'segment_no' => 1,
            ], [
                'carrier' => $carrier,
                'flight_no' => $flightNo,
                'origin' => $origin,
                'destination' => $destination,
                'departs_at' => $departsAt,
                'arrives_at' => (clone $departsAt)->addMinutes($duration),
                'timezone' => 'Asia/Aden',
                'cabin' => 'economy',
                'baggage' => '20 kg (demo)',
            ]);
        }
    }

    private function seedCoupons(): void
    {
        $coupons = [
            ['DEMO-TRAVEL-10', 'percent', 10, ['en' => '10% off demo tour packages', 'ar' => 'خصم 10٪ على البرامج التجريبية'], 'package'],
            ['DEMO-HOTEL-15', 'percent', 15, ['en' => '15% off demo hotel stays', 'ar' => 'خصم 15٪ على الإقامات التجريبية'], 'hotel'],
            ['DEMO-FLIGHT-20', 'fixed', 20, ['en' => 'USD 20 off demo flight fares', 'ar' => 'خصم 20 دولاراً على تذاكر الطيران التجريبية'], 'flight'],
            ['DEMO-VISA-25', 'fixed', 25, ['en' => 'USD 25 off demo visa service', 'ar' => 'خصم 25 دولاراً على خدمة التأشيرة التجريبية'], 'visa'],
            ['DEMO-FAMILY-12', 'percent', 12, ['en' => '12% demo family package saving', 'ar' => 'توفير 12٪ على البرامج العائلية التجريبية'], 'package'],
            ['DEMO-TRANSFER-08', 'percent', 8, ['en' => '8% off demo airport transfers', 'ar' => 'خصم 8٪ على النقل التجريبي من المطار'], 'transport'],
            ['DEMO-INSURE-30', 'fixed', 30, ['en' => 'USD 30 off demo travel insurance', 'ar' => 'خصم 30 دولاراً على التأمين التجريبي'], 'insurance'],
            ['DEMO-LAST-MINUTE', 'percent', 7, ['en' => '7% demo last-minute offer', 'ar' => 'عرض تجريبي بخصم 7٪ للحجز الأخير'], 'package'],
        ];

        foreach ($coupons as [$code, $type, $value, $label, $scope]) {
            Coupon::updateOrCreate(['code' => $code], [
                'discount_type' => $type,
                'value' => $value,
                'valid_from' => now()->subDay(),
                'valid_to' => now()->addYear(),
                'usage_limit' => 100,
                'scope' => [
                    'demo' => true,
                    'source' => 'DemoContentSeeder',
                    'label' => $label,
                    'applies_to' => [$scope],
                ],
                'is_active' => true,
            ]);
        }
    }

    private function seedServices(): void
    {
        $services = [
            ['Visa assistance', 'مساعدة تأشيرة', 'visa', 45, 'Passport copy and travel dates (demo requirements).'],
            ['Airport transfer', 'نقل من المطار', 'transport', 35, 'Flight details and arrival terminal (demo requirements).'],
            ['Travel insurance', 'تأمين السفر', 'insurance', 55, 'Travel dates and destination (demo requirements).'],
            ['Premium insurance plan', 'خطة تأمين مميزة', 'insurance', 120, 'Traveller age and destination (demo requirements).'],
            ['Intercity transport', 'نقل بين المدن', 'transport', 90, 'Pickup and drop-off cities (demo requirements).'],
            ['Desert safari tour', 'جولة سفاري الصحراء', 'tour', 150, 'Preferred date and group size (demo requirements).'],
            ['City highlights tour', 'جولة معالم المدينة', 'tour', 75, 'Preferred language and date (demo requirements).'],
            ['Umrah visa support', 'دعم تأشيرة العمرة', 'visa', 65, 'Passport and itinerary (demo requirements).'],
            ['Schengen visa support', 'دعم تأشيرة شنغن', 'visa', 180, 'Passport, photos and booking proof (demo requirements).'],
            ['Student travel insurance', 'تأمين الطلاب', 'insurance', 40, 'Student ID and destination (demo requirements).'],
            ['Private driver', 'سائق خاص', 'transport', 210, 'Hours and route (demo requirements).'],
            ['Food walking tour', 'جولة مشي للطعام', 'tour', 60, 'Dietary notes (demo requirements).'],
        ];

        foreach ($services as [$name, $nameAr, $type, $fee, $requirements]) {
            ServiceProduct::updateOrCreate(['name' => $name], [
                'service_type_id' => ServiceType::where('code', $type)->value('id'),
                'name_ar' => $nameAr,
                'description' => $name.' — demo service product. Fees are illustrative and confirmed in an official quote.',
                'description_ar' => $nameAr.' — خدمة تجريبية؛ الرسوم توضيحية وتُأكد في عرض سعر رسمي.',
                'status' => 'active',
                'default_fee' => $fee,
                'currency_id' => $this->currencies['USD'],
                'requirements' => ['demo' => true, 'notes' => $requirements],
            ]);
        }
    }

    private function seedPosts(): void
    {
        $posts = [
            ['how-to-read-a-quote', 'How to read a quote', 'كيف تقرأ عرض السعر؟', 'A simple guide to currency, validity and departure details in a quote.', 'دليل مبسط للعملة وصلاحية العرض وتفاصيل الموعد.'],
            ['first-trip-checklist', 'First trip checklist', 'قائمة تجهيز رحلتك الأولى', 'Documents, packing and timing tips for a first trip.', 'نصائح الوثائق والحقيبة والتوقيت للرحلة الأولى.'],
            ['choosing-a-destination', 'Choosing a destination', 'كيف تختار وجهتك؟', 'How to match season, budget and interests to a destination.', 'كيف تتناسب المواسم والميزانية والاهتمامات مع الوجهة.'],
            ['ramadan-travel-tips', 'Ramadan travel tips', 'نصائح السفر في رمضان', 'Planning meals, prayer time and visits during Ramadan.', 'تخطيط الوجبات وأوقات الصلاة والزيارات في رمضان.'],
            ['family-travel-planning', 'Family travel planning', 'تخطيط السفر العائلي', 'Keeping a family itinerary simple and flexible.', 'كيف تبقى البرامج العائلية بسيطة ومرنة.'],
            ['packing-for-the-coast', 'Packing for the coast', 'ما تحزمه للساحل', 'A light, practical packing list for coastal trips.', 'قائمة خفيفة وعملية لرحلات السواحل.'],
            ['city-break-guide', 'City break guide', 'دليل الإجازة القصيرة', 'Making the most of a two or three day city break.', 'الاستفادة القصوى من إجازة مدينة لمدة يومين أو ثلاثة.'],
            ['understanding-hotel-ratings', 'Understanding hotel ratings', 'فهم تقييمات الفنادق', 'What star ratings and guest reviews usually mean.', 'ماذا تعني النجوم وآراء النزلاء عادةً.'],
            ['visa-documents-basics', 'Visa documents basics', 'أساسيات وثائق التأشيرة', 'Common document types requested for visa applications.', 'أنواع المستندات الشائعة المطلوبة لطلبات التأشيرة.'],
            ['travel-insurance-explained', 'Travel insurance explained', 'شرح تأمين السفر', 'A plain-language overview of travel insurance cover.', 'شرح مبسط لتغطية تأمين السفر.'],
            ['food-travel-etiquette', 'Food travel etiquette', 'آداب الطعام أثناء السفر', 'Respectful dining habits when visiting new places.', 'عادات تناول الطعام باحترام عند زيارة أماكن جديدة.'],
            ['slow-travel-benefits', 'Benefits of slow travel', 'مزايا السفر الهادئ', 'Why longer stays can make a trip more rewarding.', 'لماذا تجعل الإقامات الطويلة الرحلة أكثر متعة.'],
        ];

        foreach ($posts as $index => [$slugBase, $titleEn, $titleAr, $excerptEn, $excerptAr]) {
            $arSlug = $slugBase.'-ar';
            $enSlug = $slugBase.'-en';
            $existingId = BlogPostTranslation::whereIn('slug', [$arSlug, $enSlug])->value('post_id');
            $post = $existingId ? BlogPost::find($existingId) : null;
            $post ??= new BlogPost();

            $imageKey = $this->imageKey('posts', $index, 'posts.post-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT));
            $post->fill([
                'status' => 'published',
                'published_at' => Carbon::create(2026, 11, 18)->subDays($index * 3)->setTime(9, 0),
                'cover_media_id' => $this->mediaId($imageKey),
            ])->save();

            BlogPostTranslation::updateOrCreate([
                'post_id' => $post->id,
                'locale' => 'ar',
            ], [
                'title' => $titleAr,
                'slug' => $arSlug,
                'excerpt' => $excerptAr.' محتوى تجريبي للعرض.',
                'body' => '<p>'.$excerptAr.'</p><p>هذا المقال تجريبي بالكامل؛ لا يمثل نصيحة قانونية أو مالية أو تأكيد حجز. راجع دائماً المعلومات الرسمية قبل السفر.</p>',
                'seo_title' => $titleAr.' | مَدار',
                'seo_description' => $excerptAr,
            ]);

            BlogPostTranslation::updateOrCreate([
                'post_id' => $post->id,
                'locale' => 'en',
            ], [
                'title' => $titleEn,
                'slug' => $enSlug,
                'excerpt' => $excerptEn.' Demo content for preview.',
                'body' => '<p>'.$excerptEn.'</p><p>This article is entirely demo content; it is not legal, financial or booking advice. Always check official information before travelling.</p>',
                'seo_title' => $titleEn.' | MADAR',
                'seo_description' => $excerptEn,
            ]);
        }
    }

    private function seedTestimonials(): void
    {
        $testimonials = [
            ['Layla Hassan', 'ليلى حسن', 'Trip planner', 'منسقة رحلات', 'The demo itinerary was clear and easy to follow.', 'كان البرنامج التجريبي واضحاً وسهل المتابعة.'],
            ['Ahmed Nasser', 'أحمد ناصر', 'Frequent traveller', 'مسافر دائم', 'I liked that demo prices were clearly labelled.', 'أعجبتني التسمية الواضحة للأسعار التجريبية.'],
            ['Sarah Ali', 'سارة علي', 'Family traveller', 'مسافرة مع العائلة', 'The family programme looked well paced.', 'بدا البرنامج العائلي متوازناً من حيث الوقت.'],
            ['Omar Saleh', 'عمر صالح', 'Business traveller', 'مسافر عمل', 'The service list helped me compare options quickly.', 'ساعدتني قائمة الخدمات في المقارنة بسرعة.'],
            ['Fatima Mohammed', 'فاطمة محمد', 'First-time traveller', 'مسافرة لأول مرة', 'The guide explained the steps in simple language.', 'شرح الدليل الخطوات بلغة بسيطة.'],
            ['Khalid Ahmed', 'خالد أحمد', 'Tour enthusiast', 'مهتم بالجولات', 'Responsive demo cards made browsing pleasant.', 'جعلت البطاقات المتجاوبة التصفح ممتعاً.'],
            ['Nadia Youssef', 'نادية يوسف', 'Culture traveller', 'مسافرة ثقافية', 'The destination notes were useful and honest.', ' كانت ملاحظات الوجهات مفيدة وصادقة.'],
            ['Yousef Ibrahim', 'يوسف إبراهيم', 'Student', 'طالب', 'I could compare departure prices in two currencies.', 'استطعت مقارنة أسعار المواعد بعملتين.'],
            ['Mona Abdullah', 'منى عبد الله', 'Solo traveller', 'مسافرة منفردة', 'The demo hotel profiles gave a good first impression.', 'أعطت ملفات الفنادق التجريبية انطباعاً جيداً.'],
            ['Hassan Mahmoud', 'حسن محمود', 'Group organiser', 'منظم مجموعات', 'The package features were easy to scan.', 'كانت مزايا البرامج سهلة القراءة.'],
            ['Rania Sharif', 'رانية شريف', 'Visa applicant', 'مقدمة طلب تأشيرة', 'The service descriptions answered my basic questions.', 'أجابت أوصاف الخدمات عن أسئلتي الأساسية.'],
            ['Tareq Zayed', 'طارق زايد', 'Returning customer', 'عميل عائد', 'Clear demo labelling builds trust in the interface.', 'التسمية الواضحة للعرض التجريبي تبني الثقة في الواجهة.'],
        ];

        foreach ($testimonials as $index => [$nameEn, $nameAr, $roleEn, $roleAr, $quoteEn, $quoteAr]) {
            // Testimonials deliberately do not consume the post group's unique
            // key allocation; their avatars are optional and may repeat.
            $postKeys = madar_image_group_keys('posts');
            if ($postKeys === []) {
                $postKeys = ['posts.post-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)];
            }
            $mediaKey = $postKeys[$index % count($postKeys)];
            $mediaId = $index % 3 === 0 ? $this->mediaId($mediaKey) : null;

            $testimonial = Testimonial::firstOrCreate(['sort_order' => $index + 1], [
                'customer_id' => null,
                'media_id' => $mediaId,
                'rating' => 4 + ($index % 2),
                'status' => 'published',
            ]);

            $testimonial->update(['media_id' => $mediaId, 'rating' => 4 + ($index % 2), 'status' => 'published']);

            TestimonialTranslation::updateOrCreate([
                'testimonial_id' => $testimonial->id,
                'locale' => 'ar',
            ], [
                'name' => $nameAr,
                'role' => $roleAr,
                'quote' => $quoteAr.' هذا الرأي تجريبي للواجهة فقط.',
            ]);

            TestimonialTranslation::updateOrCreate([
                'testimonial_id' => $testimonial->id,
                'locale' => 'en',
            ], [
                'name' => $nameEn,
                'role' => $roleEn,
                'quote' => $quoteEn.' This is a demo testimonial for UI preview only.',
            ]);
        }
    }

    private function enableDemoSetting(): void
    {
        if (! class_exists(SystemSetting::class)) {
            return;
        }

        SystemSetting::updateOrCreate(['key' => 'demo_content_enabled'], [
            'value' => '1',
            'group' => 'demo',
            'is_encrypted' => false,
        ]);

        Cache::forget('madar.setting.demo_content_enabled');
    }

    private function imageKey(string $group, int $index, string $fallback): string
    {
        $keys = madar_image_group_keys($group);
        if ($keys === []) {
            return $fallback;
        }

        $used = $this->usedImageKeys[$group] ?? [];
        $isFree = static fn (string $key): bool => ! isset($used[$key]);

        // Prefer a semantically matching manifest key (e.g. destination-dubai)
        // but never reuse a key already assigned inside this group.
        $needle = $group === 'destinations'
            ? (string) \Illuminate\Support\Str::before(\Illuminate\Support\Str::after($fallback, $group.'.'), '-')
            : '';
        if ($needle !== '') {
            foreach ($keys as $key) {
                if ($isFree($key) && str_contains(strtolower($key), strtolower($needle))) {
                    return $this->reserveImageKey($group, $key);
                }
            }
        }

        $total = count($keys);
        for ($offset = 0; $offset < $total; $offset++) {
            $candidate = $keys[($index + $offset) % $total];
            if ($isFree($candidate)) {
                return $this->reserveImageKey($group, $candidate);
            }
        }

        // More items than manifest keys (30 packages / 10 keys, 25 hotels /
        // 15 keys, 20 routes / 6 keys): reuse curated keys rather than
        // reverting to built-in paths whose files do not exist on disk.
        return $keys[$index % $total];
    }

    private function reserveImageKey(string $group, string $key): string
    {
        $this->usedImageKeys[$group][$key] = true;

        return $key;
    }

    private function mediaId(?string $key): ?int
    {
        if ($key === null || $key === '') {
            return null;
        }

        $path = madar_image_base_path($key);
        if ($path === '') {
            return null;
        }

        $id = Media::where('path', $path)->value('id');

        return $id === null ? null : (int) $id;
    }
}
