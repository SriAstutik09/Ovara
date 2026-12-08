<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ __('brand.meta_description') }}">

    <title>@yield('title', __('brand.meta_title', ['name' => __('brand.name')]))</title>

    {{-- Prevent flash of wrong theme before first paint --}}
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('ovara_theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (saved === 'dark' || (!saved && prefersDark)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>

    {{-- Editorial & UI Typography with display=swap --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,SOFT,wght@0,9..144,50..100,400..700;1,9..144,50..100,400..600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased selection:bg-[var(--pink-soft)] selection:text-[var(--text)]">
    {{-- Accessible skip link --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:rounded-full focus:bg-[var(--pink-deep)] focus:text-white focus:font-medium">
        {{ __('brand.skip_to_content') }}
    </a>

    {{-- Living Hormone Molecules Canvas (Fixed Behind Content) --}}
    <canvas id="molecules-canvas" aria-hidden="true" class="fixed inset-0 w-full h-full pointer-events-none z-0"></canvas>

    {{-- Soft Custom Cursor Halo --}}
    <div id="cursor-halo" aria-hidden="true" class="cursor-halo"></div>

    <div class="relative z-10 flex flex-col min-h-screen">
        @include('partials.header')

        <main id="main-content" class="flex-1">
            @yield('content')
        </main>

        @include('partials.footer')
    </div>

    @include('partials.chat-widget')
</body>
</html>
