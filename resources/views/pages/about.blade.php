@extends('layouts.app')

@section('title', __('site.nav.about').' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php
        use App\Support\UlamContent;
        $oceanImg = $site['assets']['ocean'] ?? '/assets/images/Upload/ocean.webp';
    @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-4 sm:px-8 pt-8 pb-14 lg:pb-18">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.about')],
                ],
            ])

            <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-5">
                    <span class="ulam-pill-dark px-4 py-1.5 text-[11px]">{{ __('site.about.eyebrow') }}</span>
                    <h1 class="text-3xl sm:text-5xl font-display font-extrabold text-teal-dark leading-[1.12]">
                        {{ __('site.about.title') }}
                    </h1>
                    <p class="text-[16px] sm:text-[17px] text-muted leading-relaxed">
                        {{ __('site.about.intro') }}
                    </p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-full bg-teal-primary hover:bg-teal-dark text-white font-bold text-sm transition-colors min-h-[48px]">{{ __('site.about.cta_products') }}</a>
                        <a href="{{ route('partner') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-full bg-aqua hover:bg-aqua-soft text-teal-dark font-extrabold text-sm transition-colors min-h-[48px]">{{ __('site.about.cta_partner') }}</a>
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <div class="rounded-[24px] overflow-hidden border-2 border-aqua shadow-lg aspect-[16/10] bg-white">
                        <x-media-image :src="$oceanImg" alt="Ulam Perairan Nusantara" class="w-full h-full object-cover" />
                    </div>
                </div>
            </div>
        </section>

        {{-- Value Chain Snapshot --}}
        <section class="py-14 lg:py-18 bg-white border-y border-aqua/45">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div class="max-w-2xl mb-10 space-y-2.5">
                    <span class="ulam-pill-soft px-3.5 py-1 text-[11px] uppercase tracking-[0.14em]">{{ __('site.about.snapshot_eyebrow') }}</span>
                    <h2 class="text-2xl sm:text-4xl font-display font-extrabold text-teal-primary">{{ __('site.about.snapshot_title') }}</h2>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                    @foreach (__('site.about.snapshot') as $index => $item)
                        <div class="{{ $index === 0 ? 'ulam-card-hero' : ($index === 2 ? 'ulam-card-soft' : 'ulam-card') }} p-6">
                            <div class="text-3xl font-display font-extrabold {{ $index === 0 ? 'text-aqua' : 'text-teal-primary' }} mb-2">{{ $item['v'] }}</div>
                            <p class="text-[14.5px] {{ $index === 0 ? 'text-aqua-pale' : 'text-ink/85' }}">{{ $item['l'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Facilities & Offices --}}
        <section class="py-14 lg:py-20 bg-canvas">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div class="max-w-2xl mb-10 space-y-2.5">
                    <span class="ulam-pill-dark px-3.5 py-1 text-[11px]">{{ __('site.about.facilities_eyebrow') }}</span>
                    <h2 class="text-2xl sm:text-4xl font-display font-extrabold text-teal-primary">{{ __('site.about.facilities_title') }}</h2>
                    <p class="text-[16px] sm:text-[17px] text-muted">{{ __('site.about.facilities_subtitle') }}</p>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($facilities as $index => $facility)
                        <div class="{{ $index % 3 === 1 ? 'ulam-card-soft' : 'ulam-card' }} p-6 sm:p-7 card-lift">
                            <div class="flex items-center justify-between mb-4">
                                <span class="ulam-pill-soft px-3 py-1 text-[11px] bg-white border border-aqua/70">{{ UlamContent::tr($facility['type']) }}</span>
                                <span class="text-sm font-display font-extrabold text-teal-primary">{{ $facility['num'] }}</span>
                            </div>
                            <h3 class="text-2xl font-display font-extrabold text-teal-dark">{{ $facility['city'] }}</h3>
                            <p class="text-sm font-bold text-teal-primary mb-2.5">{{ $facility['region'] }}</p>
                            <p class="text-[15px] text-ink/85 leading-relaxed">{{ UlamContent::tr($facility['desc']) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        @include('partials.lead-banner')
    </div>
@endsection
