@php
    $logoDark = $site['assets']['logo_dark'] ?? '/assets/logo/ulam-logo-white.svg';
    $address = $site['contact']['address'] ?? 'RT.7/RW.3, Senayan, Kebayoran Baru, South Jakarta City, Jakarta 12190, Indonesia';
    $email = $site['contact']['email'] ?? 'info@ulam.id';
    $marketplaces = $site['marketplaces'] ?? ['Shopee', 'Tokopedia', 'TikTok Shop', 'Lazada'];
    $productCategories = collect(__('site.products.filters'))->except('all');
@endphp

<footer class="bg-navy-950 text-slate-300 mt-auto">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 pt-16 pb-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">
            {{-- Brand & Social Media --}}
            <div class="lg:col-span-4 space-y-5">
                <a href="{{ route('home') }}" class="inline-block" aria-label="{{ __('site.common.home_aria') }}">
                    @if (\App\Support\UlamContent::assetExists($logoDark))
                        <img src="{{ asset(ltrim($logoDark, '/')) }}" alt="{{ $site['brand'] ?? 'Ulam' }}" class="h-12 w-auto object-contain" />
                    @else
                        <span class="font-display font-extrabold text-xl text-white tracking-tight">{{ $site['brand'] ?? 'Ulam' }}</span>
                    @endif
                </a>
                <p class="text-[15px] text-slate-300 leading-relaxed max-w-sm">{{ __('site.footer.tagline') }}</p>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">{{ __('site.footer.follow_us') }}</p>
                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('partner', ['social' => 'linkedin']) }}" aria-label="LinkedIn" title="LinkedIn" class="w-10 h-10 rounded-full bg-white/10 hover:bg-ocean-500 text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                        </a>
                        <a href="{{ route('partner', ['social' => 'instagram']) }}" aria-label="Instagram" title="Instagram" class="w-10 h-10 rounded-full bg-white/10 hover:bg-ocean-500 text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/></svg>
                        </a>
                        <a href="{{ route('partner', ['social' => 'facebook']) }}" aria-label="Facebook" title="Facebook" class="w-10 h-10 rounded-full bg-white/10 hover:bg-ocean-500 text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                        </a>
                        <a href="{{ route('partner', ['social' => 'youtube']) }}" aria-label="YouTube" title="YouTube" class="w-10 h-10 rounded-full bg-white/10 hover:bg-ocean-500 text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Sitemap: Company --}}
            <div class="lg:col-span-2">
                <h4 class="text-white font-display font-semibold text-sm uppercase tracking-wider mb-4">{{ __('site.footer.col_explore') }}</h4>
                <ul class="space-y-2.5 text-[15px]">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">{{ __('site.nav.home') }}</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">{{ __('site.nav.about') }}</a></li>
                    <li><a href="{{ route('insight.sustainability') }}" class="hover:text-white transition-colors">{{ __('site.nav.sustainability') }}</a></li>
                    <li><a href="{{ route('insight.recipes.index') }}" class="hover:text-white transition-colors">{{ __('site.nav.recipe') }}</a></li>
                    <li><a href="{{ route('insight.articles.index') }}" class="hover:text-white transition-colors">{{ __('site.nav.article') }}</a></li>
                    <li><a href="{{ route('partner') }}" class="text-ocean-400 hover:text-white font-medium transition-colors">{{ __('site.footer.partner_link') }}</a></li>
                </ul>
            </div>

            {{-- Sitemap: Products --}}
            <div class="lg:col-span-3">
                <h4 class="text-white font-display font-semibold text-sm uppercase tracking-wider mb-4">{{ __('site.footer.col_products') }}</h4>
                <ul class="space-y-2.5 text-[15px]">
                    @foreach ($productCategories as $categoryKey => $categoryLabel)
                        <li>
                            <a href="{{ route('products.index', ['category' => $categoryKey]) }}" class="hover:text-white transition-colors">{{ $categoryLabel }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Contact & Official Marketplaces --}}
            <div class="lg:col-span-3 space-y-5">
                <div>
                    <h4 class="text-white font-display font-semibold text-sm uppercase tracking-wider mb-4">{{ __('site.footer.col_contact') }}</h4>
                    <p class="text-sm text-slate-300 leading-relaxed">{{ $address }}</p>
                    <a href="mailto:{{ $email }}" class="inline-block mt-2 text-sm font-medium text-ocean-400 hover:text-white">{{ $email }}</a>
                </div>
                <div>
                    <h4 class="text-white font-display font-semibold text-xs uppercase tracking-wider mb-2.5">{{ __('site.footer.official_stores') }}</h4>
                    <div class="flex flex-wrap gap-2 text-xs">
                        @foreach ($marketplaces as $store)
                            <span class="px-2.5 py-1 rounded-full bg-white/10 text-slate-200">{{ $store }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-400">
            <p>{{ __('site.footer.copyright') }}</p>
            <div class="flex items-center gap-6">
                <a href="{{ route('insight.recipes.index') }}" class="hover:text-white transition-colors">{{ __('site.nav.recipe') }}</a>
                <a href="{{ route('insight.articles.index') }}" class="hover:text-white transition-colors">{{ __('site.nav.article') }}</a>
                <a href="{{ route('partner') }}" class="hover:text-white transition-colors">{{ __('site.nav.partner_cta') }}</a>
            </div>
        </div>
    </div>
</footer>
