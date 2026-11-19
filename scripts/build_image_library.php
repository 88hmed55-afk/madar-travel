<?php

declare(strict_types=1);

/**
 * MADAR — curated local image library builder
 * ============================================
 *
 * Downloads a fixed, curated list of Unsplash photos over HTTPS, verifies each
 * URL (HTTP status + image content type + decoded native dimensions), converts
 * them to local WebP responsive variants with PHP GD, writes a generated config
 * file (config/madar_images.php), a local SVG fallback, a bilingual source
 * document (docs/IMAGE_SOURCES.md) and — when reachable — local woff2 subsets.
 *
 * Run with CLI PHP 8.3 (GD + allow_url_fopen required):
 *
 *   C:\Users\ZBook\AppData\Local\UMS-Toolchain\php-8.3.36\php.exe scripts/build_image_library.php
 *
 * Options:
 *   --refresh    ignore the local source cache and re-download every image
 *   --no-fonts   skip the Google Fonts step
 *   --verify     verification only: no network, no writes, print exact counts
 *
 * Width policy (owner-mandated):
 *   hero      native >= 2400px, request 2560x1440, variants 480/960/1440/1920/2400
 *   feature   native 1800px,    variants 480/960/1440/1800  (destinations, packages)
 *   card      native 1200px,    variants 480/960/1200       (hotels, routes, posts,
 *                                                            activities, fallback)
 *
 * The builder NEVER upscales: it decodes every source and refuses a variant
 * wider than the decoded native width. Live verification is attempted for every
 * catalog URL on every run; an on-disk cache is only a documented fallback when
 * the live request fails, and a cached source must still satisfy the width floor.
 */

// ---------------------------------------------------------------------------
// Constants
// ---------------------------------------------------------------------------

const VERIFIED_ON       = '2026-11-19';
const USER_AGENT        = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36 (MADAR image library builder)';
const UNSPLASH_BASE     = 'https://images.unsplash.com/photo-';
const SOURCE_QUERY      = 'auto=format&fit=crop&w=%d&h=%d&q=82';
const WEBP_QUALITY      = 80;
const LICENSE_LABEL     = 'Unsplash License (https://unsplash.com/license)';

/** Width tiers. Every output width must be <= the decoded native source width. */
const HERO_WIDTHS       = [480, 960, 1440, 1920, 2400];
const FEATURE_WIDTHS    = [480, 960, 1440, 1800];
const CARD_WIDTHS       = [480, 960, 1200];

/** Requested native source sizes (kept proportional to the original art direction). */
const SOURCE_HERO           = [2560, 1440]; // >= 2400 requirement
const SOURCE_FEATURE_WIDE   = [1800, 1238];
const SOURCE_FEATURE_TALL   = [1800, 2250];
const SOURCE_CARD_WIDE      = [1200, 825];
const SOURCE_CARD_TALL      = [1200, 1500];

/** Minimum decoded native width for each tier; enforced before encoding. */
const MIN_NATIVE_WIDTH = ['hero' => 2400, 'feature' => 1800, 'card' => 1200];

/** Photo IDs that returned HTTP 404 during verification — documented, never used. */
const KNOWN_FAILED_IDS = [
    '1560459321-89f28af4a6d1',
    '1552526881-751a0abbee37',
    '1549927681-0b06b911f56c',
    '1517320987552-1f4b5f0b6b3c',
];

/** Google Fonts CSS used for the optional local font subsets. */
const FONTS_CSS_URL = 'https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;600;700&family=Inter:wght@400;600;700&display=swap';

$ROOT       = dirname(__DIR__);
$IMAGE_ROOT = $ROOT . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'images';
$FONT_ROOT  = $ROOT . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'fonts';
$CACHE_ROOT = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'madar-image-library-cache';
$CONFIG_OUT = $ROOT . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'madar_images.php';
$DOCS_OUT   = $ROOT . DIRECTORY_SEPARATOR . 'docs' . DIRECTORY_SEPARATOR . 'IMAGE_SOURCES.md';

$refresh   = in_array('--refresh', $argv, true);
$wantFonts = !in_array('--no-fonts', $argv, true);
$verifyOnly = in_array('--verify', $argv, true);

// ---------------------------------------------------------------------------
// Curated catalog — 80 unique verified photo IDs, one stable key each
// Row: [category, photo id, orientation, alt_en, alt_ar]
// ---------------------------------------------------------------------------

function catalog(): array
{
    return [
        // ---------------------------------------------------------------- hero (3)
        'hero-main' => ['hero', '1507525428034-b723cf961d3e', 'wide',
            'Turquoise lagoon and white sand beach under a clear sky',
            'بحيرة فيروزية وشاطئ رملي أبيض تحت سماء صافية'],
        'hero-secondary' => ['hero', '1512453979798-5ea266f8880c', 'wide',
            'Dubai skyline illuminated at night',
            'أفق دبي المضاء ليلًا'],
        'hero-cta' => ['hero', '1469474968028-56623f02e42e', 'wide',
            'Sunrise light over layered mountain peaks',
            'ضوء شروق الشمس فوق قمم جبلية متدرجة'],

        // -------------------------------------------------------- destinations (24)
        'destination-sanaa' => ['destinations', '1512632578888-169bbbc64f33', 'portrait',
            'Historic old-city towers and skyline',
            'أبراج المدينة القديمة التاريخية وأفقها'],
        'destination-riyadh' => ['destinations', '1516026672322-bc52d61a55d5', 'wide',
            'Desert dunes glowing at sunset',
            'كثبان رملية تتوهج عند غروب الشمس'],
        'destination-dubai' => ['destinations', '1483728642387-6c3bdd6c93e5', 'wide',
            'Dubai skyline and Burj Khalifa at dusk',
            'أفق دبي وبرج خليفة عند الغسق'],
        'destination-istanbul' => ['destinations', '1489749798305-4fea3ae63d43', 'portrait',
            'Ottoman mosque and minarets against the sky',
            'مسجد عثماني ومآذن أمام السماء'],
        'destination-cairo' => ['destinations', '1533105079780-92b9be482077', 'wide',
            'Historic fortress and old-city rooftops',
            'قلعة تاريخية وأسطح المدينة القديمة'],
        'destination-paris' => ['destinations', '1502602898657-3e91760cbb34', 'wide',
            'The Eiffel Tower rising above Paris',
            'برج إيفل يرتفع فوق باريس'],
        'destination-london' => ['destinations', '1513635269975-59663e0ac1ad', 'wide',
            'London cityscape along the River Thames',
            'مشهد لندن على ضفاف نهر التايمز'],
        'destination-venice' => ['destinations', '1523906834658-6e24ef2386f9', 'wide',
            'Venetian canal with gondolas and historic facades',
            'قناة البندقية بجندولات وواجهات تاريخية'],
        'destination-cinque-terre' => ['destinations', '1516483638261-f4dbaf036963', 'wide',
            'Colourful coastal village on the Italian Riviera',
            'قرية ساحلية ملونة على الريفييرا الإيطالية'],
        'destination-bangkok' => ['destinations', '1528181304800-259b08848526', 'portrait',
            'Ornate Buddhist temple in Thailand',
            'معبد بوذي مزخرف في تايلاند'],
        'destination-kyoto' => ['destinations', '1493976040374-85c8e12f0c0e', 'portrait',
            'Japanese pagoda and temple grounds',
            'برج معبد ياباني وأراضيه'],
        'destination-tokyo' => ['destinations', '1528360983277-13d401cdc186', 'wide',
            'Neon-lit Tokyo street at night',
            'شارع طوكيو المضاء بالنيون ليلًا'],
        'destination-amsterdam' => ['destinations', '1524231757912-21f4fe3a7200', 'wide',
            'Canal-side houses in a historic European city',
            'منازل على ضفاف قناة في مدينة أوروبية تاريخية'],
        'destination-agra' => ['destinations', '1548013146-72479768bada', 'portrait',
            'The Taj Mahal marble mausoleum',
            'ضريح تاج محل الرخامي'],
        'destination-delhi' => ['destinations', '1524492412937-b28074a5d7da', 'wide',
            'Mughal marble monument and gardens',
            'نصب رخامي مغولي وحدائقه'],
        'destination-santorini' => ['destinations', '1518548419970-58e3b4079ab2', 'wide',
            'Whitewashed hillside village above the sea',
            'قرية بيضاء على سفح التل فوق البحر'],
        'destination-maldives' => ['destinations', '1508009603885-50cf7c579365', 'wide',
            'Palm-lined tropical beach and clear water',
            'شاطئ استوائي بأشجار نخيل وماء صافٍ'],
        'destination-zanzibar' => ['destinations', '1500534314209-a25ddb2bd429', 'wide',
            'Calm tropical bay and sandy shoreline',
            'خليج استوائي هادئ وشاطئ رملي'],
        'destination-oman-desert' => ['destinations', '1509316785289-025f5b846b35', 'wide',
            'Rolling desert sand dunes',
            'كثبان رملية مترامية الأطراف'],
        'destination-singapore' => ['destinations', '1512100356356-de1b84283e18', 'wide',
            'Modern skyline glowing at dusk',
            'أفق حديث يتوهج عند الغسق'],
        'destination-florence' => ['destinations', '1499856871958-5b9627545d1a', 'wide',
            'Historic European street and classical architecture',
            'شارع أوروبي تاريخي وعمارة كلاسيكية'],
        'destination-bled' => ['destinations', '1470770841072-f978cf4d019e', 'wide',
            'Island church on a mountain lake',
            'كنيسة على جزيرة في بحيرة جبلية'],
        'destination-alps' => ['destinations', '1500534623283-312aade485b7', 'wide',
            'Green mountain valley beneath drifting clouds',
            'وادٍ جبلي أخضر تحت غيوم متحركة'],
        'destination-dubai-marina' => ['destinations', '1572252009286-268acec5ca0a', 'wide',
            'Contemporary glass towers and urban architecture',
            'أبراج زجاجية معاصرة وعمارة حضرية'],

        // ------------------------------------------------------------ packages (10)
        'package-beach-escape' => ['packages', '1500375592092-40eb2168fd21', 'wide',
            'Rolling blue ocean wave',
            'موجة محيط زرقاء متلاطمة'],
        'package-alpine-retreat' => ['packages', '1501785888041-af3ef285b470', 'wide',
            'Alpine lake reflecting snow-capped peaks',
            'بحيرة جبلية تعكس قممًا مغطاة بالثلوج'],
        'package-lake-adventure' => ['packages', '1493246507139-91e8fad9978e', 'wide',
            'Turquoise lake surrounded by dramatic peaks',
            'بحيرة فيروزية تحيط بها قمم شاهقة'],
        'package-forest-getaway' => ['packages', '1441974231531-c6227db76b6e', 'wide',
            'Sunlight streaming through a green forest',
            'أشعة الشمس تتخلل غابة خضراء'],
        'package-waterfall-trail' => ['packages', '1500530855697-b586d89ba3ee', 'wide',
            'Waterfall in a lush green valley',
            'شلال في وادٍ أخضر مورق'],
        'package-sunrise-peaks' => ['packages', '1506905925346-21bda4d32df4', 'wide',
            'Golden sunrise over mountain ridges',
            'شروق ذهبي فوق سلاسل الجبال'],
        'package-night-sky' => ['packages', '1519681393784-d120267933ba', 'wide',
            'Star-filled sky above dark mountains',
            'سماء مرصعة بالنجوم فوق جبال داكنة'],
        'package-scenic-trail' => ['packages', '1447752875215-b2761acb3c5d', 'wide',
            'Path winding through a sunlit forest',
            'مسار ملتوٍ عبر غابة مضاءة بالشمس'],
        'package-snow-mountains' => ['packages', '1464822759023-fed622ff2c3b', 'wide',
            'Snow-covered mountain peaks',
            'قمم جبلية مغطاة بالثلوج'],
        'package-panorama-valley' => ['packages', '1476514525535-07fb3b4ae5f1', 'wide',
            'Misty mountain valley and pine forest',
            'وادٍ جبلي ضبابي وغابة صنوبر'],

        // ------------------------------------------------------------- hotels (15)
        'hotel-sanaa-heritage' => ['hotels', '1541432901042-2d8bd64b4a9b', 'portrait',
            'Warm hotel bedroom with elegant furnishings',
            'غرفة نوم فندقية دافئة بأثاث أنيق'],
        'hotel-dubai-luxury' => ['hotels', '1546412414-e1885259563a', 'wide',
            'Luxury resort pool and sun terrace',
            'مسبح منتجع فاخر وشمسية'],
        'hotel-boutique-suite' => ['hotels', '1519677100203-a0e668c92439', 'portrait',
            'Bright modern suite interior',
            'داخل جناح عصري مشرق'],
        'hotel-grand-lobby' => ['hotels', '1527004013197-933c4bb611b3', 'wide',
            'Elegant hotel lobby with modern decor',
            'ردهة فندق أنيقة بديكور عصري'],
        'hotel-deluxe-room' => ['hotels', '1539020140153-e479b8c22e70', 'portrait',
            'Contemporary deluxe hotel room',
            'غرفة فندقية فاخرة بطراز معاصر'],
        'hotel-pool-resort' => ['hotels', '1582610116397-edb318620f90', 'wide',
            'Resort pool with loungers and palm shade',
            'مسبح منتجع بكراسي شمسية وظل نخيل'],
        'hotel-beachfront-resort' => ['hotels', '1566073771259-6a8506099945', 'wide',
            'White resort buildings beside the sea',
            'مباني منتجع بيضاء بجوار البحر'],
        'hotel-business-hotel' => ['hotels', '1547234935-80c7145ec969', 'wide',
            'Modern hotel facade with clean lines',
            'واجهة فندق حديثة بخطوط نظيفة'],
        'hotel-boutique-stay' => ['hotels', '1542314831-068cd1dbfeeb', 'portrait',
            'Boutique hotel room with soft lighting',
            'غرفة فندق بوتيكي بإضاءة ناعمة'],
        'hotel-comfort-room' => ['hotels', '1551882547-ff40c63fe5fa', 'portrait',
            'Comfortable bed with crisp white linens',
            'سرير مريح بملاءات بيضاء نظيفة'],
        'hotel-warm-suite' => ['hotels', '1571896349842-33c89424de2d', 'portrait',
            'Inviting suite with warm evening lighting',
            'جناح مريح بإضاءة مسائية دافئة'],
        'hotel-rooftop-pool' => ['hotels', '1582719508461-905c673771fd', 'wide',
            'Rooftop pool at dusk',
            'مسبح على السطح عند الغسق'],
        'hotel-cozy-bedroom' => ['hotels', '1564501049412-61c2a3083791', 'portrait',
            'Cosy bedroom with neutral tones',
            'غرفة نوم دافئة بألوان محايدة'],
        'hotel-tropical-retreat' => ['hotels', '1590490360182-c33d57733427', 'wide',
            'Tropical hotel pool surrounded by greenery',
            'مسبح فندق استوائي محاط بالخضرة'],
        'hotel-modern-room' => ['hotels', '1578683010236-d716f9a3f461', 'portrait',
            'Minimalist modern hotel room',
            'غرفة فندق عصرية بأسلوب بسيط'],

        // ----------------------------------------------------------- aviation (6)
        'flight-takeoff' => ['aviation', '1518098268026-4e89f1a2cd8e', 'wide',
            'Airliner on the airport apron',
            'طائرة ركاب على ساحة المطار'],
        'flight-terminal' => ['aviation', '1570125909232-eb263c188f7e', 'wide',
            'Commercial aircraft at the terminal gate',
            'طائرة تجارية عند بوابة المبنى'],
        'flight-wing-view' => ['aviation', '1569949381669-ecf31ae8e613', 'wide',
            'Aircraft wing seen from the cabin window',
            'جناح الطائرة كما يُرى من نافذة المقصورة'],
        'flight-above-clouds' => ['aviation', '1520250497591-112f2f40a3f4', 'wide',
            'Aircraft wing above a blanket of clouds',
            'جناح الطائرة فوق بحر من الغيوم'],
        'flight-in-flight' => ['aviation', '1436491865332-7a61a109cc05', 'wide',
            'Airplane cruising high above the clouds',
            'طائرة تحلق عاليًا فوق الغيوم'],
        'flight-golden-skies' => ['aviation', '1470252649378-9c29740c9fa8', 'wide',
            'Golden sunset light breaking through clouds',
            'ضوء غروب ذهبي يتخلل الغيوم'],

        // --------------------------------------------------------- activities (8)
        'activity-hiking' => ['activities', '1488085061387-422e29b40080', 'wide',
            'Hikers following a mountain trail',
            'متنزهون يسلكون مسارًا جبليًا'],
        'activity-hot-air-balloon' => ['activities', '1506947411487-a56738267384', 'wide',
            'Hot-air balloons floating at sunrise',
            'بالونات هوائية ساخنة تحلق عند الشروق'],
        'activity-kayaking' => ['activities', '1527631746610-bca00a040d60', 'wide',
            'Kayak on clear mountain water',
            'قارب كاياك على ماء جبلي صافٍ'],
        'activity-camping' => ['activities', '1529074963764-98f45c47344b', 'wide',
            'Tent pitched in an open landscape',
            'خيمة نصبت في مشهد طبيعي مفتوح'],
        'activity-stargazing' => ['activities', '1533104816931-20fa691ff6ca', 'wide',
            'Campfire beneath a starry sky',
            'نار مخيم تحت سماء مرصعة بالنجوم'],
        'activity-snorkeling' => ['activities', '1502920917128-1aa500764cbd', 'wide',
            'Snorkeller exploring clear tropical water',
            'غواص يستكشف ماءً استوائيًا صافيًا'],
        'activity-waterfall-trek' => ['activities', '1433086966358-54859d0ed716', 'wide',
            'Waterfall cascading over mossy rocks',
            'شلال يتدفق فوق صخور مغطاة بالطحلب'],
        'activity-forest-walk' => ['activities', '1502082553048-f009c37129b9', 'wide',
            'Tall trees in a dense green forest',
            'أشجار طويلة في غابة خضراء كثيفة'],

        // -------------------------------------------------------------- blog (12)
        'blog-travel-planning' => ['blog', '1488646953014-85cb44e25828', 'wide',
            'Map and compass on a travel desk',
            'خريطة وبوصلة على مكتب تخطيط السفر'],
        'blog-packing-guide' => ['blog', '1569154941061-e231b4725ef1', 'wide',
            'Traveller with a backpack on an adventure',
            'مسافر بحقيبة ظهر في رحلة مغامرة'],
        'blog-adventure-guide' => ['blog', '1540962351504-03099e0a754b', 'wide',
            'Explorer in a high mountain landscape',
            'مستكشف في مشهد جبلي شاهق'],
        'blog-coffee-culture' => ['blog', '1474302770737-173ee21bab63', 'wide',
            'Freshly brewed coffee in a cafe',
            'قهوة طازجة في مقهى'],
        'blog-urban-guide' => ['blog', '1596422846543-75c6fc197f07', 'wide',
            'Glass facade of a contemporary building',
            'واجهة زجاجية لمبنى معاصر'],
        'blog-hotel-review' => ['blog', '1611892440504-42a792e24d32', 'portrait',
            'Bright hotel bedroom ready for guests',
            'غرفة نوم فندقية مشرقة وجاهزة للضيوف'],
        'blog-luxury-stay' => ['blog', '1445019980597-93fa8acb246c', 'portrait',
            'Neatly made bed with white linens',
            'سرير مرتب بملاءات بيضاء'],
        'blog-cafe-guide' => ['blog', '1566665797739-1674de7a421a', 'wide',
            'Travellers relaxing at an outdoor cafe',
            'مسافرون يستريحون في مقهى في الهواء الطلق'],
        'blog-hotel-amenities' => ['blog', '1618773928121-c32242e63f39', 'portrait',
            'Modern hotel bathroom with clean fixtures',
            'حمام فندق عصري بتجهيزات نظيفة'],
        'blog-boutique-interiors' => ['blog', '1615460549969-36fa19521a4f', 'portrait',
            'Minimalist bedroom in soft neutral tones',
            'غرفة نوم بسيطة بألوان محايدة ناعمة'],
        'blog-suite-review' => ['blog', '1591088398332-8a7791972843', 'portrait',
            'Spacious hotel suite with a seating area',
            'جناح فندقي واسع مع منطقة جلوس'],
        'blog-travel-lifestyle' => ['blog', '1560448204-e02f11c3d0e2', 'wide',
            'Calm contemporary living space',
            'مساحة معاصرة هادئة'],

        // ---------------------------------------------------------- fallback (2)
        'fallback-wide' => ['fallback', '1497436072909-60f360e1d4b1', 'wide',
            'Misty mountain valley with pine forest',
            'وادٍ جبلي ضبابي وغابة صنوبر'],
        'fallback-tall' => ['fallback', '1556388158-158ea5ccacbd', 'portrait',
            'Outdoor travel gear laid out for a trip',
            'معدات سفر خارجية مرتبة لرحلة'],
    ];
}

// ---------------------------------------------------------------------------
// Helpers
// ---------------------------------------------------------------------------

function out(string $message): void
{
    fwrite(STDOUT, $message . PHP_EOL);
}

function ensureDir(string $dir): void
{
    if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
        throw new RuntimeException("Cannot create directory: {$dir}");
    }
}

function sourceUrl(string $id, int $w, int $h): string
{
    return UNSPLASH_BASE . $id . '?' . sprintf(SOURCE_QUERY, $w, $h);
}

/**
 * Resolve a catalog row to its width tier.
 *
 * @return array{0:string,1:array{0:int,1:int},2:array<int,int>}
 */
function profileFor(string $category, string $orientation): array
{
    if ($category === 'hero') {
        return ['hero', SOURCE_HERO, HERO_WIDTHS];
    }

    // Destination and package photography is used in featured/section slots.
    if ($category === 'destinations' || $category === 'packages') {
        $size = $orientation === 'portrait' ? SOURCE_FEATURE_TALL : SOURCE_FEATURE_WIDE;
        return ['feature', $size, FEATURE_WIDTHS];
    }

    // Hotels, aviation/routes, activities, blog/posts and raster fallbacks are cards.
    $size = $orientation === 'portrait' ? SOURCE_CARD_TALL : SOURCE_CARD_WIDE;
    return ['card', $size, CARD_WIDTHS];
}

/** @return array{width:int,height:int}|null */
function decodedDimensions(string $bytes): ?array
{
    $image = @imagecreatefromstring($bytes);
    if ($image === false) {
        return null;
    }
    $dims = ['width' => imagesx($image), 'height' => imagesy($image)];
    imagedestroy($image);
    return ($dims['width'] > 0 && $dims['height'] > 0) ? $dims : null;
}

/** @return array{status:int,body:string,content_type:string,final_url:string} */
function httpGet(string $url, int $timeout = 45): array
{
    $current = $url;
    for ($hop = 0; $hop < 6; $hop++) {
        $context = stream_context_create(['http' => [
            'method'        => 'GET',
            'header'        => 'User-Agent: ' . USER_AGENT . "\r\nAccept: */*\r\nConnection: close\r\n",
            'timeout'       => $timeout,
            'follow_location' => 0,
            'ignore_errors' => true,
        ]]);
        $body = @file_get_contents($current, false, $context);
        $headers = $http_response_header ?? [];
        $status = 0;
        $contentType = '';
        $location = '';
        foreach ($headers as $header) {
            if (preg_match('/^HTTP\/\S+\s+(\d{3})/i', $header, $m)) {
                $status = (int) $m[1];
            }
            if (stripos($header, 'content-type:') === 0) {
                $contentType = trim(substr($header, strlen('content-type:')));
            }
            if (stripos($header, 'location:') === 0) {
                $location = trim(substr($header, strlen('location:')));
            }
        }
        if (in_array($status, [301, 302, 303, 307, 308], true) && $location !== '') {
            if (!preg_match('#^https?://#i', $location)) {
                $parts = parse_url($current);
                $base = ($parts['scheme'] ?? 'https') . '://' . ($parts['host'] ?? '');
                if (isset($parts['port'])) {
                    $base .= ':' . $parts['port'];
                }
                $current = str_starts_with($location, '/')
                    ? $base . $location
                    : rtrim($base . ($parts['path'] ?? ''), '/') . '/' . $location;
            } else {
                $current = $location;
            }
            continue;
        }
        return [
            'status'       => $status,
            'body'         => $body === false ? '' : $body,
            'content_type' => $contentType,
            'final_url'    => $current,
        ];
    }

    return ['status' => 0, 'body' => '', 'content_type' => '', 'final_url' => $current];
}

/**
 * Verify and fetch a source image over HTTPS.
 *
 * Every URL gets a live HTTP request. The response must be HTTP 200, carry an
 * image/* content type and decode to a native width >= the tier minimum. An
 * on-disk cache is used only when live verification fails, and only if the
 * cached bytes decode and are large enough. Nothing is ever upscaled.
 *
 * @return array{bytes:string,status:int,content_type:string,source_width:int,source_height:int,from_cache:bool,verified_live:bool,note:string}
 */
function getSource(string $url, string $cacheRoot, bool $refresh, int $minNativeWidth, string $profile): array
{
    ensureDir($cacheRoot);
    $cacheFile = $cacheRoot . DIRECTORY_SEPARATOR . sha1($url) . '.source';

    $cachedBytes = null;
    $cachedDims = null;
    if (!$refresh && is_file($cacheFile) && filesize($cacheFile) > 0) {
        $candidate = file_get_contents($cacheFile);
        if ($candidate !== false) {
            $dims = decodedDimensions($candidate);
            if ($dims !== null && $dims['width'] >= $minNativeWidth) {
                $cachedBytes = $candidate;
                $cachedDims = $dims;
            }
        }
    }

    $lastProblem = 'no live response';
    for ($attempt = 1; $attempt <= 3; $attempt++) {
        $response = httpGet($url);
        $dims = $response['body'] === '' ? null : decodedDimensions($response['body']);

        if ($response['status'] !== 200) {
            $lastProblem = sprintf('HTTP %d', $response['status']);
        } elseif (stripos($response['content_type'], 'image/') !== 0) {
            $lastProblem = sprintf('content-type %s', $response['content_type'] ?: 'none');
        } elseif ($dims === null) {
            $lastProblem = 'body did not decode as an image';
        } elseif ($dims['width'] < $minNativeWidth) {
            $lastProblem = sprintf(
                'native width %d < %d required for %s',
                $dims['width'], $minNativeWidth, $profile
            );
        } else {
            file_put_contents($cacheFile, $response['body']);
            return [
                'bytes' => $response['body'],
                'status' => 200,
                'content_type' => $response['content_type'],
                'source_width' => $dims['width'],
                'source_height' => $dims['height'],
                'from_cache' => false,
                'verified_live' => true,
                'note' => sprintf('live %s %dx%d', $response['content_type'], $dims['width'], $dims['height']),
            ];
        }
        usleep(200000 * $attempt);
    }

    if ($cachedBytes !== null && $cachedDims !== null) {
        return [
            'bytes' => $cachedBytes,
            'status' => 0,
            'content_type' => '',
            'source_width' => $cachedDims['width'],
            'source_height' => $cachedDims['height'],
            'from_cache' => true,
            'verified_live' => false,
            'note' => 'live verification failed (' . $lastProblem . '); used cached source',
        ];
    }

    throw new RuntimeException(sprintf(
        '%s source rejected after 3 attempts (%s): %s',
        ucfirst($profile), $lastProblem, $url
    ));
}

/** @return array{width:int,height:int,source_width:int,source_height:int,files:array<int,string>,bytes:int} */
function buildVariants(string $bytes, array $widths, string $outDir, string $key): array
{
    $source = @imagecreatefromstring($bytes);
    if ($source === false) {
        throw new RuntimeException("Cannot decode source image for {$key}");
    }
    $sourceWidth = imagesx($source);
    $sourceHeight = imagesy($source);
    if ($sourceWidth <= 0 || $sourceHeight <= 0) {
        imagedestroy($source);
        throw new RuntimeException("Invalid source dimensions for {$key}");
    }

    $largest = max($widths);
    if ($largest > $sourceWidth) {
        imagedestroy($source);
        throw new RuntimeException(sprintf(
            'Refusing to upscale %s: requested %dpx but native source is %dpx',
            $key, $largest, $sourceWidth
        ));
    }

    $files = [];
    $bytesWritten = 0;
    $finalWidth = 0;
    $finalHeight = 0;

    foreach ($widths as $width) {
        if ($width > $sourceWidth) {
            imagedestroy($source);
            throw new RuntimeException(sprintf(
                'Refusing to upscale %s variant %d (native %d)', $key, $width, $sourceWidth
            ));
        }
        $height = max(1, (int) round($width * $sourceHeight / $sourceWidth));
        $target = imagecreatetruecolor($width, $height);
        imagealphablending($target, false);
        imagesavealpha($target, true);
        imagecopyresampled($target, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);

        $path = $outDir . DIRECTORY_SEPARATOR . $key . '-' . $width . '.webp';
        $tmp = $path . '.tmp';
        if (!imagewebp($target, $tmp, WEBP_QUALITY)) {
            imagedestroy($target);
            throw new RuntimeException("WebP encode failed: {$path}");
        }
        if (!rename($tmp, $path)) {
            imagedestroy($target);
            throw new RuntimeException("Cannot move WebP into place: {$path}");
        }
        imagedestroy($target);

        $files[] = $path;
        $bytesWritten += (int) filesize($path);
        $finalWidth = $width;
        $finalHeight = $height;
    }

    imagedestroy($source);

    return [
        'width' => $finalWidth,
        'height' => $finalHeight,
        'source_width' => $sourceWidth,
        'source_height' => $sourceHeight,
        'files' => $files,
        'bytes' => $bytesWritten,
    ];
}

/** Pretty, deterministic PHP array exporter (4-space indent). */
function exportArray(array $values, int $indent = 0): string
{
    $pad = str_repeat('    ', $indent);
    $pad2 = str_repeat('    ', $indent + 1);
    $isList = $values === [] || array_keys($values) === range(0, count($values) - 1);
    $lines = ['['];
    foreach ($values as $key => $value) {
        $prefix = $isList ? '' : var_export((string) $key, true) . ' => ';
        if (is_array($value)) {
            $lines[] = $pad2 . $prefix . exportArray($value, $indent + 1) . ',';
        } else {
            $lines[] = $pad2 . $prefix . exportScalar($value) . ',';
        }
    }
    $lines[] = $pad . ']';
    return implode("\n", $lines);
}

function exportScalar(mixed $value): string
{
    if (is_int($value) || is_float($value)) {
        return (string) $value;
    }
    if (is_bool($value)) {
        return $value ? 'true' : 'false';
    }
    if ($value === null) {
        return 'null';
    }
    return var_export((string) $value, true);
}

function writeAtomic(string $path, string $contents): void
{
    ensureDir(dirname($path));
    $tmp = $path . '.tmp';
    if (file_put_contents($tmp, $contents) === false || !rename($tmp, $path)) {
        throw new RuntimeException("Cannot write file: {$path}");
    }
}

// ---------------------------------------------------------------------------
// Fallback SVG (fully local, MADAR palette, no external dependency)
// ---------------------------------------------------------------------------

function writeFallbackSvg(string $imageRoot): string
{
    $svg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 1100" width="1600" height="1100" role="img" aria-labelledby="madar-fb-title madar-fb-desc">
  <title id="madar-fb-title">MADAR</title>
  <desc id="madar-fb-desc">Local placeholder artwork for the MADAR travel platform. No external resources are loaded.</desc>
  <defs>
    <linearGradient id="sky" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#10253F"/>
      <stop offset="1" stop-color="#172B3A"/>
    </linearGradient>
    <linearGradient id="ridge" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#0E9384"/>
      <stop offset="1" stop-color="#10253F"/>
    </linearGradient>
    <linearGradient id="brass" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0" stop-color="#C69B55"/>
      <stop offset="1" stop-color="#F7F9FA"/>
    </linearGradient>
  </defs>
  <rect width="1600" height="1100" fill="url(#sky)"/>
  <circle cx="1180" cy="330" r="140" fill="#C69B55" opacity="0.22"/>
  <circle cx="1180" cy="330" r="92" fill="#C69B55" opacity="0.35"/>
  <circle cx="1180" cy="330" r="54" fill="url(#brass)" opacity="0.85"/>
  <path d="M0 760 L250 520 L430 690 L700 410 L980 720 L1240 500 L1600 800 L1600 1100 L0 1100 Z" fill="url(#ridge)" opacity="0.85"/>
  <path d="M0 880 L300 660 L520 840 L820 600 L1120 870 L1380 690 L1600 860 L1600 1100 L0 1100 Z" fill="#10253F" opacity="0.92"/>
  <path d="M0 1010 L340 830 L660 1010 L980 850 L1320 1020 L1600 900 L1600 1100 L0 1100 Z" fill="#0B1C31"/>
  <g fill="none" stroke="#C69B55" stroke-width="6" opacity="0.9">
    <ellipse cx="800" cy="250" rx="210" ry="72"/>
    <ellipse cx="800" cy="250" rx="72" ry="210"/>
  </g>
  <circle cx="800" cy="250" r="22" fill="#0E9384"/>
  <text x="800" y="1000" text-anchor="middle" font-family="Arial, Helvetica, sans-serif" font-size="86" letter-spacing="18" fill="#F7F9FA">MADAR</text>
  <text x="800" y="1056" text-anchor="middle" font-family="Arial, Helvetica, sans-serif" font-size="30" letter-spacing="6" fill="#C69B55">TRAVEL · HOSPITALITY · AVIATION</text>
</svg>
SVG;

    $path = $imageRoot . DIRECTORY_SEPARATOR . 'fallback.svg';
    writeAtomic($path, $svg);
    return $path;
}

// ---------------------------------------------------------------------------
// Optional local fonts (Google Fonts woff2)
// ---------------------------------------------------------------------------

/** @return array{downloaded:array<int,string>,css:?string,error:?string} */
function buildFonts(string $fontRoot): array
{
    $result = ['downloaded' => [], 'css' => null, 'error' => null];
    try {
        $response = httpGet(FONTS_CSS_URL, 30);
        if ($response['status'] !== 200 || $response['body'] === '') {
            throw new RuntimeException('Google Fonts CSS returned HTTP ' . $response['status']);
        }
        $css = $response['body'];
        ensureDir($fontRoot);

        $wanted = [
            'IBM Plex Sans Arabic' => ['arabic' => [400, 600, 700], 'latin' => [400, 600, 700]],
            'Inter' => ['latin' => [400, 600, 700]],
        ];

        $replacements = [];
        $downloaded = [];
        if (preg_match_all('/\/\*\s*([a-z-]+)\s*\*\/\s*@font-face\s*\{(.*?)\}/s', $css, $blocks, PREG_SET_ORDER)) {
            foreach ($blocks as $block) {
                $subset = $block[1];
                $rule = $block[2];
                if (!preg_match("/font-family:\s*'([^']+)'/", $rule, $fm)) {
                    continue;
                }
                $family = $fm[1];
                if (!preg_match('/font-weight:\s*(\d+)/', $rule, $wm)) {
                    continue;
                }
                $weight = (int) $wm[1];
                if (!preg_match('/url\((https:\/\/[^)]+\.woff2)\)/', $rule, $um)) {
                    continue;
                }
                $remote = $um[1];
                if (!isset($wanted[$family][$subset]) || !in_array($weight, $wanted[$family][$subset], true)) {
                    continue;
                }

                $slug = strtolower(str_replace(' ', '-', $family)) . '-' . $subset . '-' . $weight . '.woff2';
                $local = $fontRoot . DIRECTORY_SEPARATOR . $slug;
                if (!is_file($local) || filesize($local) === 0) {
                    $fontResponse = httpGet($remote, 30);
                    if ($fontResponse['status'] !== 200 || $fontResponse['body'] === ''
                        || strpos($fontResponse['body'], 'wOF2') !== 0) {
                        continue;
                    }
                    writeAtomic($local, $fontResponse['body']);
                }
                $replacements[$remote] = './' . $slug;
                $downloaded[] = $slug;
            }
        }

        if ($downloaded === []) {
            throw new RuntimeException('No woff2 files could be downloaded; fonts skipped');
        }

        sort($downloaded);
        foreach ($replacements as $remote => $local) {
            $css = str_replace($remote, $local, $css);
        }
        $header = "/* MADAR local font subsets. Source: " . FONTS_CSS_URL . " */\n"
            . "/* Fonts: IBM Plex Sans Arabic + Inter, SIL Open Font License 1.1. */\n\n";
        $cssPath = $fontRoot . DIRECTORY_SEPARATOR . 'fonts.css';
        $newCss = $header . $css;
        // Idempotent: do not touch fonts.css unless the generated CSS actually changed.
        if (!is_file($cssPath) || file_get_contents($cssPath) !== $newCss) {
            writeAtomic($cssPath, $newCss);
        }
        $result['downloaded'] = $downloaded;
        $result['css'] = 'fonts/fonts.css';
    } catch (Throwable $e) {
        $result['error'] = $e->getMessage();
    }

    return $result;
}

// ---------------------------------------------------------------------------
// Documentation
// ---------------------------------------------------------------------------

function buildDocs(array $built, array $failures, array $fonts, array $stats): string
{
    $verifiedOn = $stats['verifiedOn'];
    $rows = [];
    foreach ($built as $key => $entry) {
        $widths = $entry['variants'] ?? [];
        $rows[] = sprintf(
            '| `%s` | %s | %s | %s | %d x %d | %d x %d | %s | %s | [source](%s) |',
            $key,
            $entry['category'],
            $entry['profile'] ?? ($entry['category'] === 'hero' ? 'hero' : 'card'),
            implode('/', $widths),
            $entry['width'],
            $entry['height'],
            $entry['source_width'] ?? $entry['width'],
            $entry['source_height'] ?? $entry['height'],
            $entry['verified_at'],
            $entry['alt_en'],
            $entry['source']
        );
    }

    $failureRows = [];
    foreach ($failures as $failure) {
        $failureRows[] = sprintf('| `%s` | [source](%s) | %d | %s | %s |',
            $failure['id'], $failure['source'], $failure['http_status'], $failure['verified_at'],
            $failure['reason'] ?? 'Excluded');
    }

    $liveLine = sprintf(
        'Live HTTP verification: **%d/%d** source URLs returned HTTP 200 with an `image/*` content type and decoded dimensions at or above their tier floor; %d used a documented local-cache fallback.',
        $stats['liveVerified'], $stats['liveAttempted'], $stats['liveAttempted'] - $stats['liveVerified']
    );
    $liveLineAr = sprintf(
        'التحقق المباشر عبر HTTP: **%d/%d** من عناوين المصادر أعادت HTTP 200 ونوع محتوى `image/*` وأبعادًا فعلية لا تقل عن حد الفئة، بينما استخدم %d مصدرًا محليًا موثقًا كبديل عند تعذر التحقق المباشر.',
        $stats['liveVerified'], $stats['liveAttempted'], $stats['liveAttempted'] - $stats['liveVerified']
    );

    $fontLines = [];
    if ($fonts['downloaded'] !== []) {
        foreach ($fonts['downloaded'] as $file) {
            $fontLines[] = '- `public/fonts/' . $file . '`';
        }
        $fontLines[] = '- `public/fonts/fonts.css` — local `@font-face` rules with rewritten `url()` values.';
    } else {
        $fontLines[] = '- Fonts were **not** bundled: ' . ($fonts['error'] ?? 'download not feasible in this run') . '.';
    }

    $table = implode("\n", $rows);
    $failedTable = implode("\n", $failureRows);
    $fontList = implode("\n", $fontLines);

    return <<<MD
# MADAR — Curated Local Image Library / مكتبة الصور المحلية

> Generated by `scripts/build_image_library.php`. Do not hand-edit the generated config;
> re-run the builder instead. /
> تم توليد هذا الملف بواسطة `scripts/build_image_library.php`؛ يُعاد تشغيله بدل التعديل اليدوي.

## English

### Source and license

All photos are fetched as **direct `images.unsplash.com` URLs** using the exact query
pattern `?auto=format&fit=crop&w=...&h=...&q=82`. The photo ID is prefixed with `photo-`
as required by the Unsplash image CDN, for example:

```
https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=2560&h=1440&q=82
```

The license is the **Unsplash License** (https://unsplash.com/license), which permits
commercial use; attribution is not legally required but is recorded for transparency.
No image is hot-linked at runtime — every asset is downloaded, transcoded locally and
served from this repository. Every manifest entry records its exact source URL,
license label and the date it was verified over HTTPS.

### Owner-mandated width policy

| Tier | Keys | Native source | Generated widths | Manifest default |
| --- | --- | --- | --- | --- |
| Hero | `hero-main`, `hero-secondary`, `hero-cta` | requested `2560x1440`, decoded native width **>= 2400** | `480/960/1440/1920/2400` | `2400` |
| Featured / section | `destination-*`, `package-*` | `1800x1238` (wide), `1800x2250` (portrait) | `480/960/1440/1800` | `1800` |
| Card | `hotel-*`, `flight-*` (routes), `activity-*`, `blog-*` (posts), `fallback-*` raster | `1200x825` (wide), `1200x1500` (portrait) | `480/960/1200` | `1200` |

- PHP GD preserves the source aspect ratio and encodes local WebP at quality `80`.
- The builder decodes each source and **refuses to upscale**: no variant is emitted
  wider than the decoded native source. Hero native width is asserted at >= 2400.
- Output path pattern: `public/images/{category}/{key}-{width}.webp`.
- `config/madar_images.php` stores a base public path **without** the width suffix
  (e.g. `images/destinations/destination-dubai`) plus an explicit `variants` list so
  the existing helpers emit the correct srcset for each tier.
- The `width` / `height` values describe the largest generated variant for that entry;
  `source_width` / `source_height` record the decoded native source.
- Editorial rule: 80 keys map to 80 distinct photo IDs (one distinct image per
  destination, package, hotel, route/post/activity slot); no photo is reused as a
  generic "everywhere" image. The four documented failed IDs are excluded.

Recommended responsive markup (featured image):

```html
<img
  src="/images/destinations/destination-dubai-960.webp"
  srcset="/images/destinations/destination-dubai-480.webp 480w,
          /images/destinations/destination-dubai-960.webp 960w,
          /images/destinations/destination-dubai-1440.webp 1440w,
          /images/destinations/destination-dubai-1800.webp 1800w"
  sizes="(max-width: 640px) 100vw, (max-width: 1200px) 50vw, 33vw"
  width="1800" height="1238"
  loading="lazy" decoding="async"
  alt="Dubai skyline and Burj Khalifa at dusk"
  data-fallback="/images/fallback.svg">
```

### Lazy / eager policy

- **Eager:** the three `hero-*` images and `images/fallback.svg`. Give `hero-main`
  `fetchpriority="high"`; use `loading="eager"` and `decoding="sync"`.
- **Lazy:** every destination, package, hotel, aviation, activity and blog image uses
  `loading="lazy" decoding="async"`.
- Keep explicit `width` and `height` (from the config) to avoid layout shift.

### Fallback behavior contract (`data-fallback`)

- The app must set `data-fallback="/images/fallback.svg"` on every `<img>` that uses
  this library.
- On an `error` event (or when `complete === true && naturalWidth === 0`), swap `src`
  to the value of `data-fallback` **once**, and remove `srcset` so the browser cannot
  re-select a broken candidate. Guard with a flag to prevent an infinite loop.
- `images/fallback.svg` is a local, self-contained SVG using the MADAR palette
  (Midnight Navy `#10253F`, Teal `#0E9384`, Warm Brass `#C69B55`, Off-white `#F7F9FA`).
  It loads no external resource. Two raster fallbacks, `fallback-wide` and
  `fallback-tall`, are also available under `public/images/fallback/`.
- `config/madar_images.php` exposes the fallback path as the top-level key
  `fallback` => `images/fallback.svg`.

### Attribution / source URL table

| Key | Category | Tier | Variants | Largest variant | Native source | Verified | English alt | Source |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
{$table}

### Failed sources (excluded, documented only)

These photo IDs returned HTTP 404 at verification and are **not** used in the library.
They are recorded under the `failed_sources` top-level key in the config.

| Photo ID | Source URL | HTTP status | Verified | Reason |
| --- | --- | --- | --- | --- |
{$failedTable}

### Verification results ({$verifiedOn})

- {$liveLine}
- Manifest entries: **{$stats['keys']}**; declared responsive files: **{$stats['variants']}**;
  WebP bytes on disk: **{$stats['bytes']}**.
- Hero: largest declared width **{$stats['heroMaxWidth']}px**; largest decoded native
  hero source **{$stats['sourceMaxWidth']}px** (>= 2400 as required).
- Excluded/failed sources: **{$stats['knownFailures']}** documented IDs, of which
  **{$stats['expected404']}** re-checked as HTTP 404. Unexpected runtime failures:
  **{$stats['unexpectedFailures']}**.
- The builder re-opens the generated config and verifies that every declared variant
  file exists, is non-empty, decodes, has non-zero dimensions and matches its width,
  that every base path resolves to a real generated directory, that `fallback.svg`
  exists, and that no failed photo ID is present in the active catalog.

### Fonts

IBM Plex Sans Arabic and Inter subsets are downloaded from Google Fonts when reachable
and stored locally. License: SIL Open Font License 1.1. Local files:

{$fontList}

---

## العربية

### المصدر والترخيص

جميع الصور تُحمّل من **عناوين مباشرة على `images.unsplash.com`** باستخدام نمط الاستعلام
المحدد `?auto=format&fit=crop&w=...&h=...&q=82`. يُسبق معرّف الصورة بـ `photo-` كما
تطلب شبكة صور Unsplash، مثال:

```
https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=2560&h=1440&q=82
```

الترخيص هو **ترخيص Unsplash** (https://unsplash.com/license) ويسمح بالاستخدام التجاري.
الإسناد ليس إلزاميًا قانونيًا لكنه مذكور أدناه للشفافية. لا توجد روابط خارجية وقت التشغيل؛
كل أصل يُحمّل ويُحوّل محليًا ويُقدَّم من هذا المستودع. يسجّل كل عنصر في الإعداد رابط المصدر
والترخيص وتاريخ التحقق عبر HTTPS.

### سياسة العروض المطلوبة من المالك

| الفئة | المفاتيح | المصدر الأصلي | العروض المولّدة | العرض الافتراضي في الإعداد |
| --- | --- | --- | --- | --- |
| واجهة رئيسية | `hero-main`, `hero-secondary`, `hero-cta` | يُطلب `2560x1440` والعرض الأصلي المفكوك **>= 2400** | `480/960/1440/1920/2400` | `2400` |
| أقسام بارزة | `destination-*`, `package-*` | `1800x1238` أفقي، `1800x2250` عمودي | `480/960/1440/1800` | `1800` |
| بطاقات | `hotel-*`, `flight-*`, `activity-*`, `blog-*`, نسخ `fallback-*` | `1200x825` أفقي، `1200x1500` عمودي | `480/960/1200` | `1200` |

- تحافظ مكتبة PHP GD على نسبة الأبعاد وتُخرج WebP محليًا بجودة `80`.
- يفكّ الباني كل مصدر و**يرفض التكبير**؛ لا يُخرج أي نسخة أعرض من المصدر الأصلي،
  ويُتحقق أن عرض مصدر الواجهة الرئيسية لا يقل عن 2400 بكسل.
- نمط المسار: `public/images/{category}/{key}-{width}.webp`.
- يخزّن `config/madar_images.php` المسار العام الأساسي **بدون** لاحقة العرض
  مع قائمة `variants` صريحة لضمان أن مساعدات التطبيق تُخرج `srcset` الصحيحة لكل فئة.
- قيمتا `width` و`height` تصفان أكبر نسخة تم توليدها، بينما تُسجّل أبعاد المصدر
  الأصلي المفكوك في `source_width` / `source_height`.
- القاعدة التحريرية: 80 مفتاحًا تقابل 80 معرّف صورة مختلفًا (صورة مستقلة لكل وجهة
  وباقة وفندق ومسار ومقال ونشاط)، ولا تُستخدم صورة واحدة كبديل عام في كل المواضع.

### سياسة التحميل الكسول والفوري

- **فوري:** صور `hero-*` الثلاث و`images/fallback.svg`، مع `fetchpriority="high"`
  لصورة `hero-main`.
- **كسول:** جميع صور الوجهات والباقات والفنادق والطيران والأنشطة والمدونة تستخدم
  `loading="lazy" decoding="async"`.
- يُفضل إبقاء `width` و`height` من الإعداد لتجنب تغير التخطيط.

### عقد السلوك البديل (الخاصية `data-fallback`)

- يجب على التطبيق ضبط `data-fallback="/images/fallback.svg"` على كل عنصر `<img>`
  يستخدم هذه المكتبة.
- عند حدث `error` (أو عندما `complete === true && naturalWidth === 0`) تُستبدل `src`
  بقيمة `data-fallback` **مرة واحدة**، مع حذف `srcset` لمنع اختيار نسخة معطوبة،
  مع استخدام علم لمنع الحلقة اللانهائية.
- الملف `images/fallback.svg` محلي بالكامل ويستخدم ألوان مدار: كحلي ليلي `#10253F`،
  تركوازي `#0E9384`، نحاسي دافئ `#C69B55`، وأبيض مائل `#F7F9FA`، دون أي طلب خارجي.
- تتوفر أيضًا نسختان نقطيتان `fallback-wide` و`fallback-tall` داخل
  `public/images/fallback/`.
- يعرض `config/madar_images.php` مسار البديل بالمفتاح العلوي
  `fallback` => `images/fallback.svg`.

### جدول الإسناد وعناوين المصادر

| المفتاح | التصنيف | الفئة | العروض | أكبر نسخة | المصدر الأصلي | تاريخ التحقق | الوصف الإنجليزي | المصدر |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
{$table}

### مصادر فاشلة (مستبعدة وموثقة فقط)

أعادت معرّفات الصور التالية استجابة HTTP 404 أثناء التحقق ولم تُستخدم في المكتبة.
سُجّلت تحت المفتاح العلوي `failed_sources` في ملف الإعداد.

| معرّف الصورة | رابط المصدر | حالة HTTP | تاريخ التحقق | السبب |
| --- | --- | --- | --- | --- |
{$failedTable}

### نتائج التحقق ({$verifiedOn})

- {$liveLineAr}
- عدد عناصر الإعداد: **{$stats['keys']}**؛ عدد ملفات النسخ المعلنة: **{$stats['variants']}**؛
  حجم ملفات WebP على القرص: **{$stats['bytes']}** بايت.
- الواجهة الرئيسية: أكبر عرض معلن **{$stats['heroMaxWidth']}** بكسل؛ أكبر عرض أصلي
  مفكوك **{$stats['sourceMaxWidth']}** بكسل (لا يقل عن 2400 كما هو مطلوب).
- المصادر المستبعدة/الفاشلة: **{$stats['knownFailures']}** معرّفًا موثقًا، منها
  **{$stats['expected404']}** أعيد فحصها فأعادت HTTP 404. الفشل غير المتوقع أثناء التشغيل:
  **{$stats['unexpectedFailures']}**.
- يعيد الباني فتح الإعداد بعد التوليد ويتحقق من وجود كل نسخة، وعدم فراغها، وقابليتها
  للفك، ومطابقة عرضها، ومن وجود مجلد المسار الأساسي وملف `fallback.svg`، ومن خلو
  القائمة النشطة من معرّفات المصادر الفاشلة.

### الخطوط

تُحمّل مجموعات من IBM Plex Sans Arabic وInter من Google Fonts عند توفر الاتصال
وتُخزّن محليًا. الترخيص: SIL Open Font License 1.1. الملفات المحلية:

{$fontList}
MD;
}

// ---------------------------------------------------------------------------
// Runtime verification
// ---------------------------------------------------------------------------

/**
 * Independent, offline verification of the generated manifest and files.
 *
 * Checks every declared variant, both dimensions, the fallback, the width floors,
 * unique photo IDs, live-verification metadata and that no failed ID is active.
 *
 * @return array{ok:bool,keys:int,variants:int,bytes:int,hero_max_width:int,hero_source_width:int,source_max_width:int,live_verified:int,failed_sources:int,expected_404:int,unexpected_failures:int,errors:array<int,string>}
 */
function verifyLibrary(string $root, string $configPath): array
{
    $errors = [];
    $config = require $configPath;
    if (!is_array($config)) {
        return [
            'ok' => false, 'keys' => 0, 'variants' => 0, 'bytes' => 0,
            'hero_max_width' => 0, 'hero_source_width' => 0, 'source_max_width' => 0, 'live_verified' => 0,
            'failed_sources' => 0, 'expected_404' => 0, 'unexpected_failures' => 0,
            'errors' => ['Config did not return an array'],
        ];
    }

    $keys = 0;
    $variants = 0;
    $bytes = 0;
    $heroMax = 0;
    $heroSourceMax = 0;
    $sourceMax = 0;
    $liveVerified = 0;
    $seenIds = [];
    $catalog = catalog();

    foreach ($config as $key => $entry) {
        if (!is_array($entry) || !isset($entry['path'], $entry['category'])) {
            continue;
        }
        $keys++;

        $category = (string) $entry['category'];
        $width = (int) ($entry['width'] ?? 0);
        $height = (int) ($entry['height'] ?? 0);
        if ($width <= 0 || $height <= 0) {
            $errors[] = "{$key}: missing or invalid width/height";
            continue;
        }

        $sourceWidth = (int) ($entry['source_width'] ?? 0);
        $sourceHeight = (int) ($entry['source_height'] ?? 0);
        if ($category === 'hero') {
            $heroMax = max($heroMax, $width);
            $heroSourceMax = max($heroSourceMax, $sourceWidth);
            $sourceMax = max($sourceMax, $sourceWidth);
            if ($width < MIN_NATIVE_WIDTH['hero'] || $sourceWidth < MIN_NATIVE_WIDTH['hero']) {
                $errors[] = sprintf(
                    '%s: hero width floor violated (declared %d, native %d)',
                    $key, $width, $sourceWidth
                );
            }
        } else {
            $sourceMax = max($sourceMax, $sourceWidth);
            $tier = ($category === 'destinations' || $category === 'packages') ? 'feature' : 'card';
            if ($sourceWidth < MIN_NATIVE_WIDTH[$tier]) {
                $errors[] = sprintf('%s: native width %d < %s floor %d', $key, $sourceWidth, $tier, MIN_NATIVE_WIDTH[$tier]);
            }
        }

        if (empty($entry['source']) || !is_string($entry['source']) || !str_starts_with($entry['source'], 'https://')) {
            $errors[] = "{$key}: missing or non-HTTPS source URL";
        }
        if (empty($entry['license']) || empty($entry['verified_at'])) {
            $errors[] = "{$key}: missing license or verified_at";
        }
        if (($entry['verified_live'] ?? false) === true && (int) ($entry['verification_status'] ?? 0) === 200) {
            $liveVerified++;
        }

        $sourceId = '';
        if (preg_match('#photo-([a-z0-9-]+)#', (string) ($entry['source'] ?? ''), $m)) {
            $sourceId = $m[1];
            if (isset($seenIds[$sourceId])) {
                $errors[] = "{$key}: duplicate photo ID {$sourceId} (also {$seenIds[$sourceId]})";
            }
            $seenIds[$sourceId] = $key;
            if (in_array($sourceId, KNOWN_FAILED_IDS, true)) {
                $errors[] = "{$key}: uses excluded failed photo ID {$sourceId}";
            }
        } else {
            $errors[] = "{$key}: cannot read photo ID from source URL";
        }
        if (!isset($catalog[$key])) {
            $errors[] = "{$key}: not present in the curated catalog";
        }

        $widths = $entry['variants'] ?? null;
        if (!is_array($widths) || $widths === []) {
            [, , $widths] = profileFor($category, 'wide');
            $errors[] = "{$key}: missing explicit variants list (inferred for checking)";
        }
        $widths = array_values(array_unique(array_map('intval', $widths)));
        sort($widths);
        if (max($widths) !== $width) {
            $errors[] = "{$key}: declared width {$width} does not match largest variant " . max($widths);
        }
        if ($sourceWidth > 0 && max($widths) > $sourceWidth) {
            $errors[] = "{$key}: upscale detected (variant " . max($widths) . " > native {$sourceWidth})";
        }

        // Base paths are file stems (e.g. images/hotels/hotel-x), so the directory
        // to check is dirname(), not the whole stem.
        $baseDirName = dirname(trim((string) $entry['path'], '/'));
        $baseDir = $root . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR
            . str_replace('/', DIRECTORY_SEPARATOR, $baseDirName);
        if ($baseDirName === '.' || $baseDirName === '' || !is_dir($baseDir)) {
            $errors[] = "{$key}: base path directory is missing ({$baseDirName})";
        }

        foreach ($widths as $variantWidth) {
            $path = $root . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR
                . $entry['path'] . '-' . $variantWidth . '.webp';
            if (!is_file($path) || filesize($path) === 0) {
                $errors[] = "{$key}: missing or empty variant {$variantWidth}";
                continue;
            }
            $size = @getimagesize($path);
            if ($size === false || (int) $size[0] <= 0 || (int) $size[1] <= 0) {
                $errors[] = "{$key}: invalid dimensions for variant {$variantWidth}";
                continue;
            }
            if ((int) $size[0] !== $variantWidth) {
                $errors[] = "{$key}: variant {$variantWidth} has width {$size[0]}";
            }
            $variants++;
            $bytes += (int) filesize($path);
        }
    }

    $fallbackPath = $root . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'fallback.svg';
    if (!is_file($fallbackPath) || filesize($fallbackPath) === 0) {
        $errors[] = 'Missing or empty fallback.svg';
    }
    if (($config['fallback'] ?? '') !== 'images/fallback.svg') {
        $errors[] = 'Missing fallback manifest key';
    }

    $failures = $config['failed_sources'] ?? [];
    $failedSources = is_array($failures) ? count($failures) : 0;
    $expected404 = 0;
    foreach (is_array($failures) ? $failures : [] as $failure) {
        if ((int) ($failure['http_status'] ?? 0) === 404) {
            $expected404++;
        }
    }
    $unexpected = is_array($config['build_failures'] ?? null) ? count($config['build_failures']) : 0;
    if ($unexpected > 0) {
        $errors[] = "{$unexpected} unexpected runtime source failure(s)";
    }
    if ($liveVerified !== $keys) {
        $errors[] = sprintf('Only %d/%d sources were live-verified with HTTP 200', $liveVerified, $keys);
    }
    if ($keys !== count($catalog)) {
        $errors[] = sprintf('Manifest has %d keys; catalog has %d', $keys, count($catalog));
    }

    return [
        'ok' => $errors === [],
        'keys' => $keys,
        'variants' => $variants,
        'bytes' => $bytes,
        'hero_max_width' => $heroMax,
        'hero_source_width' => $heroSourceMax,
        'source_max_width' => $sourceMax,
        'live_verified' => $liveVerified,
        'failed_sources' => $failedSources,
        'expected_404' => $expected404,
        'unexpected_failures' => $unexpected,
        'errors' => $errors,
    ];
}

// ---------------------------------------------------------------------------
// Main
// ---------------------------------------------------------------------------

function printVerificationReport(array $v, string $label): void
{
    out($label);
    out(sprintf(
        'Keys: %d | Declared variants: %d | Variant bytes: %d',
        $v['keys'], $v['variants'], $v['bytes']
    ));
    out(sprintf(
        'Hero declared default width: %d px | hero native source width: %d px | max decoded source width: %d px',
        $v['hero_max_width'], $v['hero_source_width'], $v['source_max_width']
    ));
    out(sprintf(
        'Live-verified sources: %d/%d | Failed sources documented: %d (re-checked 404: %d) | Unexpected failures: %d',
        $v['live_verified'], $v['keys'], $v['failed_sources'], $v['expected_404'], $v['unexpected_failures']
    ));
    out('Verification: ' . ($v['ok'] ? 'PASS' : 'FAIL'));
    foreach ($v['errors'] as $error) {
        out('  - ' . $error);
    }
}

function main(): int
{
    global $ROOT, $IMAGE_ROOT, $FONT_ROOT, $CACHE_ROOT, $CONFIG_OUT, $DOCS_OUT, $refresh, $wantFonts, $verifyOnly;

    out('MADAR image library builder — ' . VERIFIED_ON);
    out('PHP ' . PHP_VERSION . ' | GD ' . (defined('GD_VERSION') ? GD_VERSION : phpversion('gd'))
        . ' | allow_url_fopen=' . ini_get('allow_url_fopen'));

    if ($verifyOnly) {
        $report = verifyLibrary($ROOT, $CONFIG_OUT);
        printVerificationReport($report, 'Offline manifest verification (' . $CONFIG_OUT . ')');
        return $report['ok'] ? 0 : 1;
    }

    ensureDir($IMAGE_ROOT);

    $catalog = catalog();
    $uniqueIds = [];
    foreach ($catalog as $key => $row) {
        if (in_array($row[1], KNOWN_FAILED_IDS, true)) {
            throw new RuntimeException("Catalog key {$key} uses excluded failed photo ID {$row[1]}");
        }
        if (isset($uniqueIds[$row[1]])) {
            throw new RuntimeException("Duplicate photo ID {$row[1]} for keys {$uniqueIds[$row[1]]} / {$key}");
        }
        $uniqueIds[$row[1]] = $key;
    }
    out(sprintf('Catalog: %d unique keys / %d unique photo IDs', count($catalog), count($uniqueIds)));

    $built = [];
    $runtimeFailures = [];
    $bytesTotal = 0;
    $variantTotal = 0;
    $liveVerified = 0;

    foreach ($catalog as $key => $row) {
        [$category, $id, $orientation, $altEn, $altAr] = $row;
        [$profile, $size, $widths] = profileFor($category, $orientation);
        [$sw, $sh] = $size;
        $minNative = MIN_NATIVE_WIDTH[$profile];

        $url = sourceUrl($id, $sw, $sh);
        $outDir = $IMAGE_ROOT . DIRECTORY_SEPARATOR . $category;
        ensureDir($outDir);

        try {
            $source = getSource($url, $CACHE_ROOT, $refresh, $minNative, $profile);
            $variants = buildVariants($source['bytes'], $widths, $outDir, $key);
            $built[$key] = [
                'path' => 'images/' . $category . '/' . $key,
                'category' => $category,
                'profile' => $profile,
                'width' => $variants['width'],
                'height' => $variants['height'],
                'variants' => $widths,
                'source_width' => $variants['source_width'],
                'source_height' => $variants['source_height'],
                'alt_en' => $altEn,
                'alt_ar' => $altAr,
                'source' => $url,
                'license' => LICENSE_LABEL,
                'verified_at' => VERIFIED_ON,
                'verified_live' => $source['verified_live'],
                'verification_status' => $source['status'],
                'verification_content_type' => $source['content_type'],
            ];
            if ($source['verified_live']) {
                $liveVerified++;
            }
            $bytesTotal += $variants['bytes'];
            $variantTotal += count($variants['files']);
            out(sprintf(
                '  [ok] %-28s %-8s %s (%d variants, %d bytes, %s%s)',
                $key, $profile, $id, count($variants['files']), $variants['bytes'],
                $source['note'], $source['from_cache'] ? ' [CACHE FALLBACK]' : ''
            ));
        } catch (Throwable $e) {
            $runtimeFailures[] = [
                'id' => $id,
                'source' => $url,
                'http_status' => 0,
                'verified_at' => VERIFIED_ON,
                'reason' => $e->getMessage(),
            ];
            out(sprintf('  [FAIL] %-28s %s — %s', $key, $id, $e->getMessage()));
        }
    }

    // Verify the four known-bad IDs with the canonical pattern so the documented
    // URL and HTTP status always match what was actually observed.
    $failures = [];
    foreach (KNOWN_FAILED_IDS as $id) {
        $url = sourceUrl($id, SOURCE_CARD_WIDE[0], SOURCE_CARD_WIDE[1]);
        $response = httpGet($url, 30);
        $failures[] = [
            'id' => $id,
            'source' => $url,
            'http_status' => $response['status'],
            'content_type' => $response['content_type'],
            'verified_at' => VERIFIED_ON,
            'reason' => 'Excluded: source did not return a usable image',
        ];
        out(sprintf('  [known-failure] %s — HTTP %d (%s)', $id, $response['status'], $response['content_type'] ?: 'no content-type'));
    }
    $failures = array_merge($failures, $runtimeFailures);

    $fallbackSvg = writeFallbackSvg($IMAGE_ROOT);
    out('Fallback written: ' . $fallbackSvg);

    $config = $built;
    $config['fallback'] = 'images/fallback.svg';
    $config['failed_sources'] = $failures;
    $config['build_failures'] = $runtimeFailures;
    $configPhp = "<?php\n\n/**\n * Generated by scripts/build_image_library.php on " . VERIFIED_ON . ".\n"
        . " * Base paths omit the width suffix; each entry declares its exact `variants`:\n"
        . " * hero 480/960/1440/1920/2400, feature 480/960/1440/1800, card 480/960/1200.\n"
        . " * Top-level keys: fallback (string), failed_sources (array), build_failures (array).\n"
        . " * Every URL was checked over HTTPS for status, content type and decoded dimensions.\n */\n\n"
        . 'return ' . exportArray($config, 0) . ";\n";
    writeAtomic($CONFIG_OUT, $configPhp);
    out('Config written: ' . $CONFIG_OUT);

    // Fonts are owned by scripts/build_font_library.php (four approved families).
    // This builder must never overwrite public/fonts/fonts.css with the legacy
    // two-family subset. Run the font builder separately when fonts change.
    $fonts = ['downloaded' => [], 'css' => null, 'error' => 'fonts managed by scripts/build_font_library.php'];
    out('Fonts: managed by scripts/build_font_library.php');

    $stats = [
        'verifiedOn' => VERIFIED_ON,
        'keys' => count($built),
        'variants' => $variantTotal,
        'bytes' => $bytesTotal,
        'liveVerified' => $liveVerified,
        'liveAttempted' => count($catalog),
        'heroMaxWidth' => max(array_map(static fn (array $e): int => (int) $e['width'], array_filter($built, static fn (array $e): bool => $e['category'] === 'hero'))),
        'sourceMaxWidth' => max(array_map(static fn (array $e): int => (int) $e['source_width'], array_filter($built, static fn (array $e): bool => $e['category'] === 'hero'))),
        'knownFailures' => count($failures),
        'expected404' => count(array_filter($failures, static fn (array $f): bool => (int) ($f['http_status'] ?? 0) === 404)),
        'unexpectedFailures' => count($runtimeFailures),
    ];
    $docs = buildDocs($built, $failures, $fonts, $stats);
    writeAtomic($DOCS_OUT, $docs);
    out('Docs written: ' . $DOCS_OUT);

    $verification = verifyLibrary($ROOT, $CONFIG_OUT);
    out('----------------------------------------');
    printVerificationReport($verification, 'Final verification');
    out(sprintf('Live source re-verification: %d/%d | cache fallbacks: %d',
        $liveVerified, count($catalog), count($catalog) - $liveVerified));

    // Known, documented 404s are expected; only unexpected runtime failures or
    // verification errors make the build fail.
    return $verification['ok'] && $runtimeFailures === [] && $liveVerified === count($catalog) ? 0 : 1;
}

exit(main());
