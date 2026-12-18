@extends('layouts.app')

@section('title', __('site.nav.product').' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php use App\Support\UlamContent; @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-5 sm:px-8 pt-10 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.product')],
                ],
            ])

            <div class="max-w-3xl space-y-4 mb-10">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600">{{ __('site.products.eyebrow') }}</p>
                <h1 class="text-4xl sm:text-5xl font-display font-extrabold text-navy-900">{{ __('site.products.title') }}</h1>
                <p class="text-[17px] text-slate-600 leading-relaxed">{{ __('site.products.subtitle') }}</p>
            </div>

            {{-- Category Filter --}}
            <div class="flex flex-wrap gap-2 mb-10">
                @foreach (__('site.products.filters') as $categoryKey => $categoryLabel)
                    <a
                        href="{{ $categoryKey === 'all' ? route('products.index') : route('products.index', ['category' => $categoryKey]) }}"
                        class="px-4 py-2 rounded-full text-sm font-semibold transition-colors {{ $activeCategory === $categoryKey ? 'bg-navy-900 text-white' : 'bg-mist text-slate-700 border border-slate-200 hover:border-ocean-500' }}"
                    >
                        {{ $categoryLabel }}
                    </a>
                @endforeach
            </div>

            @if (count($products) > 0)
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach ($products as $product)
                        <a href="{{ route('products.show', ['slug' => $product['slug']]) }}" class="group bg-white rounded-3xl overflow-hidden border border-slate-200 card-lift flex flex-col">
                            <div class="aspect-[16/10] bg-slate-100 relative overflow-hidden">
                                <x-media-image :src="$product['img']" :alt="$product['name']" class="w-full h-full object-cover img-zoom" />
                                <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/95 text-navy-900 text-xs font-bold shadow-sm">{{ UlamContent::tr($product['badge']) }}</span>
                            </div>
                            <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
                                <div>
                                    <p class="text-xs font-semibold text-ocean-600 mb-1.5">{{ UlamContent::tr($product['category_label']) }}</p>
                                    <h2 class="text-xl font-display font-bold text-navy-900 group-hover:text-ocean-600 transition-colors">{{ $product['name'] }}</h2>
                                </div>
                                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-sm font-semibold text-navy-900 group-hover:text-ocean-600">
                                    <span>{{ __('site.product_home.view_detail') }}</span>
                                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 5l7 7-7 7"/></svg>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="rounded-3xl bg-mist border border-slate-200 p-12 text-center text-slate-600">
                    {{ __('site.products.empty') }}
                </div>
            @endif
        </section>

        @include('partials.lead-banner')
    </div>
@endsection
