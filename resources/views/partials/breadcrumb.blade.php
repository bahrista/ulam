<nav aria-label="{{ __('site.common.breadcrumb') }}" class="flex flex-wrap items-center gap-2 text-sm text-muted mb-6">
    @foreach ($items as $index => $item)
        @if ($index < count($items) - 1 && ! empty($item['href']))
            <a href="{{ $item['href'] }}" class="hover:text-teal-primary transition-colors">{{ $item['label'] }}</a>
            <span class="text-aqua font-bold">/</span>
        @else
            <span class="text-teal-dark font-semibold">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
