@extends('layouts.app')

@section('title', \App\Support\UlamContent::tr($recipe['title']).' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php use App\Support\UlamContent; @endphp

    <div class="page-fade">
        <section class="max-w-5xl mx-auto px-4 sm:px-8 pt-8 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.recipe'), 'href' => route('insight.recipes.index')],
                    ['label' => UlamContent::tr($recipe['title'])],
                ],
            ])

            <div class="flex flex-wrap items-center gap-2.5 mb-3">
                @if (! empty($recipe['tag']))
                    <span class="ulam-pill-accent px-3.5 py-1 text-xs">{{ UlamContent::tr($recipe['tag']) }}</span>
                @endif
                <span class="text-xs font-bold uppercase tracking-[0.14em] text-teal-primary">{{ UlamContent::tr($recipe['time']) }}</span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-display font-extrabold text-teal-dark leading-tight mb-4">{{ UlamContent::tr($recipe['title']) }}</h1>
            <p class="text-[16px] sm:text-[17px] text-muted leading-relaxed mb-8">{{ UlamContent::tr($recipe['summary']) }}</p>

            <div class="rounded-[24px] overflow-hidden border-2 border-aqua shadow-md aspect-[16/9] mb-10 bg-white">
                <x-media-image :src="$recipe['img']" :alt="UlamContent::tr($recipe['title'])" class="w-full h-full object-cover" />
            </div>

            <div class="grid md:grid-cols-12 gap-6 sm:gap-8">
                <div class="md:col-span-5 ulam-card-soft p-6 sm:p-7 h-fit">
                    <h2 class="text-xl font-display font-extrabold text-teal-dark mb-4">{{ __('site.recipes.ingredients') }}</h2>
                    <ul class="space-y-3 text-[15px] text-ink">
                        @foreach (UlamContent::tr($recipe['ingredients']) as $ingredient)
                            <li class="flex items-start gap-2.5">
                                <span class="w-2 h-2 rounded-full bg-teal-primary mt-2 shrink-0"></span>
                                <span>{{ $ingredient }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-6 pt-5 border-t border-aqua">
                        <p class="text-xs font-extrabold uppercase tracking-[0.12em] text-teal-primary mb-1">{{ __('site.recipes.recommended') }}</p>
                        <p class="text-sm font-bold text-teal-dark">{{ $recipe['product_used'] }}</p>
                    </div>
                </div>
                <div class="md:col-span-7 ulam-card p-6 sm:p-7">
                    <h2 class="text-xl font-display font-extrabold text-teal-dark mb-5">{{ __('site.recipes.steps') }}</h2>
                    <ol class="space-y-5">
                        @foreach (UlamContent::tr($recipe['steps']) as $index => $step)
                            <li class="flex items-start gap-4 text-[15.5px] text-ink">
                                <span class="w-8 h-8 rounded-full bg-teal-primary text-white font-display font-extrabold text-sm flex items-center justify-center shrink-0">{{ $index + 1 }}</span>
                                <span class="pt-0.5 leading-relaxed">{{ $step }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>

            <div class="mt-10 flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('insight.recipes.index') }}" class="inline-flex items-center gap-2 text-teal-primary font-bold hover:text-teal-dark">&larr; {{ __('site.recipes.back') }}</a>
                <a href="{{ route('products.index', ['category' => 'canned-tuna']) }}" class="px-6 py-3 rounded-full bg-aqua hover:bg-aqua-soft text-teal-dark text-sm font-extrabold transition-colors min-h-[44px] inline-flex items-center">{{ __('site.hero.cta1') }}</a>
            </div>
        </section>
    </div>
@endsection
