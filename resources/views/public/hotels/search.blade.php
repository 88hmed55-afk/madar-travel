@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.hotels.search.title') . ' — ' . __('messages.brand.live_atelier'))

@section('content')
    @php
        $old = function (string $key, $default = '') use ($request) {
            if ($request instanceof \Illuminate\Http\Request) {
                return $request->old($key, $default);
            }
            if (is_array($request)) {
                return data_get($request, $key, $default);
            }
            return $default;
        };
        $defaultCheckIn = now()->addDays(3)->format('Y-m-d');
        $defaultCheckOut = now()->addDays(7)->format('Y-m-d');
    @endphp

    {{-- ========================================================
         01 — GRAND CINEMATIC HERO & ATELIER SANCTUARIES SHOWCASE
         ======================================================== --}}
    <section class="relative isolate overflow-hidden bg-carbon text-white py-14 sm:py-20 lg:py-24 border-b border-border-card" aria-labelledby="hotels-hero-title">
        {{-- High-Resolution Background Photography --}}
        <div class="pointer-events-none absolute inset-0 -z-20 overflow-hidden" aria-hidden="true">
            <x-responsive-image image="hotel-grand-lobby"
                                :alt="''"
                                sizes="100vw"
                                class="size-full object-cover opacity-35 scale-105" />
            <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/80 to-carbon/40"></div>
            <div class="absolute inset-0 bg-radial at-center from-transparent via-carbon/50 to-carbon/90"></div>
        </div>

        {{-- Ambient Orbit Background Glows --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -start-32 -top-32 size-[32rem] rounded-full border border-accent/15 bg-accent/5 blur-3xl"></div>
            <div class="absolute -end-32 bottom-0 size-[28rem] rounded-full border border-forest/20 bg-forest/10 blur-3xl"></div>
        </div>

        <div class="container-madar relative z-10">
            <div class="max-w-3xl">
                {{-- Live Telemetry Beacon Badge --}}
                <div class="inline-flex items-center gap-2.5 rounded-full border border-accent/40 bg-carbon/85 px-4 py-1.5 backdrop-blur-md shadow-xl">
                    <span class="relative flex size-2.5">
                        <span class="absolute inline-flex size-full animate-ping rounded-full bg-accent opacity-75"></span>
                        <span class="relative inline-flex size-2.5 rounded-full bg-accent"></span>
                    </span>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-accent">
                        MADAR PRIVATE SANCTUARIES · 2026 COLLECTION
                    </p>
                </div>

                {{-- Grand Editorial Headline --}}
                <h1 id="hotels-hero-title" class="type-display mt-5 !text-white leading-[1.08] tracking-tight">
                    {{ __('messages.editorial.hotels.title') }}
                </h1>

                {{-- Persuasive Editorial Copy --}}
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-white/85 sm:text-base">
                    مجموعة منتقاة بعناية فائقة من أرقى القصور التاريخية، الأجنحة النخبوية، والمنتجعات الشاطئية حول العالم. نوفر لك إقامة استثنائية صُممت لأصحاب الذوق الرفيع، متضمنةً ترقيات غرف مجانية، إفطاراً نخبويّاً، وخدمة كونسيرج شخصي متاح 24/7.
                </p>

                {{-- Atelier Reassurance Privileges Tags --}}
                <div class="mt-6 flex flex-wrap items-center gap-3 text-xs font-semibold text-white/80">
                    <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-md border border-white/15">
                        <span class="text-accent">✦</span>
                        <span>فنادق وقصور 5★ معتمدة</span>
                    </span>
                    <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-md border border-white/15">
                        <span class="text-accent">✦</span>
                        <span>ترقيات غرف حصرية مضمونة</span>
                    </span>
                    <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-md border border-white/15">
                        <span class="text-accent">✦</span>
                        <span>إفطار يومي فاخر لشخصين</span>
                    </span>
                    <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-md border border-white/15">
                        <span class="text-accent">✦</span>
                        <span>كونسيرج إقامة مخصص 24/7</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================
         02 — THE ATELIER STAY BOOKING CONSOLE (FLOATING DOCK)
         ======================================================== --}}
    <div class="container-madar relative z-20 -mt-10 sm:-mt-14 mb-14">
        <div class="rounded-3xl border border-border-card bg-surface/95 p-6 shadow-2xl backdrop-blur-xl sm:p-8 lg:p-10 transition-all">
            {{-- Console Header --}}
            <div class="flex flex-col gap-2 pb-6 border-b border-border-subtle sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <span class="inline-flex size-10 items-center justify-center rounded-2xl bg-accent/15 text-accent shadow-inner">
                        <svg class="size-5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M9 7h1M9 11h1M9 15h1M14 7h1M14 11h1M14 15h1"/></svg>
                    </span>
                    <div>
                        <h2 class="font-display text-lg font-bold text-heading sm:text-xl">{{ __('messages.hotels.search.portal_title') }}</h2>
                        <p class="text-xs text-muted">{{ __('messages.hotels.search.portal_subtitle') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-xs font-mono font-bold text-accent">
                    <span class="size-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>ATELIER DESK READY</span>
                </div>
            </div>

            {{-- Booking Form --}}
            <form method="POST" action="{{ route('hotels.results') }}" class="mt-6">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-12">
                    {{-- Destination Selection (5 cols) --}}
                    <div class="sm:col-span-2 lg:col-span-5">
                        <label class="control-label text-xs font-bold text-heading flex items-center gap-1.5" for="hotel-destination">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/></svg>
                            <span>{{ __('messages.search.destination') }}</span>
                        </label>
                        <select id="hotel-destination" name="destination_id" class="input mt-1.5 h-12 text-sm font-semibold" required>
                            <option value="">{{ __('messages.admin.form.select') }} — اختر المدينة أو الوجهة السياحية</option>
                            @foreach (($destinations ?? collect()) as $option)
                                <option value="{{ $option->id }}" @selected((string) $old('destination_id') === (string) $option->id)>
                                    {{ madar_field($option, 'title') }} @if($option->country) · {{ madar_field($option->country, 'name') }} @endif
                                </option>
                            @endforeach
                        </select>
                        @error('destination_id')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>

                    {{-- Check-in Date (2 cols) --}}
                    <div class="lg:col-span-2">
                        <label class="control-label text-xs font-bold text-heading flex items-center gap-1.5" for="check_in">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                            <span>{{ __('messages.search.check_in') }}</span>
                        </label>
                        <input id="check_in" name="check_in" type="date" value="{{ $old('check_in', $defaultCheckIn) }}" min="{{ now()->format('Y-m-d') }}" class="input mt-1.5 h-12 text-sm font-semibold" required>
                        @error('check_in')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>

                    {{-- Check-out Date (2 cols) --}}
                    <div class="lg:col-span-2">
                        <label class="control-label text-xs font-bold text-heading flex items-center gap-1.5" for="check_out">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                            <span>{{ __('messages.search.check_out') }}</span>
                        </label>
                        <input id="check_out" name="check_out" type="date" value="{{ $old('check_out', $defaultCheckOut) }}" min="{{ now()->addDay()->format('Y-m-d') }}" class="input mt-1.5 h-12 text-sm font-semibold" required>
                        @error('check_out')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>

                    {{-- Rooms & Guests (3 cols) --}}
                    <div class="lg:col-span-3 grid grid-cols-3 gap-2">
                        <div>
                            <label class="control-label text-[11px] font-bold text-heading" for="rooms">
                                <span>{{ __('messages.search.rooms') }}</span>
                            </label>
                            <input id="rooms" name="rooms" type="number" min="1" max="10" value="{{ $old('rooms', 1) }}" class="input mt-1.5 h-12 text-center text-sm font-bold" required>
                            @error('rooms')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="control-label text-[11px] font-bold text-heading" for="adults">
                                <span>{{ __('messages.common.adults') }}</span>
                            </label>
                            <input id="adults" name="adults" type="number" min="1" max="20" value="{{ $old('adults', 2) }}" class="input mt-1.5 h-12 text-center text-sm font-bold" required>
                            @error('adults')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="control-label text-[11px] font-bold text-heading" for="children">
                                <span>{{ __('messages.common.children') }}</span>
                            </label>
                            <input id="children" name="children" type="number" min="0" max="20" value="{{ $old('children', 0) }}" class="input mt-1.5 h-12 text-center text-sm font-bold">
                            @error('children')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Actions Bar --}}
                <div class="mt-8 pt-6 border-t border-border-subtle flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="submit" class="btn-primary h-12 px-8 text-sm font-bold shadow-lg shadow-accent/25 hover:shadow-accent/40">
                            <span>استكشاف الأجنحة المتاحة</span>
                            <span class="flip-icon" aria-hidden="true">&rarr;</span>
                        </button>
                        @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                            <a class="btn border border-border-card bg-surface-elevated px-5 h-12 inline-flex items-center text-xs font-bold text-heading hover:border-accent hover:text-accent transition-all"
                               href="{{ route('booking.create', ['service_type' => 'hotel']) }}">
                                <span>طلب جناح كونسيرج خاص</span>
                            </a>
                        @endif
                    </div>

                    {{-- Reassurance Tags --}}
                    <div class="flex items-center gap-4 text-[11px] font-medium text-muted">
                        <span class="flex items-center gap-1">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <span>حجز مشفر وآمن 100%</span>
                        </span>
                        <span class="hidden sm:inline text-border-subtle">|</span>
                        <span class="flex items-center gap-1">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 14 14"/></svg>
                            <span>تأكيد سريع وإلغاء مرن</span>
                        </span>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ========================================================
         03 — CURATED SANCTUARIES (FEATURED DATABASE HOTELS)
         ======================================================== --}}
    @if (($featuredHotels ?? collect())->count() > 0)
        <section class="editorial-section py-10 sm:py-14" aria-labelledby="curated-hotels-title">
            <div class="container-madar">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="section-index">01 · PRIVATE RESIDENCES</span>
                        <h2 id="curated-hotels-title" class="type-section mt-2 text-heading">
                            أجنحة وملاذات مدار المختارة
                        </h2>
                        <p class="section-lede mt-2 text-muted max-w-2xl">
                            ملاذات استثنائية تم تقييمها وتوثيقها وفق أعلى معايير الجودة العالمية، متضمنةً خدمات ضيافة متكاملة وتجارب إقامة مصممة للباحثين عن الكمال.
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="rounded-full bg-accent/15 border border-accent/30 px-3 py-1 text-xs font-bold text-accent">
                            {{ $featuredHotels->count() }} ملاذاً حصرياً
                        </span>
                    </div>
                </div>

                {{-- Hotels Grid --}}
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featuredHotels as $hotel)
                        @php
                            $coverUrl = $hotel->coverMedia ? madar_media_url($hotel->coverMedia) : null;
                            $hotelCity = $hotel->city ? madar_field($hotel->city, 'name') : null;
                            $hotelCountry = $hotel->city?->country ? madar_field($hotel->city->country, 'name') : null;
                        @endphp
                        <article class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-border-card bg-surface transition-all duration-300 hover:border-accent hover:shadow-2xl hover:-translate-y-1">
                            {{-- Cover Image & Floating Badges --}}
                            <div class="relative aspect-[4/3] overflow-hidden bg-sand">
                                @if ($coverUrl)
                                    <img src="{{ $coverUrl }}"
                                         alt="{{ madar_field($hotel, 'name') }}"
                                         loading="lazy"
                                         class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                                @else
                                    <x-responsive-image image="hotel-grand-lobby"
                                                        :alt="madar_field($hotel, 'name')"
                                                        sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 25vw"
                                                        class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" />
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-carbon/75 via-transparent to-transparent"></div>

                                {{-- Rating Star Badge --}}
                                <div class="absolute top-3 start-3">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-carbon/80 px-2.5 py-1 text-[11px] font-black text-amber-400 backdrop-blur-md shadow-md border border-white/10">
                                        <span>★</span>
                                        <span>{{ $hotel->rating ?? 5 }}.0</span>
                                    </span>
                                </div>

                                {{-- Location Pill --}}
                                @if ($hotelCity)
                                    <div class="absolute bottom-3 start-3">
                                        <span class="inline-flex items-center gap-1 rounded-full bg-carbon/85 px-2.5 py-0.5 text-[11px] font-semibold text-white backdrop-blur-md border border-white/15">
                                            <svg class="size-3 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/></svg>
                                            <span>{{ $hotelCity }}</span>
                                            @if ($hotelCountry)<span class="text-white/60">· {{ $hotelCountry }}</span>@endif
                                        </span>
                                    </div>
                                @endif
                            </div>

                            {{-- Card Body --}}
                            <div class="flex flex-1 flex-col justify-between p-5">
                                <div>
                                    <h3 class="font-display text-base font-bold text-heading group-hover:text-accent transition-colors line-clamp-1">
                                        {{ madar_field($hotel, 'name') }}
                                    </h3>
                                    <p class="mt-2 text-xs leading-relaxed text-muted line-clamp-2">
                                        {{ madar_field($hotel, 'description', app()->getLocale(), '') }}
                                    </p>

                                    {{-- Feature Chips --}}
                                    <div class="mt-3 flex flex-wrap gap-1.5 text-[10px]">
                                        <span class="rounded-md bg-surface-elevated border border-border-subtle px-2 py-0.5 text-muted">
                                            إفطار نخبوي
                                        </span>
                                        <span class="rounded-md bg-surface-elevated border border-border-subtle px-2 py-0.5 text-muted">
                                            واي فاي فائق
                                        </span>
                                        <span class="rounded-md bg-accent/10 border border-accent/20 px-2 py-0.5 text-accent font-bold">
                                            ترقية مجانية
                                        </span>
                                    </div>
                                </div>

                                {{-- Price & CTA --}}
                                <div class="mt-5 pt-4 border-t border-border-subtle flex items-center justify-between">
                                    <div>
                                        <span class="text-[10px] text-muted block">{{ __('messages.common.price_from') }}</span>
                                        <span class="font-mono text-base font-bold text-heading">
                                            ${{ number_format((float) ($hotel->price_from ?: 180), 0) }}
                                            <span class="text-[11px] font-sans font-normal text-muted">/ ليلة</span>
                                        </span>
                                    </div>

                                    @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                                        <a href="{{ route('booking.create', ['service_type' => 'hotel', 'hotel_id' => $hotel->id]) }}"
                                           class="btn-primary !py-2 !px-3.5 text-xs font-bold">
                                            <span>حجز الجناح</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ========================================================
         04 — THE 4 SANCTUARIES ARCHETYPES (EDITORIAL PILLARS)
         ======================================================== --}}
    <section class="editorial-section relative overflow-hidden bg-carbon text-white border-y border-border-card py-14 sm:py-20" aria-labelledby="archetypes-title">
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -start-40 -top-40 size-[36rem] rounded-full border border-accent/10 bg-accent/5 blur-3xl"></div>
            <div class="absolute -end-40 bottom-0 size-[32rem] rounded-full border border-forest/20 bg-forest/10 blur-3xl"></div>
        </div>

        <div class="container-madar relative">
            <div class="max-w-2xl">
                <span class="section-index !text-accent">02 · CURATED PHILOSOPHY</span>
                <h2 id="archetypes-title" class="type-section mt-2 !text-white">
                    أنماط الإقامة الاستثنائية مع مدار
                </h2>
                <p class="section-lede mt-2 !text-white/75">
                    لا نختار الفنادق بناءً على تصنيف النجوم التقليدي فحسب، بل نبحث عن الروح المعمارية، عراقة الضيافة، والخصوصية المطلقة التي تخلد في ذاكرة المسافر.
                </p>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Archetype 1 --}}
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md transition-all hover:border-accent hover:bg-white/10">
                    <div class="inline-flex size-12 items-center justify-center rounded-xl bg-accent/20 text-accent font-mono text-xl font-bold">
                        🏛️
                    </div>
                    <h3 class="font-display text-lg font-bold text-white mt-4">قصور وأجنحة تراثية</h3>
                    <p class="mt-2 text-xs leading-relaxed text-white/70">
                        إقامة تنبض بالتاريخ في قلب المدن العريقة مثل صنعاء القديمة، غرناطة، وروما، حيث تمتزج الزخارف الحجرية النادرة مع أرقى وسائل الراحة الملكية.
                    </p>
                    <div class="mt-4 text-[11px] font-bold text-accent">
                        ✦ طراز أندلسي ويمني أصيل
                    </div>
                </div>

                {{-- Archetype 2 --}}
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md transition-all hover:border-accent hover:bg-white/10">
                    <div class="inline-flex size-12 items-center justify-center rounded-xl bg-accent/20 text-accent font-mono text-xl font-bold">
                        🏝️
                    </div>
                    <h3 class="font-display text-lg font-bold text-white mt-4">ملاذات الجزر والشواطئ</h3>
                    <p class="mt-2 text-xs leading-relaxed text-white/70">
                        فيلات شاطئية وأكواخ عائمة فوق المياه التركوازية في سقطرى، المالديف، واليونان مع شواطئ رملية بكر وخدمة طاهٍ خاص وخصوصية تامة.
                    </p>
                    <div class="mt-4 text-[11px] font-bold text-accent">
                        ✦ مسبح لامتناهٍ وشاطئ خاص
                    </div>
                </div>

                {{-- Archetype 3 --}}
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md transition-all hover:border-accent hover:bg-white/10">
                    <div class="inline-flex size-12 items-center justify-center rounded-xl bg-accent/20 text-accent font-mono text-xl font-bold">
                        🏙️
                    </div>
                    <h3 class="font-display text-lg font-bold text-white mt-4">أجنحة الأفق والمدن الحديثة</h3>
                    <p class="mt-2 text-xs leading-relaxed text-white/70">
                        أجنحة بانورامية في ناطحات السحاب النخبوية في دبي، طوكيو، ولندن؛ تجمع بين أحدث وسائل التقنية الذكية والمطاعم الحائزة على نجوم ميشلان.
                    </p>
                    <div class="mt-4 text-[11px] font-bold text-accent">
                        ✦ إطلالات 360° وخدمة بتلر 24/7
                    </div>
                </div>

                {{-- Archetype 4 --}}
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md transition-all hover:border-accent hover:bg-white/10">
                    <div class="inline-flex size-12 items-center justify-center rounded-xl bg-accent/20 text-accent font-mono text-xl font-bold">
                        🏔️
                    </div>
                    <h3 class="font-display text-lg font-bold text-white mt-4">منتجعات السبا والاستجمام</h3>
                    <p class="mt-2 text-xs leading-relaxed text-white/70">
                        ملاذات استشفائية هادئة بين القمم الجبلية الشاهقة والواحات الطبيعية، مصممة خصيصاً لإعادة شحن الطاقة وتجديد الحيوية في نقاء تام.
                    </p>
                    <div class="mt-4 text-[11px] font-bold text-accent">
                        ✦ برامج صحية وسبا متكامل
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================
         05 — THE MADAR ATELIER PRIVILEGE (EXCLUSIVE BENEFITS)
         ======================================================== --}}
    <section class="editorial-section py-14 sm:py-20" aria-labelledby="privileges-title">
        <div class="container-madar">
            <div class="text-center max-w-2xl mx-auto">
                <span class="section-index">03 · EXCLUSIVE PRIVILEGES</span>
                <h2 id="privileges-title" class="type-section mt-2 text-heading">
                    امتيازات الإقامة الفندقية مع مدار
                </h2>
                <p class="section-lede mt-2 text-muted">
                    عندما تحجز إقامتك عبر مدار، لا تحصل على مجرد غرفة عادية؛ بل تفتح أبواب عالم متكامل من الامتيازات النخبوية والترحيب الحصري.
                </p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Benefit 1 --}}
                <div class="card p-6 rounded-2xl border border-border-card text-center hover:border-accent hover:shadow-xl transition-all">
                    <div class="size-14 mx-auto rounded-2xl bg-accent/15 border border-accent/30 flex items-center justify-center text-2xl text-accent">
                        👑
                    </div>
                    <h3 class="font-display text-base font-bold text-heading mt-4">ترقية مجانية للجناح</h3>
                    <p class="mt-2 text-xs text-muted leading-relaxed">
                        أولوية فورية للترقية إلى الفئة الأعلى أو الأجنحة الأوسع عند توفرها لحظة تسجيل الوصول.
                    </p>
                </div>

                {{-- Benefit 2 --}}
                <div class="card p-6 rounded-2xl border border-border-card text-center hover:border-accent hover:shadow-xl transition-all">
                    <div class="size-14 mx-auto rounded-2xl bg-accent/15 border border-accent/30 flex items-center justify-center text-2xl text-accent">
                        🥐
                    </div>
                    <h3 class="font-display text-base font-bold text-heading mt-4">إفطار ذواقة يومي لشخصين</h3>
                    <p class="mt-2 text-xs text-muted leading-relaxed">
                        إفطار عالمي طازج مشمول بالكامل طوال فترة إقامتك مع إمكانية تقديمه داخل الجناح.
                    </p>
                </div>

                {{-- Benefit 3 --}}
                <div class="card p-6 rounded-2xl border border-border-card text-center hover:border-accent hover:shadow-xl transition-all">
                    <div class="size-14 mx-auto rounded-2xl bg-accent/15 border border-accent/30 flex items-center justify-center text-2xl text-accent">
                        💎
                    </div>
                    <h3 class="font-display text-base font-bold text-heading mt-4">رصيد فندقي بقيمة 100$</h3>
                    <p class="mt-2 text-xs text-muted leading-relaxed">
                        رصيد معتمد يمكن استخدامه في جلسات السبا، العشاء الفاخر، أو خدمات الغرف الخاصة.
                    </p>
                </div>

                {{-- Benefit 4 --}}
                <div class="card p-6 rounded-2xl border border-border-card text-center hover:border-accent hover:shadow-xl transition-all">
                    <div class="size-14 mx-auto rounded-2xl bg-accent/15 border border-accent/30 flex items-center justify-center text-2xl text-accent">
                        🕒
                    </div>
                    <h3 class="font-display text-base font-bold text-heading mt-4">مرونة أوقات الدخول والخروج</h3>
                    <p class="mt-2 text-xs text-muted leading-relaxed">
                        تسجيل وصول مبكر ومغادرة متأخرة حتى الساعة 4:00 عصراً لتستمتع بكل دقيقة من رحلتك.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================
         06 — BESPOKE STAY INQUIRY & PRIVATE CONCIERGE CALLOUT
         ======================================================== --}}
    <section class="container-madar mb-16">
        <div class="relative overflow-hidden rounded-3xl bg-carbon text-white border border-border-card p-8 sm:p-12 lg:p-16">
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <x-responsive-image image="hero-cta" :alt="''" sizes="50vw" class="absolute -end-20 inset-y-0 w-1/2 object-cover opacity-20 hidden lg:block" />
                <div class="absolute inset-0 bg-gradient-to-r from-carbon via-carbon/90 to-transparent [dir=rtl]:bg-gradient-to-l"></div>
                <div class="absolute -start-32 -top-32 size-80 rounded-full border border-accent/10 bg-accent/5 blur-3xl"></div>
            </div>

            <div class="relative z-10 max-w-2xl">
                <span class="section-index !text-accent">04 · BESPOKE ACCOMMODATION</span>
                <h2 class="type-section mt-3 !text-white !text-2xl sm:!text-3xl">
                    هل تبحث عن فيلا خاصة، جزيرة معزولة، أو جناح رئاسي؟
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-white/80">
                    فريق كونسيرج مدار مستعد لتنظيم حجوزات الإقامة الخاصة، الفيلات العائلية الفاخرة، والإقامات الدبلوماسية بتكتم وأعلى درجات الخصوصية والأمان.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                        <a href="{{ route('contact.create') }}" class="btn-primary">
                            <span>تحدث مع مستشار الإقامة الخاص</span>
                            <span class="flip-icon" aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                        <a href="{{ route('booking.create', ['service_type' => 'hotel']) }}" class="btn border border-white/30 bg-white/5 px-6 py-3 text-sm font-bold text-white hover:border-accent hover:text-accent transition-all">
                            <span>تعبئة طلب حجز مخصص</span>
                        </a>
                    @endif
                </div>

                <div class="mt-6 flex items-center gap-3 text-xs text-white/60">
                    <span class="flex items-center gap-1">
                        <span class="size-1.5 rounded-full bg-emerald-400"></span>
                        <span>استجابة فورية خلال 30 دقيقة</span>
                    </span>
                    <span>·</span>
                    <span>استشارات إقامة مجانية بدون أي التزام</span>
                </div>
            </div>
        </div>
    </section>
@endsection
