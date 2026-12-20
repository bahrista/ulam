@extends('layouts.app')

@section('title', \App\Support\UlamContent::tr($article['title']).' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php use App\Support\UlamContent; @endphp

    <div class="page-fade">
        <article class="max-w-4xl mx-auto px-4 sm:px-8 pt-8 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.article'), 'href' => route('insight.articles.index')],
                    ['label' => UlamContent::tr($article['tag'])],
                ],
            ])

            <div class="flex flex-wrap items-center gap-3 text-xs font-bold mb-4">
                <span class="ulam-pill-accent px-3.5 py-1 uppercase tracking-wide">{{ UlamContent::tr($article['tag']) }}</span>
                <span class="text-muted">{{ $article['date'] }} &middot; {{ UlamContent::tr($article['read_time']) }}</span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-display font-extrabold text-teal-dark leading-tight mb-6">{{ UlamContent::tr($article['title']) }}</h1>

            <div class="rounded-[24px] overflow-hidden border-2 border-aqua shadow-md aspect-[16/9] mb-10 bg-white">
                <x-media-image :src="$article['img']" :alt="UlamContent::tr($article['title'])" class="w-full h-full object-cover" />
            </div>

            <div class="ulam-card p-6 sm:p-10 space-y-5 text-[16.5px] text-ink leading-[1.75]">
                @foreach (UlamContent::tr($article['paragraphs']) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="mt-10 pt-6 border-t border-aqua/50 flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('insight.articles.index') }}" class="text-teal-primary font-bold hover:text-teal-dark">&larr; {{ __('site.articles.all') }}</a>
                <a href="{{ route('partner') }}" class="px-6 py-3 rounded-full bg-teal-primary hover:bg-teal-dark text-white text-sm font-bold transition-colors min-h-[44px] inline-flex items-center">{{ __('site.articles.discuss') }}</a>
            </div>
        </article>
    </div>
@endsection
