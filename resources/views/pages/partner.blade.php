@extends('layouts.app')

@section('title', __('site.partner.breadcrumb').' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php
        $address = $site['contact']['address'] ?? 'RT.7/RW.3, Senayan, Kebayoran Baru, Jakarta Selatan 12190, Indonesia';
        $email = $site['contact']['email'] ?? 'info@ulam.co.id';
        $partnerTypes = __('site.partner.types');
        $volumes = __('site.partner.volumes');
        $selectedVolume = old('volume', 'Sample / Trial Order');
    @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-4 sm:px-8 pt-8 pb-20">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.partner.breadcrumb')],
                ],
            ])

            <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                {{-- Left: Value Proposition & Direct B2B Desk --}}
                <div class="lg:col-span-5 space-y-6">
                    <span class="ulam-pill-dark px-4 py-1.5 text-[11px]">{{ __('site.partner.eyebrow') }}</span>
                    <h1 class="text-3xl sm:text-4xl font-display font-extrabold text-teal-dark leading-tight">
                        {{ __('site.partner.title') }}
                    </h1>
                    <p class="text-[16px] sm:text-[17px] text-muted leading-relaxed">
                        {{ __('site.partner.intro') }}
                    </p>

                    {{-- 3-Step Partner Journey --}}
                    <div class="ulam-card-soft p-6 space-y-4">
                        <p class="text-xs font-extrabold uppercase tracking-[0.14em] text-teal-primary">{{ __('site.partner.how_title') }}</p>
                        @foreach (__('site.partner.steps') as $step)
                            <div class="flex items-start gap-3.5">
                                <span class="w-7 h-7 rounded-full bg-teal-primary text-white text-xs font-extrabold flex items-center justify-center shrink-0 mt-0.5">{{ $step['n'] }}</span>
                                <div>
                                    <p class="font-display font-bold text-sm text-teal-dark">{{ $step['t'] }}</p>
                                    <p class="text-sm text-ink/85">{{ $step['d'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Head Office Card (Deep Teal) --}}
                    <div class="ulam-card-hero p-6 space-y-2.5">
                        <p class="text-xs font-extrabold uppercase tracking-[0.14em] text-aqua">{{ __('site.partner.office_label') }}</p>
                        <p class="text-sm text-aqua-pale leading-relaxed">{{ $address }}</p>
                        <a href="mailto:{{ $email }}" class="inline-block text-sm font-bold text-aqua hover:text-white transition-colors">{{ $email }}</a>
                    </div>
                </div>

                {{-- Right: Guided B2B Lead Form OR Confirmation Receipt --}}
                <div class="lg:col-span-7 ulam-card p-6 sm:p-10">
                    @if ($receipt)
                        <div id="lead-success-panel" class="space-y-5 py-4">
                            <div class="w-14 h-14 rounded-2xl bg-aqua-soft text-teal-dark flex items-center justify-center border border-aqua">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <h2 class="text-2xl font-display font-extrabold text-teal-dark">{{ __('site.partner.success_title') }}</h2>
                            <p class="text-[16px] text-muted leading-relaxed">
                                {{ __('site.partner.success_summary', [
                                    'name' => $receipt['name'],
                                    'company' => $receipt['company'],
                                    'ref' => $receipt['ref_id'],
                                    'email' => $receipt['email'],
                                ]) }}
                            </p>
                            <div class="rounded-2xl bg-canvas p-5 border border-aqua/70 text-sm space-y-2 text-ink">
                                <div><strong class="text-teal-dark">{{ __('site.partner.reference') }}:</strong> {{ $receipt['ref_id'] }}</div>
                                <div><strong class="text-teal-dark">{{ __('site.partner.role') }}:</strong> {{ $partnerTypes[$receipt['partner_type']]['label'] ?? $receipt['partner_type'] }}</div>
                                <div><strong class="text-teal-dark">{{ __('site.partner.destination') }}:</strong> {{ $receipt['country'] }}</div>
                                <div><strong class="text-teal-dark">{{ __('site.partner.interest') }}:</strong> {{ $receipt['product'] }}</div>
                                <div><strong class="text-teal-dark">{{ __('site.partner.est_volume') }}:</strong> {{ $volumes[$receipt['volume']] ?? $receipt['volume'] }}</div>
                            </div>
                            <div class="flex flex-wrap gap-3 pt-2">
                                <a href="{{ route('partner') }}" class="px-6 py-3 rounded-full bg-teal-primary hover:bg-teal-dark text-white text-sm font-bold transition-colors min-h-[44px] inline-flex items-center">{{ __('site.partner.new') }}</a>
                                <a href="{{ route('products.index') }}" class="px-6 py-3 rounded-full bg-aqua hover:bg-aqua-soft text-teal-dark text-sm font-extrabold transition-colors min-h-[44px] inline-flex items-center">{{ __('site.partner.continue') }}</a>
                            </div>
                        </div>
                    @else
                        @if ($errors->any())
                            <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 p-4 text-sm text-red-700" role="alert">
                                <p class="font-bold mb-1">{{ __('site.partner.errors_title') }}</p>
                                <ul class="list-disc pl-5 space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form id="b2b-lead-form" action="{{ route('partner.store') }}" method="POST" class="space-y-6" novalidate>
                            @csrf

                            <div>
                                <label class="block text-sm font-extrabold text-teal-dark mb-3">{{ __('site.partner.role_label') }}</label>
                                <div class="grid sm:grid-cols-2 gap-3">
                                    @foreach ($partnerTypes as $typeKey => $typeInfo)
                                        @php $isChecked = $selectedType === $typeKey; @endphp
                                        <label class="cursor-pointer rounded-2xl border-[1.5px] p-4 transition-all {{ $isChecked ? 'border-teal-primary bg-aqua-tint ring-1 ring-teal-primary' : 'border-aqua/80 bg-white hover:bg-canvas' }}">
                                            <input type="radio" name="partner_type" value="{{ $typeKey }}" class="sr-only partner-type-radio" {{ $isChecked ? 'checked' : '' }} />
                                            <p class="font-display font-bold text-sm text-teal-dark">{{ $typeInfo['label'] }}</p>
                                            <p class="text-xs text-muted mt-1">{{ $typeInfo['desc'] }}</p>
                                        </label>
                                    @endforeach
                                </div>
                                @error('partner_type')
                                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="lead-name" class="block text-sm font-bold text-teal-dark mb-1.5">{{ __('site.partner.name') }}</label>
                                    <input
                                        id="lead-name"
                                        name="name"
                                        type="text"
                                        required
                                        value="{{ old('name') }}"
                                        placeholder="{{ __('site.partner.name_ph') }}"
                                        class="w-full px-4 py-3 rounded-xl border-[1.5px] {{ $errors->has('name') ? 'border-red-400' : 'border-aqua/80' }} focus:border-teal-primary focus:ring-2 focus:ring-aqua/50 outline-none text-[15px] bg-white text-ink"
                                    />
                                    @error('name')
                                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="lead-company" class="block text-sm font-bold text-teal-dark mb-1.5">{{ __('site.partner.company') }}</label>
                                    <input
                                        id="lead-company"
                                        name="company"
                                        type="text"
                                        required
                                        value="{{ old('company') }}"
                                        placeholder="{{ __('site.partner.company_ph') }}"
                                        class="w-full px-4 py-3 rounded-xl border-[1.5px] {{ $errors->has('company') ? 'border-red-400' : 'border-aqua/80' }} focus:border-teal-primary focus:ring-2 focus:ring-aqua/50 outline-none text-[15px] bg-white text-ink"
                                    />
                                    @error('company')
                                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="lead-email" class="block text-sm font-bold text-teal-dark mb-1.5">{{ __('site.partner.email') }}</label>
                                    <input
                                        id="lead-email"
                                        name="email"
                                        type="email"
                                        required
                                        value="{{ old('email') }}"
                                        placeholder="nama@perusahaan.com"
                                        class="w-full px-4 py-3 rounded-xl border-[1.5px] {{ $errors->has('email') ? 'border-red-400' : 'border-aqua/80' }} focus:border-teal-primary focus:ring-2 focus:ring-aqua/50 outline-none text-[15px] bg-white text-ink"
                                    />
                                    @error('email')
                                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="lead-country" class="block text-sm font-bold text-teal-dark mb-1.5">{{ __('site.partner.country') }}</label>
                                    <input
                                        id="lead-country"
                                        name="country"
                                        type="text"
                                        required
                                        value="{{ old('country') }}"
                                        placeholder="{{ __('site.partner.country_ph') }}"
                                        class="w-full px-4 py-3 rounded-xl border-[1.5px] {{ $errors->has('country') ? 'border-red-400' : 'border-aqua/80' }} focus:border-teal-primary focus:ring-2 focus:ring-aqua/50 outline-none text-[15px] bg-white text-ink"
                                    />
                                    @error('country')
                                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="lead-product" class="block text-sm font-bold text-teal-dark mb-1.5">{{ __('site.partner.product') }}</label>
                                    <select id="lead-product" name="product" class="w-full px-4 py-3 rounded-xl border-[1.5px] border-aqua/80 focus:border-teal-primary focus:ring-2 focus:ring-aqua/50 outline-none text-[15px] bg-white text-ink">
                                        <option value="All Ulam Products" @selected($selectedProduct === 'All Ulam Products')>{{ __('site.partner.product_all') }}</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product['name'] }}" @selected($selectedProduct === $product['name'])>{{ $product['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('product')
                                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="lead-volume" class="block text-sm font-bold text-teal-dark mb-1.5">{{ __('site.partner.volume') }}</label>
                                    <select id="lead-volume" name="volume" class="w-full px-4 py-3 rounded-xl border-[1.5px] border-aqua/80 focus:border-teal-primary focus:ring-2 focus:ring-aqua/50 outline-none text-[15px] bg-white text-ink">
                                        @foreach ($volumes as $volumeValue => $volumeLabel)
                                            <option value="{{ $volumeValue }}" @selected($selectedVolume === $volumeValue)>{{ $volumeLabel }}</option>
                                        @endforeach
                                    </select>
                                    @error('volume')
                                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div>
                                <label for="lead-notes" class="block text-sm font-bold text-teal-dark mb-1.5">{{ __('site.partner.notes') }}</label>
                                <textarea
                                    id="lead-notes"
                                    name="notes"
                                    rows="4"
                                    placeholder="{{ __('site.partner.notes_ph') }}"
                                    class="w-full px-4 py-3 rounded-xl border-[1.5px] border-aqua/80 focus:border-teal-primary focus:ring-2 focus:ring-aqua/50 outline-none text-[15px] bg-white text-ink"
                                >{{ old('notes') }}</textarea>
                                @error('notes')
                                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="w-full py-4 rounded-full bg-teal-primary hover:bg-teal-dark text-white font-extrabold text-base transition-colors shadow-sm cursor-pointer min-h-[52px]">
                                {{ __('site.partner.submit') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </section>
    </div>
@endsection
