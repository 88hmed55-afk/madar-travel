@extends('layouts.app')

@include('components.helpers')

@section('title', madar_field($package, 'title'))

@section('content')
    @php
        $title = madar_field($package, 'title');
        $summary = madar_field($package, 'summary', app()->getLocale(), '');
        $description = madar_field($package, 'description', app()->getLocale(), '');

        $cover = '';
        $gallery = [];
        foreach (($package->media ?? collect()) as $pivot) {
            $url = madar_media_url($pivot->media ?? null);
            if ($url === '') { continue; }
            $gallery[] = $url;
            if ($cover === '' || $pivot->is_cover) { $cover = $url; }
        }
        if ($cover === '' && $package->destination) {
            $cover = madar_media_url($package->destination->coverMedia ?? null);
        }

        $departureList = is_iterable($departures ?? []) ? collect($departures) : collect();
        $firstDeparture = $departureList->first();
        $bookingUrl = route('booking.create', ['service_type' => 'package', 'service_ref_id' => $package->id]);

        $faqItems = [];
        foreach (($faq ?? []) as $faqItem) {
            $faqItems[] = [
                'question' => madar_field($faqItem, 'question'),
                'answer' => madar_field($faqItem, 'answer', app()->getLocale(), ''),
            ];
        }

        $availableFor = function ($departure): int {
            $rows = isset($departure->inventory) && is_iterable($departure->inventory)
                ? collect($departure->inventory)
                : (isset($departure->inventory) ? collect([$departure->inventory]) : collect());
            $total = (int) $rows->sum('total_capacity');
            $held = (int) $rows->sum('held_count');
            $confirmed = (int) $rows->sum('confirmed_count');

            return max(0, $total - $held - $confirmed);
        };
    @endphp

    {{-- Cinematic Package Hero --}}
    <section class="relative isolate overflow-hidden bg-carbon text-white">
        <div class="absolute inset-0 -z-20 overflow-hidden" aria-hidden="true">
            @if ($cover)
                <img src="{{ $cover }}" alt="{{ $title }}" class="size-full object-cover opacity-45 scale-105 transition-transform duration-1000">
            @else
                <div class="size-full bg-gradient-to-br from-carbon via-surface to-carbon"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/75 to-carbon/30"></div>
        </div>

        <div class="container-madar relative z-10 py-16 sm:py-24">
            <div class="flex flex-wrap items-center gap-3">
                <div class="inline-flex items-center gap-2 rounded-full border border-accent/40 bg-surface/60 px-3.5 py-1 text-[11px] font-bold uppercase tracking-widest text-accent backdrop-blur-md">
                    <span class="relative flex size-2">
                        <span class="absolute inline-flex size-full animate-ping rounded-full bg-accent opacity-75"></span>
                        <span class="relative inline-flex size-2 rounded-full bg-accent"></span>
                    </span>
                    <span>{{ __('messages.nav.packages') }}</span>
                </div>

                @if ($package->destination)
                    <span class="rounded-full border border-white/20 bg-white/10 px-3.5 py-1 text-xs font-semibold text-white backdrop-blur-md">
                        {{ madar_field($package->destination, 'title') }}
                    </span>
                @endif
                <span class="rounded-full border border-white/20 bg-white/10 px-3.5 py-1 text-xs font-mono text-white/80 backdrop-blur-md">
                    {{ __('messages.packages.code') }}: {{ $package->code }}
                </span>
            </div>

            <h1 class="mt-4 max-w-4xl font-display text-3xl font-black text-white sm:text-5xl lg:text-6xl tracking-tight">
                {{ $title }}
            </h1>

            @if ($summary !== '')
                <p class="mt-4 max-w-3xl text-base leading-relaxed text-white/85 sm:text-lg">
                    {{ $summary }}
                </p>
            @endif

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <span class="chip !border-white/20 !bg-white/10 !text-white !py-1.5 !px-4">
                    <svg class="size-4 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    {{ $package->duration_days }} {{ __('messages.common.days') }} / {{ $package->duration_nights }} {{ __('messages.packages.nights') }}
                </span>
                <span class="chip !border-white/20 !bg-white/10 !text-white !py-1.5 !px-4">
                    <svg class="size-4 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    ضمان أفضل تنسيق وتأكيد فوري
                </span>
            </div>
        </div>
    </section>

    {{-- Gallery Strip --}}
    @if (count($gallery))
        <div class="container-madar -mt-8 relative z-20">
            <div class="grid gap-4 sm:grid-cols-3">
                @foreach (array_slice($gallery, 0, 3) as $image)
                    <div class="h-44 sm:h-56 overflow-hidden rounded-2xl border-2 border-border-card bg-surface shadow-lg group">
                        <img src="{{ $image }}" alt="{{ $title }}" loading="lazy" decoding="async"
                             class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Package Details and Interactive Booking Container --}}
    <div class="container-madar grid gap-10 py-12 lg:grid-cols-[1fr_24rem] sm:py-16"
         x-data="{ departureId: {{ (int) ($firstDeparture->id ?? 0) }}, travelers: 1 }">
        <div class="min-w-0 space-y-12">

            {{-- Overview --}}
            @if ($description !== '')
                <section class="card p-7 sm:p-10 border border-border-card bg-surface shadow-sm">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="size-2 rounded-full bg-accent"></span>
                        <h2 class="font-display text-2xl font-black text-heading">{{ __('messages.common.overview') }}</h2>
                    </div>
                    <div class="prose max-w-none text-body leading-relaxed whitespace-pre-line text-sm sm:text-base">
                        {{ $description }}
                    </div>
                </section>
            @endif

            {{-- Itinerary Timeline --}}
            <section class="card p-7 sm:p-10 border border-border-card bg-surface shadow-sm">
                <div class="flex items-center justify-between mb-8 pb-4 border-b border-border-subtle">
                    <div class="flex items-center gap-3">
                        <span class="size-2 rounded-full bg-accent"></span>
                        <h2 class="font-display text-2xl font-black text-heading">{{ __('messages.packages.itinerary.title') }}</h2>
                    </div>
                    <span class="text-xs font-bold text-accent">{{ $package->duration_days }} أيام استثنائية</span>
                </div>

                <div class="space-y-8">
                    @forelse ($itinerary ?? [] as $day)
                        <div class="relative ps-8 before:absolute before:start-0 before:top-2 before:size-4 before:rounded-full before:border-4 before:border-surface before:bg-accent border-s border-border-subtle pb-6 last:border-s-0 last:pb-0">
                            <div class="inline-flex items-center gap-2 rounded-full bg-accent/15 px-3 py-0.5 text-[11px] font-bold text-accent">
                                {{ __('messages.common.days') }} {{ $day->day_no }}
                            </div>
                            <h3 class="mt-2 text-lg font-bold text-heading">{{ madar_field($day, 'title') }}</h3>
                            @php $dayDescription = madar_field($day, 'description', app()->getLocale(), ''); @endphp
                            @if ($dayDescription !== '')
                                <p class="mt-2 text-sm leading-relaxed text-body">{{ $dayDescription }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-muted">{{ __('messages.common.no_data') }}</p>
                    @endforelse
                </div>
            </section>

            {{-- Inclusions & Exclusions Matrix --}}
            <section class="grid gap-6 sm:grid-cols-2">
                <div class="card p-6 border border-border-card bg-surface shadow-sm">
                    <h3 class="font-display text-base font-bold text-heading flex items-center gap-2 mb-4 text-emerald-500">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>{{ __('messages.packages.included') }}</span>
                    </h3>
                    <ul class="space-y-2.5 text-xs text-body">
                        @forelse ($package->inclusions ?? [] as $inc)
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>{{ is_string($inc) ? $inc : madar_field($inc, 'title', app()->getLocale(), (string) $inc) }}</span>
                            </li>
                        @empty
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>إقامة فندقية فاخرة مع الإفطار اليومي</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>جميع التنقلات بسيارات خاصة وسائق محترف</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>جولات سياحية بصحبة مرشد خبير معتمد</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>رسوم دخول جميع المعالم المذكورة بالبرنامج</span>
                            </li>
                        @endforelse
                    </ul>
                </div>

                <div class="card p-6 border border-border-card bg-surface shadow-sm">
                    <h3 class="font-display text-base font-bold text-heading flex items-center gap-2 mb-4 text-red-500">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        <span>{{ __('messages.packages.excluded') }}</span>
                    </h3>
                    <ul class="space-y-2.5 text-xs text-body">
                        @forelse ($package->exclusions ?? [] as $exc)
                            <li class="flex items-start gap-2">
                                <span class="text-red-500 font-bold">✕</span>
                                <span>{{ is_string($exc) ? $exc : madar_field($exc, 'title', app()->getLocale(), (string) $exc) }}</span>
                            </li>
                        @empty
                            <li class="flex items-start gap-2">
                                <span class="text-red-500 font-bold">✕</span>
                                <span>تذاكر الطيران الدولي (يمكن إضافتها عند الطلب)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-red-500 font-bold">✕</span>
                                <span>المصاريف والطلبات الشخصية والأنشطة الاختيارية</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-red-500 font-bold">✕</span>
                                <span>التأمين الطبي الدولي (متوفر كإضافة اختيارية)</span>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </section>

            {{-- Policy & FAQs --}}
            @if (count($faqItems))
                <section class="space-y-6">
                    <h2 class="font-display text-2xl font-black text-heading">{{ __('messages.common.faq') }}</h2>
                    <x-accordion :items="$faqItems" />
                </section>
            @endif
        </div>

        {{-- Interactive Sticky Booking Pod --}}
        <aside class="space-y-6">
            <div class="card p-6 sm:p-7 border border-border-card bg-surface shadow-xl sticky top-24">
                <div class="flex items-center justify-between pb-4 border-b border-border-subtle">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-muted">{{ __('messages.common.price_from') }}</span>
                        <div class="mt-1">
                            <span class="text-2xl font-black text-heading">
                                @if ($firstDeparture && isset($firstDeparture->prices) && count($firstDeparture->prices))
                                    {{ madar_money($firstDeparture->prices[0]->price, $firstDeparture->prices[0]->currency?->code ?? 'YER') }}
                                @else
                                    {{ __('messages.common.price_on_request') }}
                                @endif
                            </span>
                            <span class="text-[11px] text-muted block">{{ __('messages.common.per_person') }}</span>
                        </div>
                    </div>
                    <span class="inline-flex size-10 items-center justify-center rounded-xl bg-accent/15 text-accent font-bold">
                        ✦
                    </span>
                </div>

                {{-- Departures Selector --}}
                <div class="mt-6">
                    <label class="control-label mb-2 block font-bold text-xs text-heading">اختر موعد الانطلاق:</label>
                    <div class="space-y-2.5 max-h-56 overflow-y-auto pr-1">
                        @forelse ($departureList as $dep)
                            @php
                                $seats = $availableFor($dep);
                                $depPrice = isset($dep->prices) && count($dep->prices) ? $dep->prices[0] : null;
                            @endphp
                            <label class="flex items-center justify-between p-3 rounded-xl border cursor-pointer transition-all duration-200"
                                   :class="departureId === {{ $dep->id }} ? 'border-accent bg-accent/10 shadow-sm' : 'border-border-card bg-canvas/40 hover:border-accent/40'">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" name="selected_departure" value="{{ $dep->id }}"
                                           x-model.number="departureId" class="size-4 text-accent focus:ring-accent">
                                    <div>
                                        <span class="block text-xs font-bold text-heading">{{ madar_date_label($dep->starts_at) }}</span>
                                        <span class="block text-[10px] text-muted">إلى {{ madar_date_label($dep->ends_at) }}</span>
                                    </div>
                                </div>
                                <div class="text-end">
                                    @if ($depPrice)
                                        <span class="block text-xs font-bold text-accent">{{ madar_money($depPrice->price, $depPrice->currency?->code) }}</span>
                                    @endif
                                    <span class="text-[10px] {{ $seats > 0 ? 'text-emerald-600' : 'text-red-500' }}">
                                        {{ $seats > 0 ? $seats . ' مقاعد متاحة' : 'مكتمل' }}
                                    </span>
                                </div>
                            </label>
                        @empty
                            <p class="text-xs text-muted">لا توجد مواعيد مجدولة حالياً، يرجى طلب رحلة مخصصة.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Travelers Counter --}}
                <div class="mt-6">
                    <label class="control-label mb-2 block font-bold text-xs text-heading">عدد المسافرين:</label>
                    <div class="flex items-center justify-between rounded-xl border border-border-card p-2 bg-canvas/40">
                        <button type="button" x-on:click="if (travelers > 1) travelers--"
                                class="size-9 rounded-lg border border-border-card bg-surface font-bold text-heading hover:border-accent hover:text-accent cursor-pointer">-</button>
                        <span class="font-bold text-sm text-heading" x-text="travelers + ' مسافر'">1 مسافر</span>
                        <button type="button" x-on:click="travelers++"
                                class="size-9 rounded-lg border border-border-card bg-surface font-bold text-heading hover:border-accent hover:text-accent cursor-pointer">+</button>
                    </div>
                </div>

                {{-- Booking Action Button --}}
                <div class="mt-6 pt-5 border-t border-border-subtle">
                    <a x-bind:href="'{{ $bookingUrl }}' + (departureId ? '&departure_id=' + departureId : '') + '&travelers=' + travelers"
                       class="btn-primary w-full text-center block py-3.5">
                        <span>احجز هذه الرحلة الآن</span>
                        <span class="flip-icon" aria-hidden="true">&rarr;</span>
                    </a>

                    <a href="{{ route('contact.create') }}" class="btn-ghost w-full text-center block mt-3 text-xs">
                        طلب تعديل خاص على البرنامج
                    </a>
                </div>

                {{-- Guaranteed Quality Badges --}}
                <div class="mt-6 pt-5 border-t border-border-subtle flex items-center justify-around text-center text-[10px] text-muted">
                    <div>
                        <span class="block text-base text-accent mb-0.5">🔒</span>
                        <span>دفع آمن</span>
                    </div>
                    <div>
                        <span class="block text-base text-accent mb-0.5">✓</span>
                        <span>أسعار نهائية</span>
                    </div>
                    <div>
                        <span class="block text-base text-accent mb-0.5">⚡</span>
                        <span>تأكيد فوري</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
@endsection
