<nav aria-label="{{ __('site.common.breadcrumb') }}" class="flex flex-wrap items-center gap-2 text-sm text-slate-500 mb-6">
    @foreach ($items as $index => $item)
        @if ($index < count($items) - 1 && ! empty($item['href']))
            <a href="{{ $item['href'] }}" class="hover:text-ocean-600 transition-colors">{{ $item['label'] }}</a>
            <span class="text-slate-300">/</span>
        @else
            <span class="text-navy-900 font-medium">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
