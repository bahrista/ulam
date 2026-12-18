@extends('layouts.app')

@section('title', \App\Support\UlamContent::tr($article['title']).' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php use App\Support\UlamContent; @endphp

    <div class="page-fade">
        <article class="max-w-4xl mx-auto px-5 sm:px-8 pt-10 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.article'), 'href' => route('insight.articles.index')],
                    ['label' => UlamContent::tr($article['tag'])],
                ],
            ])

            <div class="flex items-center gap-3 text-xs font-bold text-ocean-600 mb-3">
                <span class="px-3 py-1 rounded-full bg-ocean-50">{{ UlamContent::tr($article['tag']) }}</span>
                <span class="text-slate-400">{{ $article['date'] }} &middot; {{ UlamContent::tr($article['read_time']) }}</span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-display font-extrabold text-navy-900 leading-tight mb-6">{{ UlamContent::tr($article['title']) }}</h1>

            <div class="rounded-3xl overflow-hidden shadow-md aspect-[16/9] mb-10 bg-slate-100">
                <x-media-image :src="$article['img']" :alt="UlamContent::tr($article['title'])" class="w-full h-full object-cover" />
            </div>

            <div class="space-y-6 text-[17px] text-slate-700 leading-[1.8]">
                @foreach (UlamContent::tr($article['paragraphs']) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="mt-12 pt-8 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('insight.articles.index') }}" class="text-ocean-600 font-semibold hover:text-navy-900">&larr; {{ __('site.articles.all') }}</a>
                <a href="{{ route('partner') }}" class="px-6 py-3 rounded-full bg-navy-900 text-white text-sm font-semibold hover:bg-ocean-500 transition-colors">{{ __('site.articles.discuss') }}</a>
            </div>
        </article>
    </div>
@endsection
