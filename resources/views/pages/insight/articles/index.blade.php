@extends('layouts.app')

@section('title', __('site.nav.article').' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php use App\Support\UlamContent; @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-4 sm:px-8 pt-8 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.insight'), 'href' => route('insight.recipes.index')],
                    ['label' => __('site.nav.article')],
                ],
            ])

            <div class="max-w-3xl space-y-4 mb-10">
                <span class="ulam-pill-dark px-4 py-1.5 text-[11px]">{{ __('site.articles.eyebrow') }}</span>
                <h1 class="text-3xl sm:text-5xl font-display font-extrabold text-teal-dark leading-tight">{{ __('site.articles.title') }}</h1>
                <p class="text-[16px] sm:text-[17px] text-muted leading-relaxed">{{ __('site.articles.subtitle') }}</p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach ($articles as $article)
                    <a href="{{ route('insight.articles.show', ['slug' => $article['slug']]) }}" class="group ulam-card overflow-hidden card-lift flex flex-col">
                        <div class="aspect-[16/10] overflow-hidden bg-canvas">
                            <x-media-image :src="$article['img']" :alt="UlamContent::tr($article['title'])" class="w-full h-full object-cover img-zoom" />
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <span class="ulam-pill-soft px-3 py-1 text-[11px] uppercase tracking-wide">{{ UlamContent::tr($article['tag']) }}</span>
                                    <span class="text-xs text-muted font-medium">{{ $article['date'] }}</span>
                                </div>
                                <h2 class="text-xl font-display font-extrabold text-teal-dark group-hover:text-teal-primary transition-colors mb-2.5 leading-snug">{{ UlamContent::tr($article['title']) }}</h2>
                                <p class="text-[15px] text-muted leading-relaxed">{{ UlamContent::tr($article['excerpt']) }}</p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-aqua/40 text-sm font-bold text-teal-primary group-hover:text-teal-dark">{{ __('site.articles.read') }} &rarr;</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        @include('partials.lead-banner')
    </div>
@endsection
