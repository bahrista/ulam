<section class="max-w-7xl mx-auto px-5 sm:px-8 py-12 lg:py-18">
    <div class="ulam-card-hero p-7 sm:p-12 lg:p-14 relative overflow-hidden">
        <div class="absolute right-0 top-0 w-80 h-80 bg-aqua/15 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
        <div class="relative z-10 grid lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8 space-y-4">
                <span class="ulam-pill-accent px-3.5 py-1.5 text-[11px] uppercase tracking-[0.14em]">
                    {{ __('site.lead_banner.eyebrow') }}
                </span>
                <h2 class="text-2xl sm:text-4xl font-display font-extrabold text-white leading-tight">
                    {{ __('site.lead_banner.title') }}
                </h2>
                <p class="text-[16px] sm:text-[17px] text-aqua-pale max-w-2xl leading-relaxed">
                    {{ __('site.lead_banner.desc') }}
                </p>
            </div>
            <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3">
                <a href="{{ route('partner') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-full bg-aqua hover:bg-aqua-soft text-teal-dark font-extrabold text-sm sm:text-base transition-colors shadow-sm min-h-[48px]">
                    <span>{{ __('site.lead_banner.primary_btn') }}</span>
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                </a>
                <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-white/10 hover:bg-white/20 text-white font-bold text-sm border border-aqua/50 transition-colors min-h-[48px]">
                    {{ __('site.lead_banner.secondary_btn') }}
                </a>
            </div>
        </div>
    </div>
</section>
