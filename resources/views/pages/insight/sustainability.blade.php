@extends('layouts.app')

@section('title', __('site.nav.sustainability').' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php
        $underwaterImg = $site['assets']['underwater'] ?? '/assets/images/Upload/underwater.webp';
    @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-4 sm:px-8 pt-8 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.insight'), 'href' => route('insight.recipes.index')],
                    ['label' => __('site.nav.sustainability')],
                ],
            ])

            <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center mb-14">
                <div class="lg:col-span-6 space-y-5">
                    <span class="ulam-pill-dark px-4 py-1.5 text-[11px]">{{ __('site.sustainability.eyebrow') }}</span>
                    <h1 class="text-3xl sm:text-5xl font-display font-extrabold text-teal-dark leading-tight">
                        {{ __('site.sustainability.title') }}
                    </h1>
                    <p class="text-[16px] sm:text-[17px] text-muted leading-relaxed">
                        {{ __('site.sustainability.intro') }}
                    </p>
                </div>
                <div class="lg:col-span-6">
                    <div class="rounded-[24px] overflow-hidden border-2 border-aqua shadow-lg aspect-[16/10] bg-white">
                        <x-media-image :src="$underwaterImg" alt="Jaga Biru Ulam" class="w-full h-full object-cover" />
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-5 mb-14">
                @foreach (__('site.sustainability.pillars') as $index => $pillar)
                    <div class="{{ $index === 1 ? 'ulam-card-hero' : ($index === 2 ? 'ulam-card-soft' : 'ulam-card') }} p-7">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold mb-4 {{ $index === 1 ? 'bg-aqua text-teal-dark' : 'bg-teal-primary text-white' }}">{{ $pillar['num'] }}</span>
                        <h2 class="text-xl font-display font-extrabold {{ $index === 1 ? 'text-white' : 'text-teal-dark' }} mb-3">{{ $pillar['title'] }}</h2>
                        <p class="text-[15px] {{ $index === 1 ? 'text-aqua-pale' : 'text-ink/85' }} leading-relaxed">{{ $pillar['body'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Certifications Grid --}}
            <div class="ulam-card p-6 sm:p-10">
                <h2 class="text-2xl sm:text-3xl font-display font-extrabold text-teal-primary mb-6">{{ __('site.sustainability.certs_title') }}</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-5">
                    @foreach ($certifications as $cert)
                        @php
                            $certLogo = $cert['logo'] ?? '/assets/images/Certifications/dummy.jpg';
                            if (! \App\Support\UlamContent::assetExists($certLogo)) {
                                $certLogo = '/assets/images/Certifications/dummy.jpg';
                            }
                        @endphp
                        <div class="rounded-[20px] overflow-hidden bg-canvas border-[1.5px] border-aqua card-lift flex flex-col">
                            <div class="aspect-[4/3] w-full bg-white border-b border-aqua/30 p-4 flex items-center justify-center overflow-hidden">
                                <x-media-image :src="$certLogo" :alt="$cert['code'].' — '.$cert['name']" class="w-full h-full object-contain" />
                            </div>
                            <div class="px-3.5 py-3 text-center">
                                <p class="text-sm sm:text-base font-display font-extrabold text-teal-primary leading-snug">{{ $cert['code'] }}</p>
                                <p class="text-xs text-muted mt-0.5 leading-snug">{{ $cert['name'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        @include('partials.lead-banner')
    </div>
@endsection
