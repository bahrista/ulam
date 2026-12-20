@extends('layouts.app')

@section('title', __('site.nav.product').' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php
        use App\Support\UlamContent;
        $heroProducts = array_values(array_filter($products, fn (array $p): bool => ($p['tier'] ?? '') === 'hero'));
        $portfolioProducts = array_values(array_filter($products, fn (array $p): bool => ($p['tier'] ?? '') !== 'hero'));
    @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-4 sm:px-8 pt-8 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.product')],
                ],
            ])

            <div class="max-w-3xl space-y-4 mb-8">
                <span class="ulam-pill-dark px-4 py-1.5 text-[11px]">{{ __('site.products.eyebrow') }}</span>
                <h1 class="text-3xl sm:text-5xl font-display font-extrabold text-teal-dark leading-tight">{{ __('site.products.title') }}</h1>
                <p class="text-[16px] sm:text-[17px] text-muted leading-relaxed">{{ __('site.products.subtitle') }}</p>
            </div>

            {{-- Category Filter Pills --}}
            <div class="flex flex-wrap gap-2 mb-10">
                @foreach (__('site.products.filters') as $categoryKey => $categoryLabel)
                    <a
                        href="{{ $categoryKey === 'all' ? route('products.index') : route('products.index', ['category' => $categoryKey]) }}"
                        class="px-4 py-2 rounded-full text-sm font-bold transition-colors border min-h-[42px] inline-flex items-center {{ $activeCategory === $categoryKey ? 'bg-teal-primary text-white border-teal-primary' : 'bg-white text-teal-dark border-aqua hover:bg-aqua-tint' }}"
                    >
                        {{ $categoryLabel }}
                    </a>
                @endforeach
            </div>

            @if (count($products) === 0)
                <div class="ulam-card p-12 text-center text-muted font-medium">
                    {{ __('site.products.empty') }}
                </div>
            @elseif ($activeCategory === 'all' && count($heroProducts) > 0)
                {{-- Phase 1 Hero Section --}}
                <div class="mb-12">
                    <div class="flex items-center gap-3 mb-5">
                        <span class="ulam-pill-accent px-4 py-1.5 text-xs">{{ __('site.catalog.hero_tier') }}</span>
                    </div>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($heroProducts as $product)
                            <a href="{{ route('products.show', ['slug' => $product['slug']]) }}" class="group ulam-card overflow-hidden card-lift flex flex-col">
                                <div class="aspect-[16/10] bg-canvas relative overflow-hidden">
                                    <x-media-image :src="$product['img']" :alt="$product['name']" class="w-full h-full object-cover img-zoom" />
                                    <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-aqua text-teal-dark text-xs font-bold shadow-sm">{{ UlamContent::tr($product['badge']) }}</span>
                                </div>
                                <div class="p-6 flex-1 flex flex-col justify-between">
                                    <div>
                                        <p class="text-xs font-bold text-teal-primary mb-1">{{ UlamContent::tr($product['subtitle'] ?? $product['category_label']) }}</p>
                                        <h2 class="text-xl font-display font-extrabold text-teal-dark group-hover:text-teal-primary transition-colors">{{ $product['name'] }}</h2>
                                        <p class="text-sm text-muted mt-1.5">{{ UlamContent::tr($product['spec_short']) }}</p>
                                    </div>
                                    <div class="mt-5 pt-4 border-t border-aqua/40 flex items-center justify-between text-sm font-bold text-teal-primary group-hover:text-teal-dark">
                                        <span>{{ __('site.catalog.view_detail') }}</span>
                                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/></svg>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Supporting Portfolio Section --}}
                @if (count($portfolioProducts) > 0)
                    <div>
                        <div class="flex items-center gap-3 mb-5">
                            <span class="ulam-pill-soft px-4 py-1.5 text-xs uppercase tracking-[0.1em]">{{ __('site.catalog.portfolio_tier') }}</span>
                        </div>
                        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($portfolioProducts as $product)
                                <a href="{{ route('products.show', ['slug' => $product['slug']]) }}" class="group bg-white rounded-[22px] overflow-hidden border-[1.5px] border-aqua/75 card-lift flex flex-col">
                                    <div class="aspect-[16/10] bg-canvas relative overflow-hidden">
                                        <x-media-image :src="$product['img']" :alt="$product['name']" class="w-full h-full object-cover img-zoom" />
                                        <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-aqua-tint text-teal-dark text-xs font-bold border border-aqua/70">{{ UlamContent::tr($product['badge']) }}</span>
                                    </div>
                                    <div class="p-6 flex-1 flex flex-col justify-between">
                                        <div>
                                            <p class="text-xs font-bold text-teal-primary mb-1">{{ UlamContent::tr($product['category_label']) }}</p>
                                            <h2 class="text-xl font-display font-extrabold text-teal-dark group-hover:text-teal-primary transition-colors">{{ $product['name'] }}</h2>
                                            <p class="text-sm text-muted mt-1.5">{{ UlamContent::tr($product['spec_short']) }}</p>
                                        </div>
                                        <div class="mt-5 pt-4 border-t border-aqua/40 flex items-center justify-between text-sm font-bold text-teal-primary group-hover:text-teal-dark">
                                            <span>{{ __('site.catalog.view_detail') }}</span>
                                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/></svg>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($products as $product)
                        @php $isHero = ($product['tier'] ?? '') === 'hero'; @endphp
                        <a href="{{ route('products.show', ['slug' => $product['slug']]) }}" class="group ulam-card overflow-hidden card-lift flex flex-col">
                            <div class="aspect-[16/10] bg-canvas relative overflow-hidden">
                                <x-media-image :src="$product['img']" :alt="$product['name']" class="w-full h-full object-cover img-zoom" />
                                <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full text-xs font-bold shadow-sm {{ $isHero ? 'bg-aqua text-teal-dark' : 'bg-aqua-tint text-teal-dark border border-aqua/70' }}">{{ UlamContent::tr($product['badge']) }}</span>
                            </div>
                            <div class="p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <p class="text-xs font-bold text-teal-primary mb-1">{{ UlamContent::tr($product['category_label']) }}</p>
                                    <h2 class="text-xl font-display font-extrabold text-teal-dark group-hover:text-teal-primary transition-colors">{{ $product['name'] }}</h2>
                                    <p class="text-sm text-muted mt-1.5">{{ UlamContent::tr($product['spec_short']) }}</p>
                                </div>
                                <div class="mt-5 pt-4 border-t border-aqua/40 flex items-center justify-between text-sm font-bold text-teal-primary group-hover:text-teal-dark">
                                    <span>{{ __('site.catalog.view_detail') }}</span>
                                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/></svg>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        @include('partials.lead-banner')
    </div>
@endsection
