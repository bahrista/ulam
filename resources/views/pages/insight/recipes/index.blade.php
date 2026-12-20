@extends('layouts.app')

@section('title', __('site.nav.recipe').' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php use App\Support\UlamContent; @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-4 sm:px-8 pt-8 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.insight'), 'href' => route('insight.recipes.index')],
                    ['label' => __('site.nav.recipe')],
                ],
            ])

            <div class="max-w-3xl space-y-4 mb-10">
                <span class="ulam-pill-dark px-4 py-1.5 text-[11px]">{{ __('site.recipes.eyebrow') }}</span>
                <h1 class="text-3xl sm:text-5xl font-display font-extrabold text-teal-dark leading-tight">{{ __('site.recipes.title') }}</h1>
                <p class="text-[16px] sm:text-[17px] text-muted leading-relaxed">{{ __('site.recipes.subtitle') }}</p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach ($recipes as $recipe)
                    <a href="{{ route('insight.recipes.show', ['slug' => $recipe['slug']]) }}" class="group ulam-card overflow-hidden card-lift flex flex-col">
                        <div class="aspect-[16/10] overflow-hidden bg-canvas">
                            <x-media-image :src="$recipe['img']" :alt="UlamContent::tr($recipe['title'])" class="w-full h-full object-cover img-zoom" />
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div class="space-y-2.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if (! empty($recipe['tag']))
                                        <span class="ulam-pill-soft px-3 py-1 text-[11px]">{{ UlamContent::tr($recipe['tag']) }}</span>
                                    @endif
                                    <span class="text-xs font-bold text-muted">{{ UlamContent::tr($recipe['time']) }}</span>
                                </div>
                                <h2 class="text-2xl font-display font-extrabold text-teal-dark group-hover:text-teal-primary transition-colors">{{ UlamContent::tr($recipe['title']) }}</h2>
                                <p class="text-[15px] text-muted leading-relaxed">{{ UlamContent::tr($recipe['summary']) }}</p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-aqua/40 text-sm font-bold text-teal-primary group-hover:text-teal-dark">{{ __('site.recipes.read_full') }} &rarr;</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        @include('partials.lead-banner')
    </div>
@endsection
