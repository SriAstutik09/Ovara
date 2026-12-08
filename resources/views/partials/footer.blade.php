<footer class="relative mt-16 border-t border-[var(--pink-border)] bg-[var(--surface)]/90 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
            {{-- Brand & Short Medical Disclaimer --}}
            <div class="md:col-span-7 space-y-3">
                <div class="inline-flex items-center gap-2.5">
                    <span class="w-3 h-3 rounded-full bg-[var(--pink-deep)]"></span>
                    <span class="font-editorial text-xl font-semibold text-[var(--text)]">
                        {{ __('brand.name') }}
                    </span>
                </div>
                <p class="text-sm text-[var(--muted)] max-w-xl leading-relaxed">
                    {{ __('messages.disclaimer_short') }}
                </p>
                <p class="text-xs font-mono text-[var(--muted)]/90">
                    {{ __('messages.footer_privacy_note') }}
                </p>
            </div>

            {{-- Links & Back to Top --}}
            <div class="md:col-span-5 flex flex-col sm:flex-row md:justify-end gap-4 sm:items-center">
                <a
                    href="{{ route('methodology') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium btn-secondary-siklus"
                >
                    <span>{{ __('nav.methodology') }}</span>
                </a>
                <a
                    href="{{ asset('downloads/Prediksi_PCOS_Final.ipynb') }}"
                    download="Prediksi_PCOS_Final.ipynb"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium btn-secondary-siklus"
                >
                    <svg class="w-4 h-4 text-[var(--pink-deep)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0l-4-4m4 4l4-4M4 19h16"/>
                    </svg>
                    <span>{{ __('nav.download_notebook') }}</span>
                </a>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-[var(--pink-border)] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[var(--muted)]">
            <p>{{ __('messages.footer_rights', ['year' => now()->year]) }}</p>
            <a href="#beranda" class="inline-flex items-center gap-1.5 font-medium text-[var(--pink-deep)] hover:underline">
                <span>{{ __('nav.back_to_top') }}</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
                </svg>
            </a>
        </div>
    </div>
</footer>
