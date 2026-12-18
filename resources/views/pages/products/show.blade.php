@extends('layouts.app')

@section('title', $product['name'].' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php use App\Support\UlamContent; @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-5 sm:px-8 pt-10 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.product'), 'href' => route('products.index')],
                    ['label' => $product['name']],
                ],
            ])

            <div class="grid lg:grid-cols-12 gap-10 items-start mb-16">
                <div class="lg:col-span-6">
                    <div class="rounded-3xl bg-mist border border-slate-200/80 p-5 sm:p-8">
                        <div class="aspect-[4/3] rounded-2xl overflow-hidden shadow-sm">
                            <x-media-image :src="$product['img']" :alt="$product['name']" class="w-full h-full object-cover" />
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-6 space-y-6">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="px-3.5 py-1 rounded-full bg-ocean-50 text-ocean-600 text-xs font-bold">{{ UlamContent::tr($product['badge']) }}</span>
                        <span class="text-sm font-semibold text-slate-500">{{ UlamContent::tr($product['category_label']) }}</span>
                    </div>
                    <h1 class="text-3xl sm:text-5xl font-display font-extrabold text-navy-900 leading-tight">{{ $product['name'] }}</h1>
                    <p class="text-[17px] text-slate-600 leading-relaxed">{{ UlamContent::tr($product['desc']) }}</p>

                    {{-- Specs Table --}}
                    <div class="rounded-2xl border border-slate-200 overflow-hidden divide-y divide-slate-200">
                        @foreach ($product['specs'] as $spec)
                            <div class="grid sm:grid-cols-12 p-4 bg-white gap-2">
                                <div class="sm:col-span-4 text-sm font-semibold text-slate-500">{{ UlamContent::tr($spec['k']) }}</div>
                                <div class="sm:col-span-8 text-[15px] font-medium text-navy-900">{{ UlamContent::tr($spec['v']) }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('partner', ['product' => $product['name'], 'type' => 'overseas-importer']) }}" class="inline-flex items-center gap-2 px-7 py-4 rounded-full bg-navy-900 hover:bg-ocean-500 text-white font-semibold text-base transition-colors shadow-sm">
                            <span>{{ __('site.products.request_b2b') }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                        </a>
                        <a href="{{ route('products.index') }}" class="px-6 py-4 rounded-full border border-slate-200 hover:border-ocean-500 text-navy-900 font-semibold text-sm transition-colors">&larr; {{ __('site.products.back') }}</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
