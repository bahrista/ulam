@extends('layouts.app')

@section('title', \App\Support\UlamContent::tr($recipe['title']).' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php use App\Support\UlamContent; @endphp

    <div class="page-fade">
        <section class="max-w-5xl mx-auto px-5 sm:px-8 pt-10 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.recipe'), 'href' => route('insight.recipes.index')],
                    ['label' => UlamContent::tr($recipe['title'])],
                ],
            ])

            <p class="text-xs font-bold uppercase tracking-[0.18em] text-ocean-600 mb-2">{{ UlamContent::tr($recipe['time']) }}</p>
            <h1 class="text-4xl sm:text-5xl font-display font-extrabold text-navy-900 mb-4">{{ UlamContent::tr($recipe['title']) }}</h1>
            <p class="text-[17px] text-slate-600 mb-8">{{ UlamContent::tr($recipe['summary']) }}</p>

            <div class="rounded-3xl overflow-hidden shadow-md aspect-[16/9] mb-10 bg-slate-100">
                <x-media-image :src="$recipe['img']" :alt="UlamContent::tr($recipe['title'])" class="w-full h-full object-cover" />
            </div>

            <div class="grid md:grid-cols-12 gap-8">
                <div class="md:col-span-5 bg-mist rounded-3xl p-7 border border-slate-200/80 h-fit">
                    <h2 class="text-xl font-display font-bold text-navy-900 mb-4">{{ __('site.recipes.ingredients') }}</h2>
                    <ul class="space-y-3 text-[15px] text-slate-700">
                        @foreach (UlamContent::tr($recipe['ingredients']) as $ingredient)
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-ocean-500 mt-2.5 shrink-0"></span>
                                <span>{{ $ingredient }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-6 pt-5 border-t border-slate-200">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">{{ __('site.recipes.recommended') }}</p>
                        <p class="text-sm font-semibold text-navy-900">{{ $recipe['product_used'] }}</p>
                    </div>
                </div>
                <div class="md:col-span-7 bg-white rounded-3xl p-7 border border-slate-200/90">
                    <h2 class="text-xl font-display font-bold text-navy-900 mb-5">{{ __('site.recipes.steps') }}</h2>
                    <ol class="space-y-5">
                        @foreach (UlamContent::tr($recipe['steps']) as $index => $step)
                            <li class="flex items-start gap-4 text-[16px] text-slate-700">
                                <span class="w-8 h-8 rounded-full bg-navy-900 text-white font-display font-bold text-sm flex items-center justify-center shrink-0">{{ $index + 1 }}</span>
                                <span class="pt-1 leading-relaxed">{{ $step }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>

            <div class="mt-10">
                <a href="{{ route('insight.recipes.index') }}" class="inline-flex items-center gap-2 text-ocean-600 font-semibold hover:text-navy-900">&larr; {{ __('site.recipes.back') }}</a>
            </div>
        </section>
    </div>
@endsection
