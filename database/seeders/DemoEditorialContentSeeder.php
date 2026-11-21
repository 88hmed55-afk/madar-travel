<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\DestinationTranslation;
use App\Models\HotelProfile;
use App\Models\HotelProfileTranslation;
use App\Models\Media;
use App\Models\PackageTranslation;
use App\Models\TravelPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/**
 * Local-only editorial enrichment for the existing MADAR demo catalogue.
 *
 * This seeder intentionally updates translation text and destination covers
 * only. It never deletes media, creates bookings, changes prices, dates,
 * statuses, currencies or availability, and it never runs automatically.
 *
 * Usage (local database only):
 *   php artisan db:seed --class=DemoEditorialContentSeeder
 */
final class DemoEditorialContentSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            throw new RuntimeException('DemoEditorialContentSeeder may only run in the local environment.');
        }

        $required = [
            'destinations', 'destination_translations', 'travel_packages',
            'package_translations', 'hotel_profiles', 'hotel_profile_translations', 'media',
        ];
        foreach ($required as $table) {
            if (! Schema::hasTable($table)) {
                throw new RuntimeException('Missing required table: '.$table);
            }
        }

        $destinationsUpdated = 0;
        $coversUpdated = 0;

        foreach (self::DESTINATIONS as $slug => $entry) {
            $destination = Destination::where('slug', $slug)->first();
            if ($destination === null) {
                continue;
            }

            $bodyEn = $entry['body_en'].'<p>Illustrative demo content for interface review. Supplier terms and final travel details are issued in a written quote.</p>';
            $bodyAr = $entry['body_ar'].'<p>محتوى تجريبي لمراجعة الواجهة. تُصدر الشروط النهائية والتفاصيل في عرض سعر كتابي.</p>';

            foreach ([
                'ar' => [
                    'summary' => $entry['summary_ar'],
                    'body' => $bodyAr,
                    'best_time' => $entry['best_ar'],
                ],
                'en' => [
                    'summary' => $entry['summary_en'],
                    'body' => $bodyEn,
                    'best_time' => $entry['best_en'],
                ],
            ] as $locale => $fields) {
                DestinationTranslation::updateOrCreate([
                    'destination_id' => $destination->id,
                    'locale' => $locale,
                ], $fields);
            }

            $imageSet = madar_destination_image_set($slug);
            $coverPath = $imageSet[0] ?? '';
            $mediaId = $coverPath !== ''
                ? Media::where('path', madar_image_base_path($coverPath))->value('id')
                : null;

            if ($mediaId !== null && (int) $destination->cover_media_id !== (int) $mediaId) {
                $destination->update(['cover_media_id' => (int) $mediaId]);
                $coversUpdated++;
            }

            $destinationsUpdated++;
        }

        $packagesUpdated = 0;
        TravelPackage::whereIn('status', ['published', 'draft'])
            ->whereHas('destination')
            ->with('destination')
            ->chunkById(100, function ($packages) use (&$packagesUpdated) {
                foreach ($packages as $package) {
                    $code = (string) $package->code;
                    if (! str_starts_with($code, 'MDR-PKG-') && ! str_starts_with($code, 'LOCAL-')) {
                        continue;
                    }

                    $slug = (string) $package->destination?->slug;
                    $entry = self::DESTINATIONS[$slug] ?? null;
                    if ($entry === null) {
                        continue;
                    }

                    $days = max(1, (int) $package->duration_days);
                    $summaryAr = 'برنامج تجريبي لمدة '.$days.' أيام في '.$entry['city_ar'].'، يركّز على '.$entry['note_ar'].'. المواعيد والأسعار أمثلة توضيحية.';
                    $summaryEn = 'A '.$days.'-day demo programme in '.$entry['city_en'].', focused on '.$entry['note_en'].'. Dates and prices are illustrative.';
                    $descriptionAr = '<p>يقدّم هذا البرنامج التجريبي تصوّراً عن وتيرة اليوم في '.$entry['city_ar'].'، مع مجال للتنقّل بين '.$entry['note_ar'].' والاستمتاع بوقت كافٍ في كل محطة.</p><p>البرنامج الموضّح هنا للعرض فقط؛ يُعتمد الجدول النهائي والمرافق والتكاليف في عرض سعر كتابي بعد مراجعة الطلب.</p>';
                    $descriptionEn = '<p>This demo programme shows a possible pace for '.$entry['city_en'].', balancing '.$entry['note_en'].' with unhurried time at each stop.</p><p>The itinerary shown here is for preview only. The confirmed schedule, inclusions and costs are issued in a written quote after review.</p>';

                    foreach ([
                        'ar' => ['summary' => $summaryAr, 'description' => $descriptionAr],
                        'en' => ['summary' => $summaryEn, 'description' => $descriptionEn],
                    ] as $locale => $fields) {
                        PackageTranslation::updateOrCreate([
                            'package_id' => $package->id,
                            'locale' => $locale,
                        ], $fields);
                    }

                    $packagesUpdated++;
                }
            });

        $hotelsUpdated = 0;
        HotelProfile::where('slug', 'like', 'demo-hotel-%')
            ->with('city')
            ->chunkById(100, function ($hotels) use (&$hotelsUpdated) {
                foreach ($hotels as $hotel) {
                    $city = $hotel->city;
                    $entry = null;
                    if ($city !== null) {
                        foreach (self::DESTINATIONS as $candidate) {
                            if ($candidate['city_en'] === $city->name || $candidate['city_ar'] === $city->name_ar) {
                                $entry = $candidate;
                                break;
                            }
                        }
                    }
                    if ($entry === null) {
                        continue;
                    }

                    $summaryAr = 'ملف إقامة تجريبي في '.$entry['city_ar'].'، يستوحي أجواء '.$entry['note_ar'].'. المرافق والأسعار أمثلة للواجهة فقط.';
                    $summaryEn = 'A demo stay profile in '.$entry['city_en'].', inspired by '.$entry['note_en'].'. Amenities and rates are interface examples only.';
                    $bodyAr = '<p>يُستخدم هذا الملف التجريبي لتوضيح كيف نعرض الإقامة في '.$entry['city_ar'].'، وما يضيفه المكان إلى تجربة الرحلة. الصورة والمرافق المعروضة تمثيلية، ولا تعني توفر غرفة أو تأكيد حجز.</p>';
                    $bodyEn = '<p>This demo profile shows how a stay in '.$entry['city_en'].' could be presented and how its surroundings shape the journey. Imagery and amenities are illustrative and do not mean room availability or a confirmed reservation.</p>';

                    foreach ([
                        'ar' => ['summary' => $summaryAr, 'body' => $bodyAr],
                        'en' => ['summary' => $summaryEn, 'body' => $bodyEn],
                    ] as $locale => $fields) {
                        HotelProfileTranslation::updateOrCreate([
                            'hotel_profile_id' => $hotel->id,
                            'locale' => $locale,
                        ], $fields);
                    }

                    $hotelsUpdated++;
                }
            });

        $this->command?->info(sprintf(
            'MADAR editorial demo copy: destinations=%d covers=%d packages=%d hotels=%d',
            $destinationsUpdated,
            $coversUpdated,
            $packagesUpdated,
            $hotelsUpdated
        ));
    }

    /**
     * slug => bilingual, place-specific editorial copy for the existing demo rows.
     */
    private const DESTINATIONS = [
        'sanaa-old-city' => [
            'city_en' => "Sana'a", 'city_ar' => 'صنعاء',
            'summary_en' => 'An old city of layered stone, timber and elevated skylines, best explored slowly on foot.',
            'summary_ar' => 'مدينة قديمة تجمع الحجر والخشب وخطوط السقوف العالية، وتُكتشف أفضل ما تكون على مهلٍ وقدم.',
            'body_en' => '<p>The old quarter is known for its tall tower houses, decorated facades and covered markets. Morning walks reveal the texture of daily life before the streets grow busy.</p>',
            'body_ar' => '<p>تتميز الأحياء القديمة ببيوتها العملاقة وواجهاتها المزخرفة وأسواقها المغطاة. تكشف المشيّة الصباحية ملامح الحياة اليومية قبل أن تزداد حركة الشوارع.</p>',
            'best_en' => 'Spring and autumn; early morning is the calmest time for the old streets.',
            'best_ar' => 'الربيع والخريف، والصباح الباكر هو أهدأ الأوقات لشوارع المدينة القديمة.',
            'note_en' => 'tower houses and market lanes', 'note_ar' => 'البيوت العملاقة وأزقة الأسواق',
        ],
        'aden-coast' => [
            'city_en' => 'Aden', 'city_ar' => 'عدن',
            'summary_en' => 'A harbour city where volcanic ridgelines meet the water and a long maritime history remains visible.',
            'summary_ar' => 'مدينة مينائية تلتقي فيها المرتفعات البركانية بالماء، وتظهر آثار تاريخها البحري في تفاصيلها اليومية.',
            'body_en' => '<p>Aden rewards an unhurried itinerary: the waterfront, old districts and viewpoints give the city a strong sense of contrast between sea and stone.</p>',
            'body_ar' => '<p>تكافئ عدن البرنامج الهادئ؛ فالواجهة البحرية والأحياء القديمة والمطلات تمنح المدينة تبايناً واضحاً بين الماء والحجر.</p>',
            'best_en' => 'October to April usually offers more comfortable coastal weather.',
            'best_ar' => 'من أكتوبر إلى أبريل يكون الطقس الساحلي عادةً أكثر اعتدالاً.',
            'note_en' => 'harbour walks and coastal views', 'note_ar' => 'المشي على الميناء والإطلالات الساحلية',
        ],
        'shibam' => [
            'city_en' => 'Shibam', 'city_ar' => 'شبام',
            'summary_en' => 'A compact desert town celebrated for its dense mud-brick towers and remarkable vertical form.',
            'summary_ar' => 'مدينة صحراوية صغيرة تشتهر بأبراجها الطينية المتراصّة وشكلها الرأسي اللافت.',
            'body_en' => '<p>Its old town reads like a wall of towers from a distance, while inside the lanes the details of doors, plaster and shade become the experience.</p>',
            'body_ar' => '<p>تبدو المدينة القديمة من بعيد جداراً من الأبراج، بينما تبرز في الأزقة تفاصيل الأبواب والجص والظلّ إلى مقدمة التجربة.</p>',
            'best_en' => 'Cooler months from October to March; late afternoon light suits the tower views.',
            'best_ar' => 'الأشهر الأكثر اعتدالاً من أكتوبر إلى مارس، وضوء آخر النهار مناسب لمشهد الأبراج.',
            'note_en' => 'mud-brick towers and quiet lanes', 'note_ar' => 'الأبراج الطينية والأزقة الهادئة',
        ],
        'jeddah' => [
            'city_en' => 'Jeddah', 'city_ar' => 'جدة',
            'summary_en' => 'A Red Sea city of corniche walks, historic alleys and a strong contemporary arts scene.',
            'summary_ar' => 'مدينة على البحر الأحمر تجمع الكورنيش والأزقة التاريخية وحركة فنية معاصرة.',
            'body_en' => '<p>Jeddah pairs a walkable waterfront with old coral-stone districts, making it easy to balance city time with Red Sea views.</p>',
            'body_ar' => '<p>تجمع جدة بين كورنيش مناسب للمشي وأحياء قديمة مبنية بالمرجان، مما يسهل الجمع بين المدينة وإطلالات البحر الأحمر.</p>',
            'best_en' => 'October to April for cooler evenings; plan outdoor time around the midday heat.',
            'best_ar' => 'من أكتوبر إلى أبريل لأمسيات أكثر اعتدالاً، مع تجنّب حرارة منتصف النهار في الأنشطة الخارجية.',
            'note_en' => 'corniche evenings and historic alleys', 'note_ar' => 'أمسيات الكورنيش والأزقة التاريخية',
        ],
        'makkah' => [
            'city_en' => 'Makkah', 'city_ar' => 'مكة المكرمة',
            'summary_en' => 'The pilgrimage city, where the grand mosque and surrounding historic routes define the rhythm of a visit.',
            'summary_ar' => 'مدينة الحج، حيث يحدد المسجد الحرام والمسارات التاريخية المحيطة به إيقاع الزيارة.',
            'body_en' => '<p>A visit here is shaped by worship and respect for local customs. The areas around the Haram are best understood with a clear plan and realistic time for movement.</p>',
            'body_ar' => 'تتحدد الزيارة هنا بالعبادة واحترام العادات المحلية، وتُفهم المناطق المحيطة بالحرم أفضل مع خطة واضحة ووقت واقعي للتنقل.',
            'best_en' => 'Timing depends on the purpose of travel; cooler months are generally easier for walking.',
            'best_ar' => 'يرتبط التوقيت بالغرض من الرحلة، والأشهر الأكثر اعتدالاً أسهل عموماً للمشي.',
            'note_en' => 'the Haram and historic routes', 'note_ar' => 'الحرم والمسارات التاريخية',
        ],
        'madinah' => [
            'city_en' => 'Madinah', 'city_ar' => 'المدينة المنورة',
            'summary_en' => 'An oasis city of religious landmarks, quiet courtyards and early Islamic history.',
            'summary_ar' => 'مدينة الواحات المليئة بالمعالم الدينية والساحات الهادئة والتاريخ الإسلامي المبكر.',
            'body_en' => '<p>The Prophet mosque and surrounding heritage sites form the centre of a visit, with calm streets and green spaces adding to the atmosphere.</p>',
            'body_ar' => 'يشكّل المسجد النبوي والمواقع التراثية المحيطة محور الزيارة، وتضيف الشوارع الهادئة والمساحات الخضراء إلى أجواء المكان.',
            'best_en' => 'Cooler months are pleasant for walking; visit timing often follows pilgrimage plans.',
            'best_ar' => 'الأشهر الأكثر اعتدالاً مناسبة للمشي، وغالباً يتبع التوقيت خطط الزيارة والعمرة والحج.',
            'note_en' => 'the mosque district and oasis streets', 'note_ar' => 'منطقة المسجد وشوارع الواحة',
        ],
        'dubai' => [
            'city_en' => 'Dubai', 'city_ar' => 'دبي',
            'summary_en' => 'A city of deliberate contrasts: creek traditions, desert edges and a fast-changing skyline.',
            'summary_ar' => 'مدينة تجمع تباينات مدروسة: تقاليد الخور وأطراف الصحراء وأفقاً يتغير بسرعة.',
            'body_en' => '<p>Dubai works best when the itinerary leaves room for both old and new quarters. The creek, museums and waterfront districts reveal different sides of the city.</p>',
            'body_ar' => 'تظهر دبي أفضل ما يكون حين يترك البرنامج مجالاً للأحياء القديمة والجديدة معاً؛ فالخور والمتاحف والمناطق الواجهة البحرية تكشف وجوهاً مختلفة.',
            'best_en' => 'November to March is generally the most comfortable period for outdoor plans.',
            'best_ar' => 'من نوفمبر إلى مارس يُعدّ الفترة الأكثر راحة عموماً للأنشطة الخارجية.',
            'note_en' => 'creek heritage and skyline viewpoints', 'note_ar' => 'تراث الخور ومطلات الأفق',
        ],
        'abu-dhabi' => [
            'city_en' => 'Abu Dhabi', 'city_ar' => 'أبوظبي',
            'summary_en' => 'A calmer capital of cultural districts, grand mosques and long waterfront promenades.',
            'summary_ar' => 'عاصمة أكثر هدوءاً، تجمع المناطق الثقافية والمساجد الكبيرة والمماشي الطويلة على الواجهة البحرية.',
            'body_en' => '<p>The city rewards travellers who enjoy architecture and museums. Spaces between the major landmarks make the pace feel measured rather than rushed.</p>',
            'body_ar' => 'تناسب المدينة المسافرين الذين يحبون العمارة والمتاحف، وتجعل المسافات بين المعالم وتيرتها هادئة بلا استعجال.',
            'best_en' => 'November to March for milder outdoor conditions.',
            'best_ar' => 'من نوفمبر إلى مارس لظروف خارجية أكثر اعتدالاً.',
            'note_en' => 'cultural districts and waterfront walks', 'note_ar' => 'المناطق الثقافية والمماشي البحرية',
        ],
        'istanbul' => [
            'city_en' => 'Istanbul', 'city_ar' => 'إسطنبول',
            'summary_en' => 'A city shaped by two continents, with the Bosphorus linking palaces, neighbourhoods and ferry routes.',
            'summary_ar' => 'مدينة صاغتها قارتان، ويصل مضيق البوسفور بين القصور والأحياء ومسارات العبّارات.',
            'body_en' => '<p>Byzantine and Ottoman layers sit beside everyday neighbourhood life. A ferry ride is as much a part of the experience as the major monuments.</p>',
            'body_ar' => 'تجاور الطبقات البيزنطية والعثمانية الحياة اليومية في الأحياء، وتعد رحلة العبّارة جزءاً من التجربة بقدر أهمية المعالم الكبيرة.',
            'best_en' => 'April to May and September to October offer mild weather and longer days.',
            'best_ar' => 'من أبريل إلى مايو ومن سبتمبر إلى أكتوبر طقس معتدل وأيام أطول.',
            'note_en' => 'Bosphorus ferries and layered neighbourhoods', 'note_ar' => 'عبّارات البوسفور والأحياء متعددة الطبقات',
        ],
        'cappadocia' => [
            'city_en' => 'Cappadocia', 'city_ar' => 'كابادوكيا',
            'summary_en' => 'A highlands landscape of valleys, cave dwellings and soft stone shaped into shelter and legend.',
            'summary_ar' => 'إقليم مرتفع تملأه الوديان والمساكن الكهفية والحجر اللين الذي تحوّل إلى مأوى وحكاية.',
            'body_en' => '<p>The valleys are best seen at a gentle walking pace, with cave churches and rock-cut rooms revealing how people adapted to the terrain.</p>',
            'body_ar' => 'تُكتشف الوديان أفضل ما تكون بمشي هادئ، حيث تكشف الكنائس الكهفية والغرف المنحوتة كيف تكيّف الناس مع الطبيعة.',
            'best_en' => 'April to June and September to October are usually comfortable for valley walks.',
            'best_ar' => 'من أبريل إلى يونيو ومن سبتمبر إلى أكتوبر تكون الظروف مناسبة عادةً للمشي في الوديان.',
            'note_en' => 'valley walks and cave architecture', 'note_ar' => 'المشي في الوديان والعمارة الكهفية',
        ],
        'cairo' => [
            'city_en' => 'Cairo', 'city_ar' => 'القاهرة',
            'summary_en' => 'A vast capital where the Nile, medieval streets and ancient Egypt sit within one journey.',
            'summary_ar' => 'عاصمة واسعة يجمع النيل والشوارع القديمة ومصر الفرعونية داخل رحلة واحدة.',
            'body_en' => '<p>Islamic Cairo, Coptic landmarks and the Giza plateau each offer a different time layer. The city is best approached with focused days rather than a single long list.</p>',
            'body_ar' => 'تقدّم القاهرة الإسلامية والمعالم القبطية وهضبة الجيزة طبقات زمنية مختلفة، وتُكتشف أفضل بأيام مركّزة لا بقائمة طويلة واحدة.',
            'best_en' => 'October to April is generally more comfortable for extended sightseeing.',
            'best_ar' => 'من أكتوبر إلى أبريل تكون الأجواء أنسب عموماً للزيارات الطويلة.',
            'note_en' => 'historic quarters and Nile views', 'note_ar' => 'الأحياء التاريخية وإطلالات النيل',
        ],
        'luxor' => [
            'city_en' => 'Luxor', 'city_ar' => 'الأقصر',
            'summary_en' => 'An open-air museum on the Nile, with temples and tombs spread across the east and west banks.',
            'summary_ar' => 'متحف مفتوح على النيل، تنتشر فيه المعالم والمقابر على الضفتين الشرقية والغربية.',
            'body_en' => '<p>The scale of the temples is matched by the quiet of the valley tombs. Early starts and shaded breaks make the experience far more enjoyable.</p>',
            'body_ar' => 'يقابل عظم المعالم هدوء مقابر الوادي، وتجعل البداية المبكرة والاستراحات في الظل التجربة أكثر متعة.',
            'best_en' => 'October to April; mornings are especially suited to the west bank.',
            'best_ar' => 'من أكتوبر إلى أبريل، والصباح مناسب بشكل خاص للضفة الغربية.',
            'note_en' => 'Nile bank temples and valley tombs', 'note_ar' => 'معالم الضفاف ومقابر الوادي',
        ],
        'amman' => [
            'city_en' => 'Amman', 'city_ar' => 'عمّان',
            'summary_en' => 'A hillside capital of white stone, ancient seats of power and easy access to the wider region.',
            'summary_ar' => 'عاصمة جبلية من الحجر الأبيض، تجمع مواقع حكم قديمة وقرباً من وجهات المنطقة.',
            'body_en' => '<p>The citadel and Roman theatre anchor the old centre, while the newer districts give the city an easy contemporary rhythm.</p>',
            'body_ar' => 'تُمثّل القلعة والمسرح الروماني مركز المدينة القديم، بينما تمنح الأحياء الحديثة إيقاعاً معاصراً خفيفاً.',
            'best_en' => 'Spring and autumn are ideal for walking the hills and day trips.',
            'best_ar' => 'الربيع والخريف مثاليان للمشي بين التلال والقيام برحلات اليوم الواحد.',
            'note_en' => 'citadel views and hillside streets', 'note_ar' => 'مطلات القلعة وشوارع التلال',
        ],
        'petra' => [
            'city_en' => 'Petra', 'city_ar' => 'البتراء',
            'summary_en' => 'A Nabataean city carved into sandstone, reached through narrow canyon passages and open valleys.',
            'summary_ar' => 'مدينة نبطية منحوتة في الحجر الرملي، يُصل إليها عبر ممرات ضيقة ووديان مفتوحة.',
            'body_en' => '<p>The famous facade is only the beginning. Walking deeper reveals tombs, terraces and the engineering that made the city thrive.</p>',
            'body_ar' => 'الواجهة الشهيرة ليست إلا البداية؛ فالمشي أبعد يكشف المقابر والمدرجات وهندسة المدينة.',
            'best_en' => 'Spring and autumn offer gentler temperatures; early starts help with the long approach.',
            'best_ar' => 'الربيع والخريف بدرجات حرارة ألطف، والبداية المبكرة تساعد في قطع المسار الطويل.',
            'note_en' => 'sandstone passages and carved facades', 'note_ar' => 'الممرات الرملية والواجهات المنحوتة',
        ],
        'kuala-lumpur' => [
            'city_en' => 'Kuala Lumpur', 'city_ar' => 'كوالالمبور',
            'summary_en' => 'A green, humid capital where garden streets sit beside a dramatic modern skyline.',
            'summary_ar' => 'عاصمة خضراء رطبة تجمع الشوارع الحدائقية بأفق حديث لافت.',
            'body_en' => '<p>Food courts, markets and temple streets give the city its texture, while short trips reach hills and forest outside the centre.</p>',
            'body_ar' => 'تمنح مطاعم الطعام والأسواق وشوارع المعابد المدينة ملمسها الخاص، وتصل رحلات قصيرة إلى التلال والغابات خارج المركز.',
            'best_en' => 'Plan around short, changeable rain showers; evenings are often the easiest time to explore.',
            'best_ar' => 'خطّط مع هطول أمطار قصيرة ومتغيرة؛ وغالباً تكون المساءات أنسب وقت للاستكشاف.',
            'note_en' => 'food streets and garden districts', 'note_ar' => 'شوارع الطعام والمناطق الحدائقية',
        ],
        'bali' => [
            'city_en' => 'Bali', 'city_ar' => 'بالي',
            'summary_en' => 'An island of shoreline, rice terraces and temple ceremonies where each region has a distinct pace.',
            'summary_ar' => 'جزيرة تجمع الشواطئ والمدرجات والطقوس المعبدية، ولكل منطقة إيقاعها الخاص.',
            'body_en' => '<p>Morning light suits the terraces and temple roads, while late afternoons are better for the coast. Keeping the itinerary regional avoids long transfers.</p>',
            'body_ar' => 'يناسب ضوء الصباح المدرجات وطرق المعابد، وتكون أواخر النهار أفضل للساحل. وتجنّب التنقّل الطويل يجعل البرنامج أكثر راحة.',
            'best_en' => 'The drier season roughly from April to October is commonly preferred for outdoor plans.',
            'best_ar' => 'يُفضّل عادةً الموسم الأكثر جفافاً من أبريل إلى أكتوبر للأنشطة الخارجية.',
            'note_en' => 'rice terraces and temple roads', 'note_ar' => 'المدرجات وطرق المعابد',
        ],
        'bangkok' => [
            'city_en' => 'Bangkok', 'city_ar' => 'بانكوك',
            'summary_en' => 'A river city of gilded temples, markets and neighbourhood food, with constant movement above and below street level.',
            'summary_ar' => 'مدينة نهرية تجمع المعابد المذهّبة والأسواق والطعام الشعبي، بحركة لا تتوقف فوق مستوى الشارع وتحته.',
            'body_en' => '<p>Boats offer a different reading of the city, and a temple visit pairs naturally with a market walk. The heat makes early and late hours more rewarding.</p>',
            'body_ar' => 'تمنح القوارب قراءة مختلفة للمدينة، ويمكن الجمع بين زيارة المعبد والمشي في السوق. الحرارة تجعل الصباح والمساء أكثر مكافأة.',
            'best_en' => 'November to February is generally cooler and drier, though evenings work year-round.',
            'best_ar' => 'من نوفمبر إلى فبراير الجو عموماً أكثر برودة وجفافاً، وتبقى المساءات مناسبة على مدار العام.',
            'note_en' => 'river boats and temple markets', 'note_ar' => 'قوارب النهر وأسواق المعابد',
        ],
        'phuket' => [
            'city_en' => 'Phuket', 'city_ar' => 'بوكيت',
            'summary_en' => 'An island of sheltered bays, limestone formations and an old town with Chinese-Portuguese architecture.',
            'summary_ar' => 'جزيرة تجمع الخلجان المحمية والتكوينات الجيرية وبلدة قديمة بعمارة صينية-برتغالية.',
            'body_en' => '<p>Beach time and a walk through the old town make a balanced day. Boat plans should always stay flexible around sea conditions.</p>',
            'body_ar' => 'يجمع اليوم المتوازن بين وقت الشاطئ والمشي في البلدة القديمة، وتبقى خطط القوارب مرنة بحسب حالة البحر.',
            'best_en' => 'November to April is usually the drier coastal season.',
            'best_ar' => 'من نوفمبر إلى أبريل يُعدّ الموسم الساحلي الأكثر جفافاً عادةً.',
            'note_en' => 'bays, limestone and old town lanes', 'note_ar' => 'الخلجان والصخور الجيرية وأزقة البلدة القديمة',
        ],
        'tbilisi' => [
            'city_en' => 'Tbilisi', 'city_ar' => 'تبليسي',
            'summary_en' => 'A valley city of sulfur baths, timber balconies and hillside views shaped by many cultural layers.',
            'summary_ar' => 'مدينة وادٍ تجمع حمامات الكبريت والشرفات الخشبية ومطلات التلال متعددة الطبقات.',
            'body_en' => '<p>The old town is compact enough to explore on foot, with a cable car and ridge walks adding a wider view of the Caucasus setting.</p>',
            'body_ar' => 'البلدة القديمة صغيرة بما يكفي للمشي، وتضيف التلفريك ومسارات التلال رؤية أوسع لموقع المدينة في القوقاز.',
            'best_en' => 'May to October is pleasant for walking; spring brings green hills and autumn softer light.',
            'best_ar' => 'من مايو إلى أكتوبر مناسب للمشي؛ يحمل الربيع خضرة التلال ويمنح الخريف ضوءاً أهدأ.',
            'note_en' => 'old town balconies and sulfur baths', 'note_ar' => 'شرفات البلدة القديمة وحمامات الكبريت',
        ],
        'paris' => [
            'city_en' => 'Paris', 'city_ar' => 'باريس',
            'summary_en' => 'A city of boulevards, river bridges and neighbourhood cafes, best understood in unhurried walks.',
            'summary_ar' => 'مدينة الشوارع الواسعة والجسور فوق النهر ومقاهي الأحياء، وتُفهم أفضل بالمشي على مهل.',
            'body_en' => '<p>Museums and monuments are only part of the picture. Crossing a bridge, browsing a market or sitting in a square gives the city its scale.</p>',
            'body_ar' => 'المتاحف والمعالم جزء من الصورة فقط؛ فعبور جسر أو تصفح سوق أو الجلوس في ساحة يمنح المدينة حجمها الحقيقي.',
            'best_en' => 'April to June and September to October are classic choices for walking weather.',
            'best_ar' => 'من أبريل إلى يونيو ومن سبتمبر إلى أكتوبر خيارات كلاسيكية لطقس المشي.',
            'note_en' => 'river bridges and neighbourhood cafes', 'note_ar' => 'جسور النهر ومقاهي الأحياء',
        ],
        'rome' => [
            'city_en' => 'Rome', 'city_ar' => 'روما',
            'summary_en' => 'An ancient city still in daily use, where forums, piazzas and churches sit along ordinary walking routes.',
            'summary_ar' => 'مدينة قديمة ما زالت تنبض يومياً، تتجاور فيها المنتديات والساحات والكنائس مع مسارات المشي العادية.',
            'body_en' => '<p>Rome rewards slow movement between layers of history. A single neighbourhood can hold a morning of architecture, food and conversation.</p>',
            'body_ar' => 'تكافئ روما الحركة البطيئة بين طبقات التاريخ، ويمكن أن يجمع حيّ واحد صباحاً من العمارة والطعام والمحادثة.',
            'best_en' => 'April to June and September to October offer mild days for extensive walking.',
            'best_ar' => 'من أبريل إلى يونيو ومن سبتمبر إلى أكتوبر أيام معتدلة مناسبة للمشي الطويل.',
            'note_en' => 'piazzas, forums and neighbourhood food', 'note_ar' => 'الساحات والمنتديات وطعام الأحياء',
        ],
        'zurich' => [
            'city_en' => 'Zurich', 'city_ar' => 'زيورخ',
            'summary_en' => 'A lakeside city with a preserved old town and direct access to alpine day trips.',
            'summary_ar' => 'مدينة على البحيرة تجمع بلدة قديمة محفوظة وقرباً مباشراً من رحلات اليوم إلى جبال الألب.',
            'body_en' => '<p>The lake, old town and tram network make the city easy to enjoy without a tight schedule. Mountain plans depend on weather and transport conditions.</p>',
            'body_ar' => 'تجعل البحيرة والبلدة القديمة وشبكة الترام الاستمتاع بالمدينة سهلاً بلا جدول مزدحم، بينما تعتمد خطط الجبال على الطقس والمواصلات.',
            'best_en' => 'June to September for lake time; December to March for winter scenery.',
            'best_ar' => 'من يونيو إلى سبتمبر للاستمتاع بالبحيرة، ومن ديسمبر إلى مارس لمشاهد الشتاء.',
            'note_en' => 'lake promenades and alpine views', 'note_ar' => 'مماشي البحيرة ومطلات الألب',
        ],
        'muscat' => [
            'city_en' => 'Muscat', 'city_ar' => 'مسقط',
            'summary_en' => 'A coastal capital of forts, souqs and mountain-backed beaches with a distinctly measured rhythm.',
            'summary_ar' => 'عاصمة ساحلية تجمع القلاع والأسواق وشواطئ تحيط بها الجبال بإيقاع هادئ واضح.',
            'body_en' => '<p>Spaces are generous, so the city suits a slower itinerary. Forts, waterfront corniche and nearby wadis create varied days without constant crowding.</p>',
            'body_ar' => 'المساحات واسعة، ولذلك تناسب المدينة برنامجاً هادئاً؛ توفّر القلاع والكورنيش والوديان القريبة أياماً متنوعة بلا ازدحام مستمر.',
            'best_en' => 'October to April offers more comfortable temperatures for outdoor plans.',
            'best_ar' => 'من أكتوبر إلى أبريل درجات الحرارة أكثر راحة للأنشطة الخارجية.',
            'note_en' => 'forts, corniche and wadi landscapes', 'note_ar' => 'القلاع والكورنيش ومناظر الوديان',
        ],
        'marrakech' => [
            'city_en' => 'Marrakech', 'city_ar' => 'مراكش',
            'summary_en' => 'A walled medina of souqs, gardens and courtyards, with the Atlas Mountains within reach.',
            'summary_ar' => 'مدينة مسوّرة تجمع الأسواق والحدائق والساحات الداخلية، مع قرب جبال الأطلس.',
            'body_en' => '<p>The medina is best navigated with a rough plan and time to get pleasantly lost. Gardens and rooftop pauses balance the busy market streets.</p>',
            'body_ar' => 'تُستكشف المدينة القديمة بخطة تقريبية ومساحة للضياع الجميل، وتوازن الحدائق وفترات الاستراحة فوق الأسطح حركة الأسواق.',
            'best_en' => 'March to May and September to November are generally the most comfortable periods.',
            'best_ar' => 'من مارس إلى مايو ومن سبتمبر إلى نوفمبر الفترات الأكثر راحة عموماً.',
            'note_en' => 'medina souqs and garden courtyards', 'note_ar' => 'أسواق المدينة وساحات الحدائق',
        ],
    ];
}
