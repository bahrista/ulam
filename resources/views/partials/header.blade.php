@php
    $locale = app()->getLocale();
    $logoLight = $site['assets']['logo_light'] ?? '/assets/logo/ulam-logo.svg';

    $isHome = request()->routeIs('home');
    $isAbout = request()->routeIs('about');
    $isProducts = request()->routeIs('products.*');
    $isInsight = request()->routeIs('insight.*');

    $navLinkClass = fn (bool $active): string => 'px-4 py-2 rounded-full transition-colors text-[15px] '.($active ? 'bg-aqua-tint text-teal-dark font-bold' : 'text-ink font-medium hover:bg-white hover:text-teal-primary');
@endphp

<header class="sticky top-0 z-50 bg-canvas/92 backdrop-blur-md border-b border-aqua/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 h-18 sm:h-20 flex items-center justify-between gap-3">
        {{-- Official Logo (Light Version) --}}
        <a href="{{ route('home') }}" class="flex items-center shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-primary rounded-xl" aria-label="{{ __('site.common.home_aria') }}">
            @if (\App\Support\UlamContent::assetExists($logoLight))
                <img src="{{ asset(ltrim($logoLight, '/')) }}" alt="{{ $site['brand'] ?? 'Ulam' }}" class="h-10 sm:h-11 w-auto object-contain" />
            @else
                <span class="ulam-pill-dark px-4 py-1.5 text-sm font-extrabold">ULAM</span>
            @endif
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden lg:flex items-center gap-1" aria-label="Primary Navigation">
            <a href="{{ route('home') }}" class="{{ $navLinkClass($isHome) }}">{{ __('site.nav.home') }}</a>
            <a href="{{ route('about') }}" class="{{ $navLinkClass($isAbout) }}">{{ __('site.nav.about') }}</a>
            <a href="{{ route('products.index') }}" class="{{ $navLinkClass($isProducts) }}">{{ __('site.nav.product') }}</a>

            {{-- Dapur & Cerita Dropdown --}}
            <div class="relative nav-dropdown">
                <a href="{{ route('insight.recipes.index') }}" class="{{ $navLinkClass($isInsight) }} inline-flex items-center gap-1.5">
                    <span>{{ __('site.nav.insight') }}</span>
                    <svg class="w-4 h-4 opacity-75" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </a>
                <div class="nav-dropdown-panel absolute left-0 top-full pt-2.5 w-60 z-50">
                    <div class="bg-white rounded-2xl shadow-xl border-[1.5px] border-aqua p-2 space-y-1">
                        <a href="{{ route('insight.recipes.index') }}" class="block px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->routeIs('insight.recipes.*') ? 'bg-aqua-tint text-teal-dark font-bold' : 'text-ink hover:bg-canvas hover:text-teal-primary font-medium' }}">
                            {{ __('site.nav.recipe') }}
                        </a>
                        <a href="{{ route('insight.articles.index') }}" class="block px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->routeIs('insight.articles.*') ? 'bg-aqua-tint text-teal-dark font-bold' : 'text-ink hover:bg-canvas hover:text-teal-primary font-medium' }}">
                            {{ __('site.nav.article') }}
                        </a>
                        <a href="{{ route('insight.sustainability') }}" class="block px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->routeIs('insight.sustainability') ? 'bg-aqua-tint text-teal-dark font-bold' : 'text-ink hover:bg-canvas hover:text-teal-primary font-medium' }}">
                            {{ __('site.nav.sustainability') }}
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        {{-- Right Controls: ID | EN Switch + CTA Pill + Mobile Toggle --}}
        <div class="flex items-center gap-2 sm:gap-3">
            <div class="inline-flex items-center rounded-full bg-white p-1 border border-aqua/75 text-xs font-bold shadow-xs" role="group" aria-label="{{ __('site.common.language_switch') }}">
                <form action="{{ route('locale.switch', ['locale' => 'id']) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-2.5 py-1 rounded-full transition-colors cursor-pointer min-w-[34px] {{ $locale === 'id' ? 'bg-teal-primary text-white' : 'text-teal-dark hover:bg-aqua-tint' }}" aria-pressed="{{ $locale === 'id' ? 'true' : 'false' }}">
                        ID
                    </button>
                </form>
                <form action="{{ route('locale.switch', ['locale' => 'en']) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-2.5 py-1 rounded-full transition-colors cursor-pointer min-w-[34px] {{ $locale === 'en' ? 'bg-teal-primary text-white' : 'text-teal-dark hover:bg-aqua-tint' }}" aria-pressed="{{ $locale === 'en' ? 'true' : 'false' }}">
                        EN
                    </button>
                </form>
            </div>

            <a href="{{ route('partner') }}" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-teal-primary hover:bg-teal-dark text-white text-sm font-bold transition-colors shadow-sm">
                <span>{{ __('site.nav.partner_cta') }}</span>
                <svg class="w-4 h-4 text-aqua" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
            </a>

            <button id="mobile-menu-btn" type="button" class="lg:hidden min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl bg-white border-[1.5px] border-aqua text-teal-dark hover:bg-aqua-tint transition-colors" aria-label="{{ __('site.common.open_menu') }}" aria-expanded="false" aria-controls="mobile-menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <div id="mobile-menu" class="hidden lg:hidden border-t border-aqua/60 bg-white px-4 py-5 max-h-[82vh] overflow-y-auto shadow-xl">
        <div class="space-y-1.5">
            <a href="{{ route('home') }}" class="flex items-center min-h-[44px] px-4 rounded-xl font-bold {{ $isHome ? 'bg-aqua-tint text-teal-dark' : 'text-ink hover:bg-canvas' }}">{{ __('site.nav.home') }}</a>
            <a href="{{ route('about') }}" class="flex items-center min-h-[44px] px-4 rounded-xl font-bold {{ $isAbout ? 'bg-aqua-tint text-teal-dark' : 'text-ink hover:bg-canvas' }}">{{ __('site.nav.about') }}</a>
            <a href="{{ route('products.index') }}" class="flex items-center min-h-[44px] px-4 rounded-xl font-bold {{ $isProducts ? 'bg-aqua-tint text-teal-dark' : 'text-ink hover:bg-canvas' }}">{{ __('site.nav.product') }}</a>

            <div class="pt-3 pb-1">
                <div class="px-4 py-1 text-xs font-extrabold uppercase tracking-[0.14em] text-teal-primary">{{ __('site.nav.insight') }}</div>
                <div class="pl-2 space-y-1 mt-1">
                    <a href="{{ route('insight.recipes.index') }}" class="flex items-center min-h-[44px] px-3.5 rounded-xl text-sm {{ request()->routeIs('insight.recipes.*') ? 'bg-aqua-tint text-teal-dark font-bold' : 'text-ink font-medium hover:bg-canvas' }}">{{ __('site.nav.recipe') }}</a>
                    <a href="{{ route('insight.articles.index') }}" class="flex items-center min-h-[44px] px-3.5 rounded-xl text-sm {{ request()->routeIs('insight.articles.*') ? 'bg-aqua-tint text-teal-dark font-bold' : 'text-ink font-medium hover:bg-canvas' }}">{{ __('site.nav.article') }}</a>
                    <a href="{{ route('insight.sustainability') }}" class="flex items-center min-h-[44px] px-3.5 rounded-xl text-sm {{ request()->routeIs('insight.sustainability') ? 'bg-aqua-tint text-teal-dark font-bold' : 'text-ink font-medium hover:bg-canvas' }}">{{ __('site.nav.sustainability') }}</a>
                </div>
            </div>

            <div class="pt-3 border-t border-aqua/40">
                <a href="{{ route('partner') }}" class="flex items-center justify-center gap-2 w-full min-h-[48px] rounded-full bg-teal-primary hover:bg-teal-dark text-white font-bold text-sm transition-colors">
                    <span>{{ __('site.nav.partner_cta') }}</span>
                    <svg class="w-4 h-4 text-aqua" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                </a>
            </div>
        </div>
    </div>
</header>
