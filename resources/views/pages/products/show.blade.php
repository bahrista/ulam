@extends('layouts.app')

@section('title', $product['name'].' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php
        use App\Support\UlamContent;
        $isHero = ($product['tier'] ?? '') === 'hero';
        $isContain = ($product['img_fit'] ?? 'cover') === 'contain';
    @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-4 sm:px-8 pt-8 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.product'), 'href' => route('products.index')],
                    ['label' => $product['name']],
                ],
            ])

            <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-start mb-12">
                <div class="lg:col-span-6">
                    <div class="ulam-card p-4 sm:p-6">
                        <div class="aspect-[4/3] rounded-2xl overflow-hidden {{ $isContain ? 'bg-white p-4' : 'bg-canvas' }}">
                            <x-media-image :src="$product['img']" :alt="$product['name']" class="w-full h-full {{ $isContain ? 'object-contain' : 'object-cover' }}" />
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-6 space-y-6">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="px-3.5 py-1 rounded-full text-xs font-bold {{ $isHero ? 'bg-aqua text-teal-dark' : 'bg-aqua-tint text-teal-dark border border-aqua/70' }}">{{ UlamContent::tr($product['badge']) }}</span>
                        <span class="text-sm font-bold text-teal-primary">{{ UlamContent::tr($product['subtitle'] ?? $product['category_label']) }}</span>
                    </div>
                    <h1 class="text-3xl sm:text-5xl font-display font-extrabold text-teal-dark leading-tight">{{ $product['name'] }}</h1>
                    <p class="text-[16px] sm:text-[17px] text-ink/90 leading-relaxed">{{ UlamContent::tr($product['desc']) }}</p>

                    @if (! empty($productCategories))
                        <div class="space-y-2">
                            <p class="text-xs font-extrabold uppercase tracking-wider text-teal-primary">{{ __('site.products.categories_label') }}</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($productCategories as $cat)
                                    <a href="{{ route('products.index', ['category' => $cat['slug']]) }}" class="px-3.5 py-1.5 rounded-full bg-aqua-tint hover:bg-aqua text-teal-dark text-xs font-bold border border-aqua/75 transition-colors">
                                        {{ $cat['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Specs Table --}}
                    <div class="ulam-card overflow-hidden divide-y divide-aqua/40">
                        @foreach ($product['specs'] as $spec)
                            <div class="grid sm:grid-cols-12 p-4 bg-white gap-1.5 sm:gap-2">
                                <div class="sm:col-span-4 text-sm font-bold text-teal-primary">{{ UlamContent::tr($spec['k']) }}</div>
                                <div class="sm:col-span-8 text-[15px] font-medium text-ink">{{ UlamContent::tr($spec['v']) }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="ulam-card-soft px-5 py-3.5 text-sm font-semibold text-teal-dark">
                        {{ __('site.products.where_to_buy_label') }}
                    </div>

                    <div class="flex flex-wrap gap-3 pt-1">
                        <a href="{{ route('partner', ['product' => $product['name'], 'type' => 'horeca']) }}" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-teal-primary hover:bg-teal-dark text-white font-bold text-sm sm:text-base transition-colors shadow-sm min-h-[48px]">
                            <span>{{ __('site.products.request_b2b') }}</span>
                            <svg class="w-4 h-4 text-aqua" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                        </a>
                        <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-full bg-white border-[1.5px] border-aqua hover:bg-aqua-tint text-teal-dark font-bold text-sm transition-colors min-h-[48px]">&larr; {{ __('site.products.back') }}</a>
                    </div>
                </div>
            </div>

            @if (! empty($relatedProducts))
                <div class="pt-10 border-t border-aqua/45 space-y-6">
                    <h2 class="text-2xl sm:text-3xl font-display font-extrabold text-teal-dark">{{ __('site.products.related_title') }}</h2>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach ($relatedProducts as $rel)
                            @php
                                $relContain = ($rel['img_fit'] ?? 'cover') === 'contain';
                            @endphp
                            <a href="{{ route('products.show', ['slug' => $rel['slug']]) }}" class="group ulam-card overflow-hidden card-lift flex flex-col">
                                <div class="aspect-[4/3] {{ $relContain ? 'bg-white p-4' : 'bg-canvas' }} overflow-hidden relative">
                                    <x-media-image :src="$rel['img']" :alt="$rel['name']" class="w-full h-full {{ $relContain ? 'object-contain' : 'object-cover' }} img-zoom" />
                                </div>
                                <div class="p-5 flex-1 flex flex-col justify-between">
                                    <div>
                                        <p class="text-xs font-bold text-teal-primary mb-1">{{ UlamContent::tr($rel['category_label']) }}</p>
                                        <h3 class="text-lg font-display font-extrabold text-teal-dark group-hover:text-teal-primary transition-colors">{{ $rel['name'] }}</h3>
                                        <p class="text-xs text-muted mt-1">{{ UlamContent::tr($rel['spec_short']) }}</p>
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
            @endif
        </section>

        @include('partials.lead-banner')
    </div>
@endsection
