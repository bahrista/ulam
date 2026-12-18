@extends('layouts.app')

@section('content')
    @php
        use App\Support\UlamContent;
        $firstChapter = $comproChapters[0] ?? null;
        $heroImg = $site['assets']['hero_ocean'] ?? '/assets/images/Upload/hero-banner.jpg';
        $chaptersJson = json_encode(array_map(fn (array $ch): array => [
            'img' => asset(ltrim($ch['img'], '/')),
            'time' => $ch['time'],
        ], $comproChapters));
    @endphp

    <div class="page-fade">
        {{-- 1. HERO SECTION --}}
        <section class="max-w-7xl mx-auto px-5 sm:px-8 pt-6 pb-16 lg:pb-24">
            <div class="relative rounded-3xl sm:rounded-[36px] overflow-hidden bg-navy-900 shadow-lg aspect-[16/10] sm:aspect-[16/8.2] lg:aspect-[21/9.5]">
                <x-media-image
                    :src="$heroImg"
                    alt="Ulam Archipelago Waters"
                    class="w-full h-full object-cover object-center"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-navy-950/75 via-navy-950/20 to-transparent"></div>
            </div>

            <div class="relative z-10 -mt-12 sm:-mt-20 lg:-mt-24 mx-2 sm:mx-8 lg:mx-12 bg-white rounded-3xl p-6 sm:p-10 lg:p-12 shadow-[0_20px_50px_-20px_rgba(11,37,69,0.16)] border border-slate-100">
                <div class="grid lg:grid-cols-12 gap-6 lg:gap-10 items-end">
                    <div class="lg:col-span-8 space-y-4">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600">{{ __('site.hero.eyebrow') }}</p>
                        <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-display font-extrabold text-navy-900 leading-[1.14]">
                            {{ __('site.hero.headline') }}
                        </h1>
                    </div>
                    <div class="lg:col-span-4">
                        <p class="text-[16px] sm:text-[17px] text-slate-600 leading-relaxed">
                            {{ __('site.hero.subtext') }}
                        </p>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-slate-100 flex flex-wrap items-center gap-3 sm:gap-4">
                    <a href="{{ route('partner') }}" class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-navy-900 hover:bg-ocean-500 text-white font-semibold text-[15px] transition-colors shadow-sm">
                        <span>{{ __('site.hero.cta1') }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                    </a>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-mist hover:bg-ocean-50 text-navy-900 font-semibold text-[15px] border border-slate-200 transition-colors">
                        <span>{{ __('site.hero.cta2') }}</span>
                    </a>
                    <button type="button" id="hero-watch-compro" class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-full bg-white hover:bg-slate-50 text-ocean-600 font-semibold text-[15px] border border-ocean-200 transition-colors cursor-pointer">
                        <span class="w-6 h-6 rounded-full bg-ocean-100 flex items-center justify-center">
                            <svg class="w-3 h-3 fill-ocean-600 ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </span>
                        <span>{{ __('site.hero.cta3') }}</span>
                    </button>
                </div>
            </div>
        </section>

        {{-- 2. ABOUT ULAM --}}
        <section class="py-16 lg:py-24 bg-mist border-y border-slate-200/70">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">
                <div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                    <div class="lg:col-span-5 space-y-5">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600">{{ __('site.about_home.eyebrow') }}</p>
                        <h2 class="text-3xl sm:text-4xl font-display font-bold text-navy-900 leading-tight">{{ __('site.about_home.title') }}</h2>
                        <p class="text-[17px] text-slate-600 leading-relaxed">{{ __('site.about_home.body') }}</p>
                        <div class="pt-2">
                            <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-ocean-600 font-semibold text-[16px] hover:text-navy-900 transition-colors">
                                <span>{{ __('site.about_home.cta') }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                    <div class="lg:col-span-7 grid sm:grid-cols-2 gap-5">
                        @foreach (__('site.about_home.pillars') as $index => $pillar)
                            <div class="bg-white rounded-2xl p-6 sm:p-7 border border-slate-200/80 card-lift">
                                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-ocean-50 text-ocean-600 font-display font-bold text-sm mb-4">0{{ $index + 1 }}</span>
                                <h3 class="text-lg font-display font-bold text-navy-900 mb-2">{{ $pillar['title'] }}</h3>
                                <p class="text-[15px] text-slate-600 leading-relaxed">{{ $pillar['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. OFFICIAL COMPANY PROFILE VIDEO & CEO MESSAGE (50:50 WHITE BACKGROUND, 16:9 VIDEO) --}}
        <section id="compro-video-section" class="py-16 lg:py-24 bg-white">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                    {{-- Left 50%: Strict 16:9 Video --}}
                    @if ($comproVideoUrl)
                        <div class="aspect-video w-full rounded-3xl overflow-hidden bg-navy-950 shadow-lg">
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
                            class="aspect-video w-full rounded-3xl overflow-hidden bg-navy-950 relative flex flex-col justify-between shadow-lg"
                        >
                            @if ($firstChapter && UlamContent::assetExists($firstChapter['img']))
                                <img
                                    id="compro-poster"
                                    src="{{ asset(ltrim($firstChapter['img'], '/')) }}"
                                    alt="{{ __('site.compro.eyebrow') }}"
                                    class="absolute inset-0 w-full h-full object-cover opacity-85 transition-opacity duration-500"
                                />
                            @else
                                <div class="absolute inset-0 bg-gradient-to-br from-navy-950 via-navy-900 to-ocean-600"></div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-navy-950/75 via-navy-950/15 to-navy-950/25"></div>

                            <div class="relative z-10 p-4 sm:p-6 flex items-center justify-between">
                                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-black/50 backdrop-blur-md text-white text-[11px] font-semibold tracking-wide">
                                    <span id="compro-status-dot" class="w-2 h-2 rounded-full bg-gold-500"></span>
                                    {{ __('site.compro.eyebrow') }}
                                </span>
                                <span class="text-xs font-mono text-white/90 bg-black/45 px-2.5 py-1 rounded-full">02:13</span>
                            </div>

                            <div class="relative z-10 flex justify-center my-auto">
                                <button type="button" id="compro-play-toggle" class="group inline-flex items-center gap-3 px-6 py-3.5 rounded-full bg-white/95 hover:bg-ocean-500 hover:text-white text-navy-900 font-semibold text-sm sm:text-base shadow-xl transition-all cursor-pointer">
                                    <span id="compro-play-icon" class="w-8 h-8 rounded-full bg-navy-900 text-white group-hover:bg-white group-hover:text-ocean-600 flex items-center justify-center transition-colors">
                                        <svg class="w-3.5 h-3.5 fill-current ml-0.5" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                    </span>
                                    <span id="compro-play-label">{{ __('site.compro.play') }}</span>
                                </button>
                            </div>

                            <div class="relative z-10 px-5 pb-4 sm:px-6 sm:pb-5">
                                <div class="w-full h-1.5 bg-white/25 rounded-full overflow-hidden">
                                    <div id="compro-progress-bar" class="h-full bg-ocean-400 transition-all duration-300" style="width: 18%"></div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Right 50%: Concise CEO Message --}}
                    <div class="space-y-5 lg:pl-2">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600">{{ __('site.ceo.eyebrow') }}</p>
                        <h2 class="text-2xl sm:text-3xl font-display font-bold text-navy-900 leading-tight">
                            {{ __('site.ceo.headline') }}
                        </h2>
                        <blockquote class="text-[17px] text-slate-600 leading-[1.7]">
                            {{ __('site.ceo.quote') }}
                        </blockquote>
                        <div class="pt-4 border-t border-slate-200 flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-full bg-navy-900 text-white font-display font-bold flex items-center justify-center text-xs shrink-0">UL</div>
                            <div>
                                <p class="font-display font-bold text-navy-900 text-[15px]">{{ __('site.ceo.role') }}</p>
                                <p class="text-sm text-slate-500">{{ __('site.ceo.org') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 4. OUR IMPACT --}}
        <section class="py-16 lg:py-24 bg-navy-900 text-white">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">
                <div class="max-w-2xl space-y-3 mb-12">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-400">{{ __('site.impact.eyebrow') }}</p>
                    <h2 class="text-3xl sm:text-4xl font-display font-bold">{{ __('site.impact.title') }}</h2>
                    <p class="text-[17px] text-slate-300 leading-relaxed">{{ __('site.impact.subtitle') }}</p>
                </div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
                    @foreach (__('site.impact.stats') as $stat)
                        <div class="rounded-2xl bg-white/5 border border-white/10 p-6 sm:p-8">
                            <div class="text-4xl sm:text-5xl font-display font-extrabold text-white tracking-tight mb-2">{{ $stat['value'] }}</div>
                            <p class="text-[15px] text-slate-300">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 5. OUR PRODUCT --}}
        <section class="py-16 lg:py-24 bg-white">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
                    <div class="max-w-2xl space-y-3">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600">{{ __('site.product_home.eyebrow') }}</p>
                        <h2 class="text-3xl sm:text-4xl font-display font-bold text-navy-900">{{ __('site.product_home.title') }}</h2>
                        <p class="text-[17px] text-slate-600 leading-relaxed">{{ __('site.product_home.subtitle') }}</p>
                    </div>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-ocean-600 font-semibold hover:text-navy-900 transition-colors">
                        <span>{{ __('site.product_home.view_all') }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/></svg>
                    </a>
                </div>

                {{-- Filter Pills --}}
                <div class="flex flex-wrap gap-2 mb-8">
                    @foreach (__('site.home_filters') as $filterKey => $filterLabel)
                        <button
                            type="button"
                            data-home-filter="{{ $filterKey }}"
                            class="px-4 py-2 rounded-full text-sm font-semibold transition-colors cursor-pointer {{ $filterKey === 'all' ? 'bg-navy-900 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:border-ocean-500' }}"
                        >
                            {{ $filterLabel }}
                        </button>
                    @endforeach
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($products as $product)
                        <a href="{{ route('products.show', ['slug' => $product['slug']]) }}" data-home-product-card data-category="{{ $product['category'] }}" class="group bg-white rounded-3xl overflow-hidden border border-slate-200/90 card-lift flex flex-col">
                            <div class="aspect-[4/3] overflow-hidden bg-slate-100 relative">
                                <x-media-image :src="$product['img']" :alt="$product['name']" class="w-full h-full object-cover img-zoom" />
                                <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/95 text-navy-900 text-[11px] font-bold shadow-sm">{{ UlamContent::tr($product['badge']) }}</span>
                            </div>
                            <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-ocean-600 mb-1.5">{{ UlamContent::tr($product['category_label']) }}</p>
                                    <h3 class="text-lg font-display font-bold text-navy-900 group-hover:text-ocean-600 transition-colors">{{ $product['name'] }}</h3>
                                </div>
                                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-sm font-semibold text-navy-900 group-hover:text-ocean-600">
                                    <span>{{ __('site.product_home.view_detail') }}</span>
                                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/></svg>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 6. CERTIFICATION & MEMBERSHIP --}}
        <section class="py-16 lg:py-24 bg-mist border-y border-slate-200/70">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">
                <div class="max-w-2xl space-y-3 mb-12">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600">{{ __('site.cert.eyebrow') }}</p>
                    <h2 class="text-3xl sm:text-4xl font-display font-bold text-navy-900">{{ __('site.cert.title') }}</h2>
                    <p class="text-[17px] text-slate-600 leading-relaxed">{{ __('site.cert.subtitle') }}</p>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-5">
                    @foreach ($certifications as $cert)
                        @php
                            $certLogo = $cert['logo'] ?? '/assets/images/Certifications/dummy.jpg';
                            if (! UlamContent::assetExists($certLogo)) {
                                $certLogo = '/assets/images/Certifications/dummy.jpg';
                            }
                        @endphp
                        <div class="bg-white rounded-2xl overflow-hidden border border-slate-200/90 card-lift flex flex-col">
                            <div class="aspect-[4/3] w-full bg-white border-b border-slate-100 p-4 flex items-center justify-center overflow-hidden">
                                <x-media-image :src="$certLogo" :alt="$cert['code'].' — '.$cert['name']" class="w-full h-full object-contain" />
                            </div>
                            <div class="px-4 py-3.5 text-center">
                                <h3 class="text-base font-display font-bold text-navy-900 truncate">{{ $cert['code'] }}</h3>
                                <p class="text-xs text-slate-500 mt-0.5 truncate" title="{{ $cert['name'] }}">{{ $cert['name'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 7. FIND OUR PRODUCT --}}
        <section class="py-16 lg:py-24 bg-white">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">
                <div class="max-w-2xl space-y-3 mb-10">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600">{{ __('site.find.eyebrow') }}</p>
                    <h2 class="text-3xl sm:text-4xl font-display font-bold text-navy-900">{{ __('site.find.title') }}</h2>
                    <p class="text-[17px] text-slate-600 leading-relaxed">{{ __('site.find.subtitle') }}</p>
                </div>

                {{-- Channel Tabs --}}
                <div class="flex flex-wrap gap-2 mb-8">
                    @foreach ($channels as $index => $channel)
                        <button
                            type="button"
                            data-channel-tab="{{ $channel['id'] }}"
                            class="px-5 py-2.5 rounded-full text-sm font-semibold transition-colors cursor-pointer {{ $index === 0 ? 'bg-navy-900 text-white shadow-sm' : 'bg-mist text-slate-700 hover:bg-ocean-50 hover:text-ocean-600 border border-slate-200/80' }}"
                        >
                            {{ UlamContent::tr($channel['label']) }}
                        </button>
                    @endforeach
                </div>

                {{-- Channel Panels --}}
                @foreach ($channels as $index => $channel)
                    <div data-channel-panel="{{ $channel['id'] }}" class="{{ $index === 0 ? '' : 'hidden' }} rounded-3xl bg-mist border border-slate-200/80 p-7 sm:p-10 grid lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-5 space-y-4">
                            <span class="inline-block px-3 py-1 rounded-full bg-ocean-100 text-ocean-600 text-xs font-bold">{{ UlamContent::tr($channel['label']) }}</span>
                            <h3 class="text-2xl font-display font-bold text-navy-900">{{ UlamContent::tr($channel['title']) }}</h3>
                            <p class="text-[16px] text-slate-600 leading-relaxed">{{ UlamContent::tr($channel['desc']) }}</p>
                            <div class="pt-2">
                                <a href="{{ route($channel['cta_route'], $channel['cta_params'] ?? []) }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-navy-900 hover:bg-ocean-500 text-white text-sm font-semibold transition-colors">
                                    <span>{{ UlamContent::tr($channel['cta_label']) }}</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                                </a>
                            </div>
                        </div>
                        <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-3.5">
                            @foreach ($channel['partners'] as $partnerName)
                                <div class="bg-white rounded-2xl p-5 border border-slate-200/80 flex items-center justify-center text-center font-display font-semibold text-sm text-navy-900 min-h-[84px]">
                                    {{ $partnerName }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 8. FROM SEA TO TABLE (RECIPE) --}}
        <section class="py-16 lg:py-24 bg-mist border-y border-slate-200/70">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                    <div class="max-w-2xl space-y-3">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600">{{ __('site.recipe_home.eyebrow') }}</p>
                        <h2 class="text-3xl sm:text-4xl font-display font-bold text-navy-900">{{ __('site.recipe_home.title') }}</h2>
                        <p class="text-[17px] text-slate-600 leading-relaxed">{{ __('site.recipe_home.subtitle') }}</p>
                    </div>
                    <a href="{{ route('insight.recipes.index') }}" class="inline-flex items-center gap-2 text-ocean-600 font-semibold hover:text-navy-900 transition-colors">
                        <span>{{ __('site.recipe_home.view_all') }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    @foreach ($recipes as $recipe)
                        <a href="{{ route('insight.recipes.show', ['slug' => $recipe['slug']]) }}" class="group bg-white rounded-3xl overflow-hidden border border-slate-200/90 card-lift flex flex-col">
                            <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                                <x-media-image :src="$recipe['img']" :alt="UlamContent::tr($recipe['title'])" class="w-full h-full object-cover img-zoom" />
                            </div>
                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-ocean-600 mb-2">{{ UlamContent::tr($recipe['time']) }}</p>
                                    <h3 class="text-xl font-display font-bold text-navy-900 group-hover:text-ocean-600 transition-colors mb-2">{{ UlamContent::tr($recipe['title']) }}</h3>
                                    <p class="text-[15px] text-slate-600 leading-relaxed">{{ UlamContent::tr($recipe['summary']) }}</p>
                                </div>
                                <div class="mt-5 pt-4 border-t border-slate-100 text-sm font-semibold text-navy-900 group-hover:text-ocean-600">
                                    {{ __('site.recipe_home.read_recipe') }} &rarr;
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 9. STORIES & INSIGHT --}}
        <section class="py-16 lg:py-24 bg-white">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                    <div class="max-w-2xl space-y-3">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600">{{ __('site.insight_home.eyebrow') }}</p>
                        <h2 class="text-3xl sm:text-4xl font-display font-bold text-navy-900">{{ __('site.insight_home.title') }}</h2>
                        <p class="text-[17px] text-slate-600 leading-relaxed">{{ __('site.insight_home.subtitle') }}</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('insight.sustainability') }}" class="px-5 py-2.5 rounded-full bg-ocean-50 text-ocean-600 font-semibold text-sm hover:bg-ocean-500 hover:text-white transition-colors">{{ __('site.insight_home.sustainability_btn') }}</a>
                        <a href="{{ route('insight.articles.index') }}" class="px-5 py-2.5 rounded-full border border-slate-200 text-navy-900 font-semibold text-sm hover:border-ocean-500 transition-colors">{{ __('site.insight_home.all_articles_btn') }}</a>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    @foreach ($articles as $article)
                        <a href="{{ route('insight.articles.show', ['slug' => $article['slug']]) }}" class="group bg-white rounded-3xl overflow-hidden border border-slate-200/90 card-lift flex flex-col">
                            <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                                <x-media-image :src="$article['img']" :alt="UlamContent::tr($article['title'])" class="w-full h-full object-cover img-zoom" />
                            </div>
                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between text-xs font-bold text-ocean-600 mb-2">
                                        <span>{{ UlamContent::tr($article['tag']) }}</span>
                                        <span class="text-slate-400 font-medium">{{ $article['date'] }}</span>
                                    </div>
                                    <h3 class="text-xl font-display font-bold text-navy-900 group-hover:text-ocean-600 transition-colors mb-2.5 leading-snug">{{ UlamContent::tr($article['title']) }}</h3>
                                    <p class="text-[15px] text-slate-600 leading-relaxed">{{ UlamContent::tr($article['excerpt']) }}</p>
                                </div>
                                <div class="mt-5 pt-4 border-t border-slate-100 text-sm font-semibold text-navy-900 group-hover:text-ocean-600">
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
