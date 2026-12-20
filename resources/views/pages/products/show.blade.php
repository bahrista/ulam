@extends('layouts.app')

@section('title', $product['name'].' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php
        use App\Support\UlamContent;
        $isHero = ($product['tier'] ?? '') === 'hero';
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
                        <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-canvas">
                            <x-media-image :src="$product['img']" :alt="$product['name']" class="w-full h-full object-cover" />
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
        </section>

        @include('partials.lead-banner')
    </div>
@endsection
