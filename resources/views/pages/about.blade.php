@extends('layouts.app')

@section('title', __('site.nav.about').' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php
        use App\Support\UlamContent;
        $oceanImg = $site['assets']['ocean'] ?? '/assets/images/Upload/ocean.webp';
    @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-5 sm:px-8 pt-10 pb-14">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.about')],
                ],
            ])

            <div class="grid lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6 space-y-5">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600">{{ __('site.about.eyebrow') }}</p>
                    <h1 class="text-4xl sm:text-5xl font-display font-extrabold text-navy-900 leading-[1.12]">
                        {{ __('site.about.title') }}
                    </h1>
                    <p class="text-[17px] text-slate-600 leading-relaxed">
                        {{ __('site.about.intro') }}
                    </p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('products.index') }}" class="px-6 py-3 rounded-full bg-navy-900 text-white font-semibold text-sm hover:bg-ocean-500 transition-colors">{{ __('site.about.cta_products') }}</a>
                        <a href="{{ route('partner') }}" class="px-6 py-3 rounded-full border border-slate-200 text-navy-900 font-semibold text-sm hover:border-ocean-500 transition-colors">{{ __('site.about.cta_partner') }}</a>
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <div class="rounded-3xl overflow-hidden shadow-lg aspect-[16/10] bg-slate-100">
                        <x-media-image :src="$oceanImg" alt="Ulam Ocean" class="w-full h-full object-cover" />
                    </div>
                </div>
            </div>
        </section>

        {{-- Value Chain Snapshot --}}
        <section class="py-16 bg-mist border-y border-slate-200/70">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">
                <div class="max-w-2xl mb-10">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600 mb-2">{{ __('site.about.snapshot_eyebrow') }}</p>
                    <h2 class="text-3xl font-display font-bold text-navy-900">{{ __('site.about.snapshot_title') }}</h2>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach (__('site.about.snapshot') as $item)
                        <div class="bg-white rounded-2xl p-6 border border-slate-200/80">
                            <div class="text-3xl font-display font-extrabold text-ocean-600 mb-2">{{ $item['v'] }}</div>
                            <p class="text-[15px] text-slate-600">{{ $item['l'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Facilities & Offices --}}
        <section class="py-16 lg:py-24 bg-white">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">
                <div class="max-w-2xl mb-12">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600 mb-2">{{ __('site.about.facilities_eyebrow') }}</p>
                    <h2 class="text-3xl sm:text-4xl font-display font-bold text-navy-900 mb-3">{{ __('site.about.facilities_title') }}</h2>
                    <p class="text-[17px] text-slate-600">{{ __('site.about.facilities_subtitle') }}</p>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($facilities as $facility)
                        <div class="rounded-3xl bg-mist border border-slate-200/80 p-7 card-lift">
                            <div class="flex items-center justify-between mb-4">
                                <span class="px-3 py-1 rounded-full bg-white text-ocean-600 text-xs font-bold border border-slate-200">{{ UlamContent::tr($facility['type']) }}</span>
                                <span class="text-sm font-display font-bold text-slate-400">{{ $facility['num'] }}</span>
                            </div>
                            <h3 class="text-2xl font-display font-bold text-navy-900">{{ $facility['city'] }}</h3>
                            <p class="text-sm font-medium text-ocean-600 mb-3">{{ $facility['region'] }}</p>
                            <p class="text-[15px] text-slate-600 leading-relaxed">{{ UlamContent::tr($facility['desc']) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        @include('partials.lead-banner')
    </div>
@endsection
