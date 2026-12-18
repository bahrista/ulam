@extends('layouts.app')

@section('title', __('site.nav.recipe').' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php use App\Support\UlamContent; @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-5 sm:px-8 pt-10 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.insight'), 'href' => route('insight.sustainability')],
                    ['label' => __('site.nav.recipe')],
                ],
            ])

            <div class="max-w-3xl space-y-4 mb-12">
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600">{{ __('site.recipes.eyebrow') }}</p>
                <h1 class="text-4xl sm:text-5xl font-display font-extrabold text-navy-900">{{ __('site.recipes.title') }}</h1>
                <p class="text-[17px] text-slate-600 leading-relaxed">{{ __('site.recipes.subtitle') }}</p>
            </div>

            <div class="grid md:grid-cols-3 gap-7">
                @foreach ($recipes as $recipe)
                    <a href="{{ route('insight.recipes.show', ['slug' => $recipe['slug']]) }}" class="group bg-white rounded-3xl overflow-hidden border border-slate-200 card-lift flex flex-col">
                        <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                            <x-media-image :src="$recipe['img']" :alt="UlamContent::tr($recipe['title'])" class="w-full h-full object-cover img-zoom" />
                        </div>
                        <div class="p-7 flex-1 flex flex-col justify-between">
                            <div>
                                <p class="text-xs font-bold text-ocean-600 mb-2">{{ UlamContent::tr($recipe['time']) }}</p>
                                <h2 class="text-2xl font-display font-bold text-navy-900 group-hover:text-ocean-600 mb-2.5">{{ UlamContent::tr($recipe['title']) }}</h2>
                                <p class="text-[15px] text-slate-600 leading-relaxed">{{ UlamContent::tr($recipe['summary']) }}</p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-slate-100 text-sm font-semibold text-ocean-600">{{ __('site.recipes.read_full') }} &rarr;</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
@endsection
