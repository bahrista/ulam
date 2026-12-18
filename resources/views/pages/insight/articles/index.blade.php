@extends('layouts.app')

@section('title', __('site.nav.article').' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php use App\Support\UlamContent; @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-5 sm:px-8 pt-10 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.insight'), 'href' => route('insight.sustainability')],
                    ['label' => __('site.nav.article')],
                ],
            ])

            <div class="max-w-3xl space-y-4 mb-12">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600">{{ __('site.articles.eyebrow') }}</p>
                <h1 class="text-4xl sm:text-5xl font-display font-extrabold text-navy-900">{{ __('site.articles.title') }}</h1>
                <p class="text-[17px] text-slate-600 leading-relaxed">{{ __('site.articles.subtitle') }}</p>
            </div>

            <div class="grid md:grid-cols-3 gap-7">
                @foreach ($articles as $article)
                    <a href="{{ route('insight.articles.show', ['slug' => $article['slug']]) }}" class="group bg-white rounded-3xl overflow-hidden border border-slate-200 card-lift flex flex-col">
                        <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                            <x-media-image :src="$article['img']" :alt="UlamContent::tr($article['title'])" class="w-full h-full object-cover img-zoom" />
                        </div>
                        <div class="p-7 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between text-xs font-bold text-ocean-600 mb-2">
                                    <span>{{ UlamContent::tr($article['tag']) }}</span>
                                    <span class="text-slate-400 font-medium">{{ $article['date'] }}</span>
                                </div>
                                <h2 class="text-xl font-display font-bold text-navy-900 group-hover:text-ocean-600 mb-3 leading-snug">{{ UlamContent::tr($article['title']) }}</h2>
                                <p class="text-[15px] text-slate-600 leading-relaxed">{{ UlamContent::tr($article['excerpt']) }}</p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-slate-100 text-sm font-semibold text-ocean-600">{{ __('site.articles.read') }} &rarr;</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        @include('partials.lead-banner')
    </div>
@endsection
