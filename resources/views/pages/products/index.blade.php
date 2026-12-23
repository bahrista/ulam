@extends('layouts.app')

@section('title', __('site.nav.product').' — '.($site['brand'] ?? 'Ulam'))

@section('content')
    @php
        use App\Support\UlamContent;
        $selectedCount = count($selectedCategories);
        $categoryButtonText = $selectedCount === 0
            ? __('site.products.category_placeholder')
            : ($selectedCount === 1
                ? UlamContent::categoryLabel($selectedCategories[0])
                : __('site.products.category_selected_count', ['count' => $selectedCount]));
        $hasActiveFilters = $searchQuery !== '' || $selectedCount > 0 || $activeSort !== 'default';
    @endphp

    <div class="page-fade">
        <section class="max-w-7xl mx-auto px-4 sm:px-8 pt-8 pb-16">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => __('site.nav.home'), 'href' => route('home')],
                    ['label' => __('site.nav.product')],
                ],
            ])

            <div class="max-w-3xl space-y-4 mb-8">
                <span class="ulam-pill-dark px-4 py-1.5 text-[11px]">{{ __('site.products.eyebrow') }}</span>
                <h1 class="text-3xl sm:text-5xl font-display font-extrabold text-teal-dark leading-tight">{{ __('site.products.title') }}</h1>
                <p class="text-[16px] sm:text-[17px] text-muted leading-relaxed">{{ __('site.products.subtitle') }}</p>
            </div>

            {{-- Top Filter Bar: Search + Multi-Select Category Dropdown + Sort By --}}
            <form id="catalog-filter-form" method="GET" action="{{ route('products.index') }}" class="ulam-card p-4 sm:p-5 mb-6">
                <div class="grid lg:grid-cols-12 gap-3 items-center">
                    {{-- a. Search --}}
                    <div class="lg:col-span-5 relative flex items-center gap-2">
                        <input
                            id="catalog-search-input"
                            type="search"
                            name="q"
                            value="{{ $searchQuery }}"
                            placeholder="{{ __('site.products.search_placeholder') }}"
                            aria-label="{{ __('site.products.search_label') }}"
                            class="w-full px-4 py-3 rounded-xl border-[1.5px] border-aqua/80 bg-white text-ink text-sm font-medium outline-none"
                        />
                        <button
                            type="submit"
                            aria-label="{{ __('site.products.search_label') }}"
                            class="px-4 py-3 rounded-xl bg-teal-primary hover:bg-teal-dark text-white text-sm font-bold transition-colors shrink-0 cursor-pointer min-h-[46px] inline-flex items-center justify-center"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                    </div>

                    {{-- b. Category (Multi-Select Dropdown) --}}
                    <div id="catalog-category-dropdown" class="lg:col-span-4 relative">
                        <button
                            id="catalog-category-toggle"
                            type="button"
                            aria-expanded="false"
                            aria-controls="catalog-category-menu"
                            data-placeholder="{{ __('site.products.category_placeholder') }}"
                            data-count-template="{{ __('site.products.category_selected_count', ['count' => '__COUNT__']) }}"
                            class="w-full px-4 py-3 rounded-xl border-[1.5px] border-aqua/80 bg-white text-teal-dark text-sm font-bold flex items-center justify-between gap-2 cursor-pointer min-h-[46px] hover:bg-aqua-tint transition-colors"
                        >
                            <span id="catalog-category-label" class="truncate">{{ $categoryButtonText }}</span>
                            <svg class="w-4 h-4 shrink-0 opacity-75" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div
                            id="catalog-category-menu"
                            class="hidden absolute left-0 right-0 top-full mt-2 z-50 bg-white rounded-2xl shadow-xl border-[1.5px] border-aqua p-4 space-y-3"
                        >
                            <div class="catalog-dropdown-list space-y-2">
                                @foreach ($categories as $catKey => $catData)
                                    @php $catLabel = UlamContent::tr($catData['label'] ?? $catKey); @endphp
                                    <label class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl hover:bg-aqua-tint cursor-pointer text-sm text-teal-dark font-medium">
                                        <span class="flex items-center gap-2 min-w-0">
                                            <input
                                                type="checkbox"
                                                name="categories[]"
                                                value="{{ $catKey }}"
                                                data-label="{{ $catLabel }}"
                                                @checked(in_array($catKey, $selectedCategories, true))
                                                class="catalog-category-checkbox cursor-pointer"
                                            />
                                            <span class="truncate">{{ $catLabel }}</span>
                                        </span>
                                        <span class="text-xs font-bold text-muted shrink-0">({{ $categoryCounts[$catKey] ?? 0 }})</span>
                                    </label>
                                @endforeach
                            </div>
                            <div class="pt-3 border-t border-aqua/40 flex items-center justify-between gap-2">
                                <button
                                    id="catalog-category-reset"
                                    type="button"
                                    class="px-3.5 py-2 rounded-full bg-white border border-aqua text-teal-dark text-xs font-bold hover:bg-aqua-tint cursor-pointer"
                                >
                                    {{ __('site.products.reset_filter') }}
                                </button>
                                <button
                                    type="submit"
                                    class="px-4 py-2 rounded-full bg-teal-primary hover:bg-teal-dark text-white text-xs font-bold cursor-pointer"
                                >
                                    {{ __('site.products.apply_filter') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- c. Sort by --}}
                    <div class="lg:col-span-3">
                        <select
                            id="catalog-sort-select"
                            name="sort"
                            aria-label="{{ __('site.products.sort_label') }}"
                            class="w-full px-4 py-3 rounded-xl border-[1.5px] border-aqua/80 bg-white text-teal-dark text-sm font-bold cursor-pointer min-h-[46px] outline-none"
                        >
                            @foreach (__('site.products.sort_options') as $sortKey => $sortLabel)
                                <option value="{{ $sortKey }}" @selected($activeSort === $sortKey)>{{ $sortLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>

            {{-- Active Filter Summary Bar --}}
            <div class="flex flex-wrap items-center justify-between gap-3 mb-8 pb-4 border-b border-aqua/40">
                <div class="flex flex-wrap items-center gap-2">
                    <p class="text-sm font-bold text-teal-dark">
                        {{ __('site.products.showing_count', ['count' => count($products)]) }}
                    </p>
                    @foreach ($selectedCategories as $catSlug)
                        <span class="ulam-pill-soft px-3 py-1 text-xs">{{ UlamContent::categoryLabel($catSlug) }}</span>
                    @endforeach
                </div>
                @if ($hasActiveFilters)
                    <a href="{{ route('products.index') }}" class="text-xs font-bold text-teal-primary hover:text-teal-dark transition-colors">
                        {{ __('site.products.reset_filter') }}
                    </a>
                @endif
            </div>

            {{-- 4-Column Product Grid: 1:1 Cover + Name Only --}}
            @if (count($products) === 0)
                <div class="ulam-card p-12 text-center text-muted font-medium space-y-4">
                    <p>{{ __('site.products.empty') }}</p>
                    @if ($hasActiveFilters)
                        <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-teal-primary hover:bg-teal-dark text-white text-sm font-bold transition-colors">
                            {{ __('site.products.reset_filter') }}
                        </a>
                    @endif
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                    @foreach ($products as $product)
                        @php $isContain = ($product['img_fit'] ?? 'cover') === 'contain'; @endphp
                        <a href="{{ route('products.show', ['slug' => $product['slug']]) }}" class="group ulam-card overflow-hidden card-lift flex flex-col">
                            <div class="catalog-cover-square w-full {{ $isContain ? 'bg-white p-4' : 'bg-canvas' }} overflow-hidden">
                                <x-media-image :src="$product['img']" :alt="$product['name']" class="w-full h-full {{ $isContain ? 'object-contain' : 'object-cover' }} img-zoom" />
                            </div>
                            <div class="p-4 flex-1 flex items-center justify-center text-center">
                                <h2 class="text-sm sm:text-base font-display font-extrabold text-teal-dark group-hover:text-teal-primary transition-colors leading-snug">{{ $product['name'] }}</h2>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        @include('partials.lead-banner')
    </div>
@endsection
