@php
    $logoDark = $site['assets']['logo_dark'] ?? '/assets/logo/ulam-logo-white.svg';
    $address = $site['contact']['address'] ?? 'RT.7/RW.3, Senayan, Kebayoran Baru, Jakarta Selatan 12190, Indonesia';
    $email = $site['contact']['email'] ?? 'info@ulam.co.id';
    $website = $site['website'] ?? 'ulam.co.id';
    $hashtag = $site['hashtag'] ?? '#ProteinPerairanNusantara';
    $socialHandle = $site['accounts']['social_handle'] ?? '@proteindariulam';
    $linkedinName = $site['accounts']['linkedin_name'] ?? 'Ulam Indonesia';
    $marketplaces = $site['marketplaces'] ?? ['TikTok Shop', 'Shopee', 'Tokopedia'];
    $productCategories = collect(__('site.products.filters'))->except('all');
@endphp

<footer class="bg-teal-primary text-aqua-pale mt-auto border-t border-aqua/30">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 pt-14 pb-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-aqua/25">
            {{-- Brand & Official Social Media --}}
            <div class="lg:col-span-4 space-y-5">
                <a href="{{ route('home') }}" class="inline-block" aria-label="{{ __('site.common.home_aria') }}">
                    @if (\App\Support\UlamContent::assetExists($logoDark))
                        <img src="{{ asset(ltrim($logoDark, '/')) }}" alt="{{ $site['brand'] ?? 'Ulam' }}" class="h-11 sm:h-12 w-auto object-contain" />
                    @else
                        <span class="font-display font-extrabold text-2xl text-white tracking-tight">ULAM</span>
                    @endif
                </a>
                <p class="text-[15px] text-aqua-pale leading-relaxed max-w-sm">{{ __('site.footer.tagline') }}</p>
                <div class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-aqua text-teal-dark text-xs font-extrabold tracking-wide">
                    {{ $hashtag }}
                </div>
                <div class="pt-1">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-aqua mb-3">{{ __('site.footer.follow_us') }}</p>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="https://www.tiktok.com/@proteindariulam" target="_blank" rel="noopener noreferrer" aria-label="TikTok {{ $socialHandle }}" title="TikTok {{ $socialHandle }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/10 hover:bg-aqua text-white hover:text-teal-dark text-xs font-bold transition-colors border border-aqua/30">
                            <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                            <span>TikTok</span>
                        </a>
                        <a href="https://www.instagram.com/proteindariulam" target="_blank" rel="noopener noreferrer" aria-label="Instagram {{ $socialHandle }}" title="Instagram {{ $socialHandle }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/10 hover:bg-aqua text-white hover:text-teal-dark text-xs font-bold transition-colors border border-aqua/30">
                            <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/></svg>
                            <span>Instagram</span>
                        </a>
                        <a href="https://www.linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn {{ $linkedinName }}" title="LinkedIn {{ $linkedinName }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/10 hover:bg-aqua text-white hover:text-teal-dark text-xs font-bold transition-colors border border-aqua/30">
                            <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                            <span>{{ $linkedinName }}</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Sitemap: Jelajahi --}}
            <div class="lg:col-span-2">
                <h4 class="text-white font-display font-bold text-sm uppercase tracking-[0.12em] mb-4">{{ __('site.footer.col_explore') }}</h4>
                <ul class="space-y-2.5 text-[15px]">
                    <li><a href="{{ route('home') }}" class="text-aqua-pale hover:text-white transition-colors">{{ __('site.nav.home') }}</a></li>
                    <li><a href="{{ route('about') }}" class="text-aqua-pale hover:text-white transition-colors">{{ __('site.nav.about') }}</a></li>
                    <li><a href="{{ route('insight.recipes.index') }}" class="text-aqua-pale hover:text-white transition-colors">{{ __('site.nav.recipe') }}</a></li>
                    <li><a href="{{ route('insight.articles.index') }}" class="text-aqua-pale hover:text-white transition-colors">{{ __('site.nav.article') }}</a></li>
                    <li><a href="{{ route('insight.sustainability') }}" class="text-aqua-pale hover:text-white transition-colors">{{ __('site.nav.sustainability') }}</a></li>
                    <li><a href="{{ route('partner') }}" class="text-aqua hover:text-white font-bold transition-colors">{{ __('site.footer.partner_link') }}</a></li>
                </ul>
            </div>

            {{-- Sitemap: Katalog Produk --}}
            <div class="lg:col-span-3">
                <h4 class="text-white font-display font-bold text-sm uppercase tracking-[0.12em] mb-4">{{ __('site.footer.col_products') }}</h4>
                <ul class="space-y-2.5 text-[15px]">
                    @foreach ($productCategories as $categoryKey => $categoryLabel)
                        <li>
                            <a href="{{ route('products.index', ['category' => $categoryKey]) }}" class="text-aqua-pale hover:text-white transition-colors">{{ $categoryLabel }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Akun, Kontak & Toko Resmi --}}
            <div class="lg:col-span-3 space-y-5">
                <div>
                    <h4 class="text-white font-display font-bold text-sm uppercase tracking-[0.12em] mb-4">{{ __('site.footer.col_contact') }}</h4>
                    <p class="text-sm text-aqua-pale leading-relaxed">{{ $address }}</p>
                    <div class="mt-3 space-y-1.5 text-sm">
                        <a href="mailto:{{ $email }}" class="block font-bold text-aqua hover:text-white transition-colors">{{ $email }}</a>
                        <a href="{{ route('home') }}" class="block font-semibold text-white hover:text-aqua transition-colors">{{ $website }}</a>
                    </div>
                </div>
                <div>
                    <h4 class="text-white font-display font-bold text-xs uppercase tracking-[0.12em] mb-2.5">{{ __('site.footer.official_stores') }}</h4>
                    <div class="flex flex-wrap gap-2 text-xs">
                        @foreach ($marketplaces as $store)
                            <span class="px-3 py-1 rounded-full bg-white/10 text-white border border-aqua/30 font-semibold">{{ $store }}</span>
                        @endforeach
                        <span class="px-3 py-1 rounded-full bg-aqua text-teal-dark font-bold">Alfamart &amp; Indomaret</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-aqua-pale">
            <p>{{ __('site.footer.copyright') }}</p>
            <div class="flex flex-wrap items-center justify-center gap-6 font-medium">
                <a href="{{ route('insight.recipes.index') }}" class="hover:text-white transition-colors">{{ __('site.nav.recipe') }}</a>
                <a href="{{ route('insight.articles.index') }}" class="hover:text-white transition-colors">{{ __('site.nav.article') }}</a>
                <a href="{{ route('partner') }}" class="text-aqua hover:text-white font-bold transition-colors">{{ __('site.nav.partner_cta') }}</a>
            </div>
        </div>
    </div>
</footer>
