<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', __('site.meta.title'))</title>
    <meta name="description" content="@yield('description', __('site.meta.description'))" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-canvas text-ink antialiased">
    @include('partials.header')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')

    @if (session('toast'))
        <div id="flash-toast" class="fixed bottom-5 right-5 left-5 sm:left-auto z-50 pointer-events-auto bg-teal-primary text-white px-5 py-3.5 rounded-2xl shadow-xl border border-aqua/50 text-sm font-medium flex items-center gap-3 page-fade" role="status" aria-live="polite">
            <span class="w-2.5 h-2.5 rounded-full bg-aqua shrink-0"></span>
            <span>{{ session('toast') }}</span>
        </div>
    @endif
</body>
</html>
