@php
    $currentLocale = app()->getLocale();
    $isHome = request()->routeIs('home');
    $prefix = $isHome ? '' : route('home', [], false);
@endphp

<header
    x-data="ovaraHeader()"
    :class="scrolled ? 'bg-[var(--surface-glass)] backdrop-blur-xl border-b border-[var(--pink-border)] shadow-sm' : 'bg-transparent border-b border-transparent'"
    class="sticky top-0 z-40 transition-all duration-300"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        {{-- Brand Mark (String-of-Pearls Cycle Emblem) --}}
        <a href="{{ route('home') }}" class="group inline-flex items-center gap-2.5 focus:outline-none">
            <span class="relative flex items-center justify-center w-9 h-9 rounded-full bg-[var(--pink-soft)] border border-[var(--pink-border)] transition-transform duration-300 group-hover:rotate-12">
                <svg class="w-5 h-5 text-[var(--pink-deep)]" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                    <ellipse cx="14" cy="14" rx="10.5" ry="7.8" stroke="currentColor" stroke-width="1.6" stroke-dasharray="3 2.2"/>
                    <circle cx="7.5" cy="10.5" r="2.1" fill="currentColor"/>
                    <circle cx="13.5" cy="7.2" r="1.8" fill="currentColor" opacity="0.85"/>
                    <circle cx="19.8" cy="9.8" r="2.2" fill="currentColor"/>
                    <circle cx="21.2" cy="16.2" r="1.7" fill="currentColor" opacity="0.75"/>
                    <circle cx="14" cy="14" r="2.6" fill="var(--red)"/>
                </svg>
            </span>
            <span class="font-editorial text-xl font-semibold tracking-tight text-[var(--text)]">
                {{ __('brand.name') }}
            </span>
        </a>

        {{-- Desktop Anchor Navigation --}}
        <nav aria-label="Primary" class="hidden md:flex items-center gap-1 lg:gap-2 text-sm font-medium">
            <a href="{{ $prefix }}#beranda" class="px-3 py-1.5 rounded-full text-[var(--muted)] hover:text-[var(--pink-deep)] hover:bg-[var(--surface-subtle)] transition-colors">
                {{ __('nav.home') }}
            </a>
            <a href="{{ $prefix }}#kenali-pcos" class="px-3 py-1.5 rounded-full text-[var(--muted)] hover:text-[var(--pink-deep)] hover:bg-[var(--surface-subtle)] transition-colors">
                {{ __('nav.learn') }}
            </a>
            <a href="{{ $prefix }}#periksa" class="px-3 py-1.5 rounded-full text-[var(--muted)] hover:text-[var(--pink-deep)] hover:bg-[var(--surface-subtle)] transition-colors">
                {{ __('nav.screen') }}
            </a>
            <button
                type="button"
                @click="$dispatch('ovara:open-chat')"
                class="px-3 py-1.5 rounded-full text-[var(--muted)] hover:text-[var(--pink-deep)] hover:bg-[var(--surface-subtle)] transition-colors cursor-pointer"
            >
                {{ __('nav.ask_ai') }}
            </button>
            <a href="{{ $prefix }}#tentang-saya" class="px-3 py-1.5 rounded-full text-[var(--muted)] hover:text-[var(--pink-deep)] hover:bg-[var(--surface-subtle)] transition-colors">
                {{ __('nav.about') }}
            </a>
            <a
                href="{{ route('methodology') }}"
                class="px-3 py-1.5 rounded-full transition-colors {{ request()->routeIs('methodology') ? 'bg-[var(--pink-soft)] text-[var(--pink-deep)] font-semibold' : 'text-[var(--muted)] hover:text-[var(--pink-deep)] hover:bg-[var(--surface-subtle)]' }}"
            >
                {{ __('nav.methodology') }}
            </a>
        </nav>

        {{-- Right Controls: Bilingual Switcher + Theme Toggle + Mobile Menu Button --}}
        <div class="flex items-center gap-2">
            {{-- ID / EN Toggle (Native GET Links with Scroll Preservation) --}}
            <div
                role="group"
                aria-label="{{ __('brand.toggle_lang') }}"
                class="inline-flex items-center p-0.5 rounded-full bg-[var(--surface-subtle)] border border-[var(--pink-border)] font-mono text-xs"
            >
                <a
                    href="{{ route('locale.switch.get', ['locale' => 'id'], false) }}"
                    onclick="try{sessionStorage.setItem('ovara_scroll_y',String(window.scrollY))}catch(e){}"
                    class="px-2.5 py-1 rounded-full transition-all cursor-pointer {{ $currentLocale === 'id' ? 'bg-[var(--pink-deep)] text-white font-semibold shadow-xs' : 'text-[var(--muted)] hover:text-[var(--text)]' }}"
                    aria-current="{{ $currentLocale === 'id' ? 'true' : 'false' }}"
                >
                    ID
                </a>
                <a
                    href="{{ route('locale.switch.get', ['locale' => 'en'], false) }}"
                    onclick="try{sessionStorage.setItem('ovara_scroll_y',String(window.scrollY))}catch(e){}"
                    class="px-2.5 py-1 rounded-full transition-all cursor-pointer {{ $currentLocale === 'en' ? 'bg-[var(--pink-deep)] text-white font-semibold shadow-xs' : 'text-[var(--muted)] hover:text-[var(--text)]' }}"
                    aria-current="{{ $currentLocale === 'en' ? 'true' : 'false' }}"
                >
                    EN
                </a>
            </div>

            {{-- Dark / Light Toggle --}}
            <button
                type="button"
                @click="toggleTheme()"
                :aria-label="isDark ? '{{ __('brand.theme_light') }}' : '{{ __('brand.theme_dark') }}'"
                class="w-9 h-9 rounded-full inline-flex items-center justify-center bg-[var(--surface-subtle)] border border-[var(--pink-border)] text-[var(--pink-deep)] hover:scale-105 transition-transform cursor-pointer"
            >
                {{-- Sun icon (shown in dark mode) --}}
                <svg x-cloak x-show="isDark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="12" r="4"/>
                    <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"/>
                </svg>
                {{-- Crescent Moon icon (shown in light mode) --}}
                <svg x-show="!isDark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3a7 7 0 109.79 9.79z"/>
                </svg>
            </button>

            {{-- Mobile Hamburger --}}
            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                :aria-expanded="mobileOpen.toString()"
                :aria-label="mobileOpen ? '{{ __('nav.close_menu') }}' : '{{ __('nav.open_menu') }}'"
                class="md:hidden w-9 h-9 rounded-full inline-flex items-center justify-center bg-[var(--surface-subtle)] border border-[var(--pink-border)] text-[var(--text)]"
            >
                <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h11"/>
                </svg>
                <svg x-cloak x-show="mobileOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Dropdown Drawer --}}
    <div
        x-cloak
        x-show="mobileOpen"
        x-transition.opacity.duration.200ms
        class="md:hidden bg-[var(--surface)] border-b border-[var(--pink-border)] px-4 pt-2 pb-5 shadow-lg"
    >
        <nav aria-label="Mobile" class="flex flex-col gap-1 text-sm font-medium">
            <a @click="mobileOpen = false" href="{{ $prefix }}#beranda" class="px-3.5 py-2.5 rounded-xl hover:bg-[var(--surface-subtle)]">{{ __('nav.home') }}</a>
            <a @click="mobileOpen = false" href="{{ $prefix }}#kenali-pcos" class="px-3.5 py-2.5 rounded-xl hover:bg-[var(--surface-subtle)]">{{ __('nav.learn') }}</a>
            <a @click="mobileOpen = false" href="{{ $prefix }}#periksa" class="px-3.5 py-2.5 rounded-xl hover:bg-[var(--surface-subtle)]">{{ __('nav.screen') }}</a>
            <button
                type="button"
                @click="mobileOpen = false; $dispatch('ovara:open-chat')"
                class="text-left px-3.5 py-2.5 rounded-xl hover:bg-[var(--surface-subtle)]"
            >
                {{ __('nav.ask_ai') }}
            </button>
            <a @click="mobileOpen = false" href="{{ $prefix }}#tentang-saya" class="px-3.5 py-2.5 rounded-xl hover:bg-[var(--surface-subtle)]">{{ __('nav.about') }}</a>
            <a @click="mobileOpen = false" href="{{ route('methodology') }}" class="px-3.5 py-2.5 rounded-xl hover:bg-[var(--surface-subtle)] text-[var(--pink-deep)] font-semibold">{{ __('nav.methodology') }}</a>
        </nav>
    </div>
</header>
