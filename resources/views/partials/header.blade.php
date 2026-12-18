@php
    $locale = app()->getLocale();
    $logoLight = $site['assets']['logo_light'] ?? '/assets/logo/ulam-logo.svg';

    $isHome = request()->routeIs('home');
    $isAbout = request()->routeIs('about');
    $isProducts = request()->routeIs('products.*');
    $isInsight = request()->routeIs('insight.*');

    $navLinkClass = fn (bool $active): string => 'px-3.5 py-2 rounded-full transition-colors '.($active ? 'bg-ocean-50 text-ocean-600 font-semibold' : 'text-navy-900 hover:bg-slate-100');
@endphp

<header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 h-20 flex items-center justify-between gap-4">
        {{-- Official Logo (Light Version) --}}
        <a href="{{ route('home') }}" class="flex items-center shrink-0 focus:outline-none" aria-label="{{ __('site.common.home_aria') }}">
            @if (\App\Support\UlamContent::assetExists($logoLight))
                <img src="{{ asset(ltrim($logoLight, '/')) }}" alt="{{ $site['brand'] ?? 'Ulam' }}" class="h-11 sm:h-12 w-auto object-contain" />
            @else
                <span class="font-display font-extrabold text-xl text-navy-900 tracking-tight">{{ $site['brand'] ?? 'Ulam' }}</span>
            @endif
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden lg:flex items-center gap-1 text-[15px] font-medium text-navy-900" aria-label="Primary Navigation">
            <a href="{{ route('home') }}" class="{{ $navLinkClass($isHome) }}">{{ __('site.nav.home') }}</a>
            <a href="{{ route('about') }}" class="{{ $navLinkClass($isAbout) }}">{{ __('site.nav.about') }}</a>
            <a href="{{ route('products.index') }}" class="{{ $navLinkClass($isProducts) }}">{{ __('site.nav.product') }}</a>

            {{-- Insight Dropdown --}}
            <div class="relative nav-dropdown">
                <a href="{{ route('insight.sustainability') }}" class="{{ $navLinkClass($isInsight) }} inline-flex items-center gap-1">
                    <span>{{ __('site.nav.insight') }}</span>
                    <svg class="w-4 h-4 opacity-70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </a>
                <div class="nav-dropdown-panel absolute left-0 top-full pt-2 w-56 z-50">
                    <div class="bg-white rounded-2xl shadow-xl border border-slate-200/90 p-2">
                        <a href="{{ route('insight.sustainability') }}" class="block px-3.5 py-2.5 rounded-xl text-sm hover:bg-slate-50 {{ request()->routeIs('insight.sustainability') ? 'bg-ocean-50 text-ocean-600 font-semibold' : 'text-navy-900' }}">
                            {{ __('site.nav.sustainability') }}
                        </a>
                        <a href="{{ route('insight.recipes.index') }}" class="block px-3.5 py-2.5 rounded-xl text-sm hover:bg-slate-50 {{ request()->routeIs('insight.recipes.*') ? 'bg-ocean-50 text-ocean-600 font-semibold' : 'text-navy-900' }}">
                            {{ __('site.nav.recipe') }}
                        </a>
                        <a href="{{ route('insight.articles.index') }}" class="block px-3.5 py-2.5 rounded-xl text-sm hover:bg-slate-50 {{ request()->routeIs('insight.articles.*') ? 'bg-ocean-50 text-ocean-600 font-semibold' : 'text-navy-900' }}">
                            {{ __('site.nav.article') }}
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        {{-- Right Controls: ID | EN Switch + Become a Partner CTA + Mobile Toggle --}}
        <div class="flex items-center gap-2.5 sm:gap-3">
            <div class="inline-flex items-center rounded-full bg-slate-100 p-1 border border-slate-200/80 text-xs font-semibold" role="group" aria-label="{{ __('site.common.language_switch') }}">
                <form action="{{ route('locale.switch', ['locale' => 'id']) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-2.5 py-1 rounded-full transition-colors cursor-pointer {{ $locale === 'id' ? 'bg-navy-900 text-white' : 'text-slate-600 hover:text-navy-900' }}" aria-pressed="{{ $locale === 'id' ? 'true' : 'false' }}">
                        ID
                    </button>
                </form>
                <form action="{{ route('locale.switch', ['locale' => 'en']) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-2.5 py-1 rounded-full transition-colors cursor-pointer {{ $locale === 'en' ? 'bg-navy-900 text-white' : 'text-slate-600 hover:text-navy-900' }}" aria-pressed="{{ $locale === 'en' ? 'true' : 'false' }}">
                        EN
                    </button>
                </form>
            </div>

            <a href="{{ route('partner') }}" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-navy-900 text-white text-sm font-semibold hover:bg-ocean-500 transition-colors shadow-sm">
                <span>{{ __('site.nav.partner_cta') }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
            </a>

            <button id="mobile-menu-btn" type="button" class="lg:hidden p-2.5 rounded-xl border border-slate-200 text-navy-900 hover:bg-slate-50" aria-label="{{ __('site.common.open_menu') }}" aria-expanded="false" aria-controls="mobile-menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200 bg-white px-5 py-5 max-h-[82vh] overflow-y-auto shadow-xl">
        <div class="space-y-1.5">
            <a href="{{ route('home') }}" class="block px-4 py-2.5 rounded-xl font-semibold {{ $isHome ? 'bg-ocean-50 text-ocean-600' : 'text-navy-900' }}">{{ __('site.nav.home') }}</a>
            <a href="{{ route('about') }}" class="block px-4 py-2.5 rounded-xl font-semibold {{ $isAbout ? 'bg-ocean-50 text-ocean-600' : 'text-navy-900' }}">{{ __('site.nav.about') }}</a>
            <a href="{{ route('products.index') }}" class="block px-4 py-2.5 rounded-xl font-semibold {{ $isProducts ? 'bg-ocean-50 text-ocean-600' : 'text-navy-900' }}">{{ __('site.nav.product') }}</a>

            <div class="pt-2 pb-1">
                <div class="px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('site.nav.insight') }}</div>
                <div class="pl-3 space-y-1 mt-1">
                    <a href="{{ route('insight.sustainability') }}" class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('insight.sustainability') ? 'bg-ocean-50 text-ocean-600 font-semibold' : 'text-slate-700' }}">{{ __('site.nav.sustainability') }}</a>
                    <a href="{{ route('insight.recipes.index') }}" class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('insight.recipes.*') ? 'bg-ocean-50 text-ocean-600 font-semibold' : 'text-slate-700' }}">{{ __('site.nav.recipe') }}</a>
                    <a href="{{ route('insight.articles.index') }}" class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('insight.articles.*') ? 'bg-ocean-50 text-ocean-600 font-semibold' : 'text-slate-700' }}">{{ __('site.nav.article') }}</a>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100">
                <a href="{{ route('partner') }}" class="flex items-center justify-center gap-2 w-full py-3 rounded-xl bg-navy-900 text-white font-semibold text-sm">{{ __('site.nav.partner_cta') }}</a>
            </div>
        </div>
    </div>
</header>
