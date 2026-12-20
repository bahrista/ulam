@extends('layouts.app')

@section('content')
    @php
        use App\Support\UlamContent;
        $firstChapter = $comproChapters[0] ?? null;
        $foodHeroImg = $site['assets']['food_hero'] ?? '/assets/images/Upload/food-hero.webp';
        $heroProducts = array_values(array_filter($products, fn (array $p): bool => ($p['tier'] ?? '') === 'hero'));
        $offlinePrimary = $site['offline_retail']['primary'] ?? ['Alfamart', 'Indomaret'];
        $offlineSupermarkets = $site['offline_retail']['supermarkets'] ?? ['Superindo', 'Tip Top', 'Hari-Hari', 'Hypermart'];
        $onlineMarkets = $site['online_markets'] ?? [];
        $chaptersJson = json_encode(array_map(fn (array $ch): array => [
            'img' => asset(ltrim($ch['img'], '/')),
            'time' => $ch['time'],
        ], $comproChapters));
    @endphp

    <div class="page-fade">
        {{-- 1. HERO SECTION (Mobile-first Bento Split on Soft Ice Canvas) --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-8 pt-6 pb-14 lg:pt-10 lg:pb-20">
            <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <span class="ulam-pill-dark px-4 py-1.5 text-[11px] sm:text-xs">
                        {{ __('site.hero.eyebrow') }}
                    </span>
                    <h1 class="text-3xl sm:text-5xl lg:text-[52px] font-display font-extrabold text-teal-dark leading-[1.12]">
                        {{ __('site.hero.headline') }}
                    </h1>
                    <p class="text-[16px] sm:text-[18px] text-muted leading-relaxed max-w-xl">
                        {{ __('site.hero.subtext') }}
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="#katalog-ulam" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-teal-primary hover:bg-teal-dark text-white font-bold text-[15px] transition-colors shadow-sm min-h-[48px]">
                            <span>{{ __('site.hero.cta1') }}</span>
                            <svg class="w-4 h-4 text-aqua" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/></svg>
                        </a>
                        <a href="#tempat-beli" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-aqua hover:bg-aqua-soft text-teal-dark font-extrabold text-[15px] transition-colors shadow-sm min-h-[48px]">
                            <span>{{ __('site.hero.cta2') }}</span>
                        </a>
                        <button type="button" id="hero-watch-compro" class="inline-flex items-center gap-2 px-4 py-3 rounded-full text-teal-primary hover:text-teal-dark font-bold text-sm transition-colors cursor-pointer min-h-[48px]">
                            <span class="w-7 h-7 rounded-full bg-aqua-soft flex items-center justify-center">
                                <svg class="w-3 h-3 fill-teal-dark ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                            <span>{{ __('site.hero.cta3') }}</span>
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-6 space-y-4">
                    <div class="rounded-[24px] overflow-hidden border-2 border-aqua bg-white shadow-[0_18px_40px_-20px_rgba(7,66,73,0.22)] aspect-[16/10] sm:aspect-[16/10]">
                        <x-media-image
                            :src="$foodHeroImg"
                            alt="Ulam Protein Perairan Nusantara"
                            class="w-full h-full object-cover"
                        />
                    </div>

                    {{-- Phase 1 Hero Product Strip (Clean & Uncluttered) --}}
                    <div class="space-y-2">
                        <p class="text-xs font-extrabold uppercase tracking-[0.12em] text-teal-primary px-1">
                            {{ __('site.hero.hero_strip_label') }}
                        </p>
                        <div class="grid grid-cols-3 gap-2.5 sm:gap-3">
                            @foreach ($heroProducts as $heroItem)
                                <a href="{{ route('products.show', ['slug' => $heroItem['slug']]) }}" class="group bg-white rounded-2xl border-[1.5px] border-aqua p-2.5 card-lift flex flex-col items-center text-center sm:flex-row sm:text-left gap-2 sm:gap-3">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden bg-canvas shrink-0">
                                        <x-media-image :src="$heroItem['img']" :alt="$heroItem['name']" class="w-full h-full object-cover img-zoom" />
                                    </div>
                                    <span class="font-display font-bold text-xs sm:text-sm text-teal-dark group-hover:text-teal-primary leading-tight">{{ $heroItem['name'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. VALUE PROPOSITION — KENAPA ULAM (1 Deep Teal Hero Card + 6 Bento Pillars) --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-8 py-14 lg:py-20">
            <div class="max-w-2xl space-y-3 mb-10">
                <span class="ulam-pill-soft px-3.5 py-1 text-[11px] uppercase tracking-[0.14em]">
                    {{ __('site.why_ulam.eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-4xl font-display font-extrabold text-teal-primary leading-tight">
                    {{ __('site.why_ulam.title') }}
                </h2>
                <p class="text-[16px] sm:text-[17px] text-muted leading-relaxed">
                    {{ __('site.why_ulam.subtitle') }}
                </p>
            </div>

            <div class="grid lg:grid-cols-12 gap-5 lg:gap-6 items-stretch">
                {{-- Hero Focus Card (Deep Teal #0b5f69) --}}
                <div class="lg:col-span-5 ulam-card-hero p-7 sm:p-9 flex flex-col justify-between gap-7">
                    <div class="space-y-4">
                        <span class="ulam-pill-accent px-3.5 py-1.5 text-xs">
                            {{ __('site.why_ulam.hero_badge') }}
                        </span>
                        <h3 class="text-2xl sm:text-3xl font-display font-extrabold text-white leading-tight">
                            {{ __('site.why_ulam.hero_title') }}
                        </h3>
                        <p class="text-[15px] text-aqua-pale leading-relaxed">
                            {{ __('site.why_ulam.hero_body') }}
                        </p>
                    </div>

                    <div class="space-y-5">
                        <div class="grid grid-cols-3 gap-3 pt-5 border-t border-aqua/30">
                            @foreach (__('site.why_ulam.hero_stats') as $stat)
                                <div>
                                    <div class="text-xl sm:text-2xl font-display font-extrabold text-aqua">{{ $stat['value'] }}</div>
                                    <div class="text-[11px] sm:text-xs text-aqua-pale leading-snug mt-0.5">{{ $stat['label'] }}</div>
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ route('about') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-aqua hover:bg-aqua-soft text-teal-dark font-extrabold text-sm transition-colors w-full sm:w-auto min-h-[44px]">
                            <span>{{ __('site.why_ulam.hero_cta') }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                {{-- 6 Pillars Grid (Alternating White & Soft Aqua #cfeff0 with Aqua Border) --}}
                <div class="lg:col-span-7 grid sm:grid-cols-2 gap-4 sm:gap-5">
                    @foreach (__('site.why_ulam.pillars') as $index => $pillar)
                        @php $isSoft = in_array($index, [1, 2, 5], true); @endphp
                        <div class="{{ $isSoft ? 'ulam-card-soft' : 'ulam-card' }} p-6 card-lift flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-3.5">
                                    <span class="ulam-pill-dark px-3 py-1 text-[11px]">{{ $pillar['num'] }}</span>
                                </div>
                                <h3 class="text-lg font-display font-extrabold text-teal-dark mb-1.5">{{ $pillar['title'] }}</h3>
                                <p class="text-[14.5px] text-ink/85 leading-relaxed">{{ $pillar['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 3. KATALOG ULAM (Hero Canned Tuna First + Supporting Portfolio) --}}
        <section id="katalog-ulam" class="py-14 lg:py-20 bg-white border-y border-aqua/45">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 mb-8">
                    <div class="max-w-2xl space-y-3">
                        <span class="ulam-pill-dark px-3.5 py-1 text-[11px]">
                            {{ __('site.catalog.eyebrow') }}
                        </span>
                        <h2 class="text-2xl sm:text-4xl font-display font-extrabold text-teal-primary leading-tight">
                            {{ __('site.catalog.title') }}
                        </h2>
                        <p class="text-[16px] sm:text-[17px] text-muted leading-relaxed">
                            {{ __('site.catalog.subtitle') }}
                        </p>
                    </div>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-teal-primary font-bold hover:text-teal-dark transition-colors shrink-0">
                        <span>{{ __('site.catalog.view_all') }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/></svg>
                    </a>
                </div>

                {{-- Interactive Filter Pills --}}
                <div class="flex flex-wrap gap-2 mb-8">
                    @foreach (__('site.home_filters') as $filterKey => $filterLabel)
                        <button
                            type="button"
                            data-home-filter="{{ $filterKey }}"
                            class="px-4 py-2 rounded-full text-sm font-bold transition-colors cursor-pointer border min-h-[40px] {{ $filterKey === 'all' ? 'bg-teal-primary text-white border-teal-primary hover:bg-teal-dark' : 'bg-white text-teal-dark border-aqua hover:bg-aqua-tint' }}"
                        >
                            {{ $filterLabel }}
                        </button>
                    @endforeach
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($products as $product)
                        @php $isHero = ($product['tier'] ?? '') === 'hero'; @endphp
                        <a
                            href="{{ route('products.show', ['slug' => $product['slug']]) }}"
                            data-home-product-card
                            data-category="{{ $product['category'] }}"
                            class="group {{ $isHero ? 'ulam-card' : 'bg-canvas border-[1.5px] border-aqua/75 rounded-[22px]' }} overflow-hidden card-lift flex flex-col"
                        >
                            <div class="aspect-[4/3] overflow-hidden bg-canvas relative">
                                <x-media-image :src="$product['img']" :alt="$product['name']" class="w-full h-full object-cover img-zoom" />
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[11px] font-bold shadow-sm {{ $isHero ? 'bg-aqua text-teal-dark' : 'bg-aqua-tint text-teal-dark border border-aqua/70' }}">
                                    {{ UlamContent::tr($product['badge']) }}
                                </span>
                            </div>
                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <p class="text-xs font-bold text-teal-primary mb-1">{{ UlamContent::tr($product['category_label']) }}</p>
                                    <h3 class="text-lg font-display font-extrabold text-teal-dark group-hover:text-teal-primary transition-colors">{{ $product['name'] }}</h3>
                                    <p class="text-xs text-muted mt-1">{{ UlamContent::tr($product['spec_short']) }}</p>
                                </div>
                                <div class="mt-4 pt-3.5 border-t border-aqua/40 flex items-center justify-between text-sm font-bold text-teal-primary group-hover:text-teal-dark">
                                    <span>{{ __('site.catalog.view_detail') }}</span>
                                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/></svg>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 4. TEMPAT BELI — SPLIT BENTO (Offline Retail + Online Market) --}}
        <section id="tempat-beli" class="max-w-7xl mx-auto px-4 sm:px-8 py-14 lg:py-20">
            <div class="max-w-2xl space-y-3 mb-10">
                <span class="ulam-pill-accent px-3.5 py-1 text-[11px] uppercase tracking-[0.14em]">
                    {{ __('site.where_to_buy.eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-4xl font-display font-extrabold text-teal-primary leading-tight">
                    {{ __('site.where_to_buy.title') }}
                </h2>
                <p class="text-[16px] sm:text-[17px] text-muted leading-relaxed">
                    {{ __('site.where_to_buy.subtitle') }}
                </p>
            </div>

            <div class="grid lg:grid-cols-12 gap-6 items-stretch">
                {{-- Offline Retail Card (White + Aqua Border) --}}
                <div class="lg:col-span-7 ulam-card p-6 sm:p-9 flex flex-col justify-between gap-6">
                    <div class="space-y-3">
                        <span class="ulam-pill-soft px-3.5 py-1 text-[11px] uppercase tracking-[0.14em]">
                            {{ __('site.where_to_buy.offline_eyebrow') }}
                        </span>
                        <h3 class="text-2xl font-display font-extrabold text-teal-dark">
                            {{ __('site.where_to_buy.offline_title') }}
                        </h3>
                        <p class="text-[15px] text-muted leading-relaxed">
                            {{ __('site.where_to_buy.offline_desc') }}
                        </p>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.12em] text-teal-primary mb-2.5">
                                {{ __('site.where_to_buy.primary_badge') }}
                            </p>
                            <div class="grid sm:grid-cols-2 gap-3">
                                @foreach ($offlinePrimary as $store)
                                    <div class="bg-aqua-soft border-2 border-aqua rounded-2xl px-5 py-4 flex items-center justify-between">
                                        <span class="font-display font-extrabold text-lg text-teal-dark">{{ $store }}</span>
                                        <span class="w-7 h-7 rounded-full bg-teal-primary text-aqua flex items-center justify-center text-xs font-bold" aria-hidden="true">★</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.12em] text-muted mb-2.5">
                                {{ __('site.where_to_buy.supermarket_label') }}
                            </p>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                @foreach ($offlineSupermarkets as $market)
                                    <div class="bg-canvas border border-aqua/70 rounded-xl px-3.5 py-3 text-center font-display font-bold text-sm text-teal-dark">
                                        {{ $market }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Online Market Hero Card (Deep Teal #0b5f69) --}}
                <div class="lg:col-span-5 ulam-card-hero p-6 sm:p-9 flex flex-col justify-between gap-6">
                    <div class="space-y-3">
                        <span class="ulam-pill-accent px-3.5 py-1 text-[11px] uppercase tracking-[0.14em]">
                            {{ __('site.where_to_buy.online_eyebrow') }}
                        </span>
                        <h3 class="text-2xl font-display font-extrabold text-white">
                            {{ __('site.where_to_buy.online_title') }}
                        </h3>
                        <p class="text-[15px] text-aqua-pale leading-relaxed">
                            {{ __('site.where_to_buy.online_desc') }}
                        </p>
                    </div>

                    <div class="space-y-3">
                        @foreach ($onlineMarkets as $om)
                            <a href="{{ $om['url'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl bg-white/10 hover:bg-aqua text-white hover:text-teal-dark border border-aqua/35 transition-colors group">
                                <div class="min-w-0">
                                    <p class="font-display font-extrabold text-base leading-tight">{{ $om['name'] }}</p>
                                    <p class="text-xs text-aqua-pale group-hover:text-teal-dark/85 truncate mt-0.5">{{ $om['handle'] }}</p>
                                </div>
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                            </a>
                        @endforeach
                        <a href="{{ route('products.index', ['category' => 'canned-tuna']) }}" class="mt-2 inline-flex items-center justify-center gap-2 w-full px-6 py-3.5 rounded-full bg-aqua hover:bg-aqua-soft text-teal-dark font-extrabold text-sm transition-colors min-h-[48px]">
                            <span>{{ __('site.where_to_buy.online_cta') }}</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Sleek B2B HoReCa Bar --}}
            <div class="mt-5 ulam-card-soft px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p class="text-sm sm:text-[15px] font-semibold text-teal-dark">{{ __('site.where_to_buy.b2b_text') }}</p>
                <a href="{{ route('partner', ['type' => 'horeca']) }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-teal-primary hover:bg-teal-dark text-white text-sm font-bold transition-colors shrink-0 min-h-[44px]">
                    <span>{{ __('site.where_to_buy.b2b_cta') }}</span>
                    <svg class="w-4 h-4 text-aqua" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
            </div>
        </section>

        {{-- 5. DAPUR ULAM & CERITA ULAMARA --}}
        <section class="py-14 lg:py-20 bg-white border-y border-aqua/45">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                {{-- Dapur Ulam Recipes --}}
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-10">
                    <div class="max-w-2xl space-y-3">
                        <span class="ulam-pill-dark px-3.5 py-1 text-[11px]">
                            {{ __('site.dapur_ulam.eyebrow') }}
                        </span>
                        <h2 class="text-2xl sm:text-4xl font-display font-extrabold text-teal-primary leading-tight">
                            {{ __('site.dapur_ulam.title') }}
                        </h2>
                        <p class="text-[16px] sm:text-[17px] text-muted leading-relaxed">
                            {{ __('site.dapur_ulam.subtitle') }}
                        </p>
                    </div>
                    <a href="{{ route('insight.recipes.index') }}" class="inline-flex items-center gap-2 text-teal-primary font-bold hover:text-teal-dark transition-colors shrink-0">
                        <span>{{ __('site.dapur_ulam.view_all') }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <div class="grid md:grid-cols-3 gap-6 mb-14">
                    @foreach ($recipes as $recipe)
                        <a href="{{ route('insight.recipes.show', ['slug' => $recipe['slug']]) }}" class="group ulam-card overflow-hidden card-lift flex flex-col">
                            <div class="aspect-[16/10] overflow-hidden bg-canvas">
                                <x-media-image :src="$recipe['img']" :alt="UlamContent::tr($recipe['title'])" class="w-full h-full object-cover img-zoom" />
                            </div>
                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div class="space-y-2.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if (! empty($recipe['tag']))
                                            <span class="ulam-pill-soft px-3 py-1 text-[11px]">{{ UlamContent::tr($recipe['tag']) }}</span>
                                        @endif
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-muted">{{ UlamContent::tr($recipe['time']) }}</span>
                                    </div>
                                    <h3 class="text-xl font-display font-extrabold text-teal-dark group-hover:text-teal-primary transition-colors">{{ UlamContent::tr($recipe['title']) }}</h3>
                                    <p class="text-[14.5px] text-muted leading-relaxed">{{ UlamContent::tr($recipe['summary']) }}</p>
                                </div>
                                <div class="mt-5 pt-4 border-t border-aqua/40 text-sm font-bold text-teal-primary group-hover:text-teal-dark">
                                    {{ __('site.dapur_ulam.read_recipe') }} &rarr;
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- Cerita Ulamara Bento Strip --}}
                <div class="space-y-6">
                    <div class="space-y-2">
                        <span class="ulam-pill-soft px-3.5 py-1 text-[11px] uppercase tracking-[0.14em]">
                            {{ __('site.cerita_ulamara.eyebrow') }}
                        </span>
                        <h3 class="text-2xl sm:text-3xl font-display font-extrabold text-teal-primary">
                            {{ __('site.cerita_ulamara.title') }}
                        </h3>
                    </div>

                    <div class="grid md:grid-cols-3 gap-5 items-stretch">
                        @foreach (__('site.cerita_ulamara.items') as $idx => $story)
                            <div class="{{ $idx === 1 ? 'ulam-card-soft' : 'ulam-card' }} p-6 sm:p-7 flex flex-col justify-between gap-5">
                                <p class="text-[15.5px] text-ink leading-relaxed font-medium">{{ $story['quote'] }}</p>
                                <div class="pt-4 border-t border-aqua/60 flex items-center justify-between gap-3">
                                    <div>
                                        <p class="font-display font-extrabold text-sm text-teal-dark">{{ $story['name'] }}</p>
                                        <p class="text-xs text-muted">{{ $story['role'] }}</p>
                                    </div>
                                    <span class="ulam-pill-accent px-3 py-1 text-[11px] shrink-0">{{ $story['product'] }}</span>
                                </div>
                            </div>
                        @endforeach

                        {{-- Deep Teal Nutrition Highlight Card --}}
                        <div class="ulam-card-hero p-6 sm:p-7 flex flex-col justify-between gap-4">
                            <div class="space-y-2.5">
                                <span class="ulam-pill-accent px-3 py-1 text-[11px]">{{ __('site.cerita_ulamara.nutrition_badge') }}</span>
                                <div class="text-3xl font-display font-extrabold text-aqua">{{ __('site.cerita_ulamara.nutrition_value') }}</div>
                                <h4 class="text-lg font-display font-bold text-white leading-snug">{{ __('site.cerita_ulamara.nutrition_title') }}</h4>
                                <p class="text-sm text-aqua-pale leading-relaxed">{{ __('site.cerita_ulamara.nutrition_body') }}</p>
                            </div>
                            <a href="{{ route('insight.articles.index') }}" class="inline-flex items-center gap-2 text-aqua hover:text-white font-bold text-sm transition-colors">
                                <span>{{ __('site.cerita_ulamara.nutrition_cta') }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 6. DI BALIK ULAM — VIDEO PROFIL & PESAN PIMPINAN --}}
        <section id="compro-video-section" class="max-w-7xl mx-auto px-4 sm:px-8 py-14 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                @if ($comproVideoUrl)
                    <div class="aspect-video w-full rounded-[24px] overflow-hidden bg-teal-dark border-2 border-aqua shadow-lg">
                        <video
                            class="w-full h-full object-cover"
                            controls
                            playsinline
                            preload="metadata"
                            poster="{{ $firstChapter ? asset(ltrim($firstChapter['img'], '/')) : '' }}"
                        >
                            <source src="{{ asset(ltrim($comproVideoUrl, '/')) }}" />
                        </video>
                    </div>
                @else
                    <div
                        id="compro-preview-player"
                        data-chapters="{{ $chaptersJson }}"
                        data-play-label="{{ __('site.compro.play') }}"
                        data-pause-label="{{ __('site.compro.pause') }}"
                        class="aspect-video w-full rounded-[24px] overflow-hidden bg-teal-dark border-2 border-aqua relative flex flex-col justify-between shadow-lg"
                    >
                        @if ($firstChapter && UlamContent::assetExists($firstChapter['img']))
                            <img
                                id="compro-poster"
                                src="{{ asset(ltrim($firstChapter['img'], '/')) }}"
                                alt="{{ __('site.compro.eyebrow') }}"
                                class="absolute inset-0 w-full h-full object-cover opacity-80 transition-opacity duration-500"
                            />
                        @else
                            <div class="absolute inset-0 bg-gradient-to-br from-teal-dark via-teal-primary to-teal-primary/90"></div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-teal-dark/80 via-teal-dark/20 to-teal-dark/30"></div>

                        <div class="relative z-10 p-4 sm:p-6 flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-teal-dark/80 backdrop-blur-md text-white text-[11px] font-bold tracking-wide border border-aqua/40">
                                <span id="compro-status-dot" class="w-2 h-2 rounded-full bg-aqua-soft"></span>
                                {{ __('site.compro.eyebrow') }}
                            </span>
                            <span class="text-xs font-mono text-white bg-teal-dark/75 px-2.5 py-1 rounded-full border border-aqua/30">02:13</span>
                        </div>

                        <div class="relative z-10 flex justify-center my-auto">
                            <button type="button" id="compro-play-toggle" class="group inline-flex items-center gap-3 px-6 py-3.5 rounded-full bg-aqua hover:bg-white text-teal-dark font-extrabold text-sm sm:text-base shadow-xl transition-all cursor-pointer min-h-[48px]">
                                <span id="compro-play-icon" class="w-8 h-8 rounded-full bg-teal-dark text-aqua group-hover:bg-teal-primary group-hover:text-white flex items-center justify-center transition-colors">
                                    <svg class="w-3.5 h-3.5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </span>
                                <span id="compro-play-label">{{ __('site.compro.play') }}</span>
                            </button>
                        </div>

                        <div class="relative z-10 px-5 pb-4 sm:px-6 sm:pb-5">
                            <div class="w-full h-1.5 bg-white/30 rounded-full overflow-hidden">
                                <div id="compro-progress-bar" class="h-full bg-aqua transition-all duration-300" style="width: 18%"></div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="ulam-card p-7 sm:p-9 space-y-5">
                    <span class="ulam-pill-soft px-3.5 py-1 text-[11px] uppercase tracking-[0.14em]">
                        {{ __('site.ceo.eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-display font-extrabold text-teal-primary leading-tight">
                        {{ __('site.ceo.headline') }}
                    </h2>
                    <blockquote class="text-[16px] text-ink leading-[1.68]">
                        {{ __('site.ceo.quote') }}
                    </blockquote>
                    <div class="pt-4 border-t border-aqua/50 flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-full bg-teal-primary text-aqua font-display font-extrabold flex items-center justify-center text-xs shrink-0 border border-aqua/50">UL</div>
                        <div>
                            <p class="font-display font-bold text-teal-dark text-[15px]">{{ __('site.ceo.role') }}</p>
                            <p class="text-sm text-muted">{{ __('site.ceo.org') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 7. SKALA & KEPERCAYAAN (Deep Teal Band) --}}
        <section class="py-14 lg:py-20 bg-teal-primary text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div class="max-w-2xl space-y-3 mb-10">
                    <span class="ulam-pill-accent px-3.5 py-1 text-[11px] uppercase tracking-[0.14em]">
                        {{ __('site.impact.eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-display font-extrabold text-white">{{ __('site.impact.title') }}</h2>
                    <p class="text-[16px] sm:text-[17px] text-aqua-pale leading-relaxed">{{ __('site.impact.subtitle') }}</p>
                </div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                    @foreach (__('site.impact.stats') as $stat)
                        <div class="rounded-2xl bg-white/8 border border-aqua/35 p-5 sm:p-7">
                            <div class="text-3xl sm:text-5xl font-display font-extrabold text-aqua tracking-tight mb-1.5">{{ $stat['value'] }}</div>
                            <p class="text-sm sm:text-[15px] text-aqua-pale">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 8. CERTIFICATION & MEMBERSHIP --}}
        <section class="py-14 lg:py-20 bg-canvas border-b border-aqua/45">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div class="max-w-2xl space-y-3 mb-10">
                    <span class="ulam-pill-dark px-3.5 py-1 text-[11px]">
                        {{ __('site.cert.eyebrow') }}
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-display font-extrabold text-teal-primary">{{ __('site.cert.title') }}</h2>
                    <p class="text-[16px] sm:text-[17px] text-muted leading-relaxed">{{ __('site.cert.subtitle') }}</p>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-5">
                    @foreach ($certifications as $cert)
                        @php
                            $certLogo = $cert['logo'] ?? '/assets/images/Certifications/dummy.jpg';
                            if (! UlamContent::assetExists($certLogo)) {
                                $certLogo = '/assets/images/Certifications/dummy.jpg';
                            }
                        @endphp
                        <div class="bg-white rounded-[20px] overflow-hidden border-[1.5px] border-aqua card-lift flex flex-col">
                            <div class="aspect-[4/3] w-full bg-white border-b border-aqua/30 p-4 flex items-center justify-center overflow-hidden">
                                <x-media-image :src="$certLogo" :alt="$cert['code'].' — '.$cert['name']" class="w-full h-full object-contain" />
                            </div>
                            <div class="px-3.5 py-3 text-center">
                                <h3 class="text-sm sm:text-base font-display font-extrabold text-teal-primary leading-snug">{{ $cert['code'] }}</h3>
                                <p class="text-xs text-muted mt-0.5 leading-snug">{{ $cert['name'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 9. KABAR & CERITA ULAM --}}
        <section class="py-14 lg:py-20 bg-white border-b border-aqua/40">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-10">
                    <div class="max-w-2xl space-y-3">
                        <span class="ulam-pill-soft px-3.5 py-1 text-[11px] uppercase tracking-[0.14em]">
                            {{ __('site.insight_home.eyebrow') }}
                        </span>
                        <h2 class="text-2xl sm:text-4xl font-display font-extrabold text-teal-primary">{{ __('site.insight_home.title') }}</h2>
                        <p class="text-[16px] sm:text-[17px] text-muted leading-relaxed">{{ __('site.insight_home.subtitle') }}</p>
                    </div>
                    <div class="flex flex-wrap gap-2.5">
                        <a href="{{ route('insight.sustainability') }}" class="px-5 py-2.5 rounded-full bg-aqua-soft text-teal-dark font-bold text-sm hover:bg-aqua transition-colors min-h-[44px] inline-flex items-center">{{ __('site.insight_home.sustainability_btn') }}</a>
                        <a href="{{ route('insight.articles.index') }}" class="px-5 py-2.5 rounded-full bg-white border-[1.5px] border-aqua text-teal-dark font-bold text-sm hover:bg-aqua-tint transition-colors min-h-[44px] inline-flex items-center">{{ __('site.insight_home.all_articles_btn') }}</a>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    @foreach ($articles as $article)
                        <a href="{{ route('insight.articles.show', ['slug' => $article['slug']]) }}" class="group ulam-card overflow-hidden card-lift flex flex-col">
                            <div class="aspect-[16/10] overflow-hidden bg-canvas">
                                <x-media-image :src="$article['img']" :alt="UlamContent::tr($article['title'])" class="w-full h-full object-cover img-zoom" />
                            </div>
                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                        <span class="ulam-pill-soft px-3 py-1 text-[11px] uppercase tracking-wide">{{ UlamContent::tr($article['tag']) }}</span>
                                        <span class="text-xs text-muted font-medium">{{ $article['date'] }}</span>
                                    </div>
                                    <h3 class="text-lg sm:text-xl font-display font-extrabold text-teal-dark group-hover:text-teal-primary transition-colors mb-2.5 leading-snug">{{ UlamContent::tr($article['title']) }}</h3>
                                    <p class="text-[14.5px] text-muted leading-relaxed">{{ UlamContent::tr($article['excerpt']) }}</p>
                                </div>
                                <div class="mt-5 pt-4 border-t border-aqua/40 text-sm font-bold text-teal-primary group-hover:text-teal-dark">
                                    {{ __('site.insight_home.read_more') }} &rarr;
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        @include('partials.lead-banner')
    </div>
@endsection
