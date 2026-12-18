<section class="max-w-7xl mx-auto px-5 sm:px-8 py-16 lg:py-20">
    <div class="rounded-3xl bg-navy-900 text-white p-8 sm:p-12 lg:p-16 relative overflow-hidden">
        <div class="absolute right-0 top-0 w-96 h-96 bg-ocean-500/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
        <div class="relative z-10 grid lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8 space-y-4">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-400">{{ __('site.lead_banner.eyebrow') }}</p>
                <h2 class="text-3xl sm:text-4xl font-display font-bold leading-tight">{{ __('site.lead_banner.title') }}</h2>
                <p class="text-[17px] text-slate-300 max-w-2xl leading-relaxed">{{ __('site.lead_banner.desc') }}</p>
            </div>
            <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3">
                <a href="{{ route('partner') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-full bg-ocean-500 hover:bg-ocean-400 text-white font-semibold text-base transition-colors shadow-lg">
                    <span>{{ __('site.lead_banner.primary_btn') }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9"/></svg>
                </a>
                <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-white/10 hover:bg-white/15 text-white font-semibold text-sm border border-white/15 transition-colors">
                    {{ __('site.lead_banner.secondary_btn') }}
                </a>
            </div>
        </div>
    </div>
</section>
