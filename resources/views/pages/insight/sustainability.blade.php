@extends('layouts.app')

@section('title', __('site.nav.sustainability').' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php
        $underwaterImg = $site['assets']['underwater'] ?? '/assets/images/Upload/underwater.webp';
    @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-5 sm:px-8 pt-10 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.insight'), 'href' => route('insight.sustainability')],
                    ['label' => __('site.nav.sustainability')],
                ],
            ])

            <div class="grid lg:grid-cols-12 gap-10 items-center mb-16">
                <div class="lg:col-span-6 space-y-5">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600">{{ __('site.sustainability.eyebrow') }}</p>
                    <h1 class="text-4xl sm:text-5xl font-display font-extrabold text-navy-900 leading-tight">
                        {{ __('site.sustainability.title') }}
                    </h1>
                    <p class="text-[17px] text-slate-600 leading-relaxed">
                        {{ __('site.sustainability.intro') }}
                    </p>
                </div>
                <div class="lg:col-span-6">
                    <div class="rounded-3xl overflow-hidden shadow-lg aspect-[16/10] bg-slate-100">
                        <x-media-image :src="$underwaterImg" alt="Marine Sustainability" class="w-full h-full object-cover" />
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-6 mb-16">
                @foreach (__('site.sustainability.pillars') as $pillar)
                    <div class="rounded-3xl bg-mist border border-slate-200/80 p-8">
                        <span class="inline-block text-sm font-display font-bold text-ocean-600 mb-3">{{ $pillar['num'] }}</span>
                        <h2 class="text-xl font-display font-bold text-navy-900 mb-3">{{ $pillar['title'] }}</h2>
                        <p class="text-[15px] text-slate-600 leading-relaxed">{{ $pillar['body'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Certifications Grid --}}
            <div class="rounded-3xl bg-white border border-slate-200 p-8 sm:p-10">
                <h2 class="text-2xl font-display font-bold text-navy-900 mb-6">{{ __('site.sustainability.certs_title') }}</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-5">
                    @foreach ($certifications as $cert)
                        @php
                            $certLogo = $cert['logo'] ?? '/assets/images/Certifications/dummy.jpg';
                            if (! \App\Support\UlamContent::assetExists($certLogo)) {
                                $certLogo = '/assets/images/Certifications/dummy.jpg';
                            }
                        @endphp
                        <div class="rounded-2xl overflow-hidden bg-mist border border-slate-200/80 card-lift flex flex-col">
                            <div class="aspect-[4/3] w-full bg-white border-b border-slate-100 p-4 flex items-center justify-center overflow-hidden">
                                <x-media-image :src="$certLogo" :alt="$cert['code'].' — '.$cert['name']" class="w-full h-full object-contain" />
                            </div>
                            <div class="px-4 py-3.5 text-center">
                                <p class="text-base font-display font-bold text-navy-900 truncate">{{ $cert['code'] }}</p>
                                <p class="text-xs text-slate-500 mt-0.5 truncate" title="{{ $cert['name'] }}">{{ $cert['name'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        @include('partials.lead-banner')
    </div>
@endsection
