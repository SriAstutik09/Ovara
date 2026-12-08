@php
    $schemaAvailable = (bool) ($schema['available'] ?? false);
    $datasetRows = $schema['dataset_rows'] ?? null;
    $modelName = $schema['model_final'] ?? __('home.hero.stat_model_fallback');
    $testMetrics = $schema['metrik_uji_80_20'] ?? [];
    $rocAuc = $testMetrics['ROC-AUC (%)'] ?? null;
    $accuracy = $testMetrics['Akurasi (%)'] ?? null;
    $hotspots = __('home.viewer3d.hotspots');
    $customGlbExists = file_exists(public_path('models3d/ovary.glb'));
    $glbUrl = $customGlbExists ? asset('models3d/ovary.glb') : '';
@endphp

<section id="beranda" class="relative pt-8 pb-14 sm:pt-12 sm:pb-20 lg:pt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            {{-- Left Column: Editorial Headline, PCOS Intro, CTA, and 3 Dynamic Schema Stats --}}
            <div class="lg:col-span-6 space-y-6" data-reveal>
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[var(--pink-soft)]/70 border border-[var(--pink-border)]">
                    <span class="w-2 h-2 rounded-full bg-[var(--pink-deep)]"></span>
                    <span class="font-mono text-xs font-medium tracking-wide text-[var(--pink-deep)]">
                        {{ __('home.hero.eyebrow') }}
                    </span>
                </div>

                <h1 class="font-editorial text-4xl sm:text-5xl xl:text-[3.45rem] font-semibold leading-[1.1] tracking-tight text-[var(--text)]">
                    {{ __('home.hero.title_before') }}
                    <span class="accent-cycle-word">{{ __('home.hero.title_accent') }}</span>
                    {{ __('home.hero.title_after') }}
                </h1>

                <p class="text-base sm:text-lg font-medium text-[var(--text)]/90 leading-relaxed">
                    {{ __('home.hero.subtitle') }}
                </p>

                <p class="text-sm sm:text-base text-[var(--muted)] leading-relaxed">
                    {{ __('home.hero.intro') }}
                </p>

                {{-- CTA Buttons --}}
                <div class="pt-1 flex flex-wrap items-center gap-3.5">
                    <a
                        href="#periksa"
                        class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-full font-semibold text-sm sm:text-base btn-primary-cta"
                    >
                        <span>{{ __('home.hero.cta_primary') }}</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>

                    <a
                        href="{{ route('methodology') }}"
                        class="inline-flex items-center gap-2 px-5 py-3.5 rounded-full font-medium text-sm sm:text-base btn-secondary-siklus"
                    >
                        <span>{{ __('home.hero.cta_secondary') }}</span>
                    </a>
                </div>

                {{-- 3 Dynamic Summary Figures Read Directly from /schema (with rotating orbital ring behind) --}}
                <div class="relative pt-4" aria-label="{{ __('home.hero.stats_aria') }}">
                    <div aria-hidden="true" class="orbit-ring absolute -left-5 -top-1 w-28 h-28 opacity-75"></div>
                    <div aria-hidden="true" class="orbit-ring-solid absolute right-6 -bottom-3 w-24 h-24 opacity-65"></div>

                    <div class="relative grid grid-cols-1 sm:grid-cols-3 gap-3">
                        {{-- Stat 1: Cleaned Dataset Count --}}
                        <div class="p-4 rounded-2xl bg-[var(--surface)]/90 backdrop-blur-xs border border-[var(--pink-border)]">
                            <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--muted)]">
                                {{ __('home.hero.stat_rows_label') }}
                            </p>
                            <p class="mt-1 font-editorial text-2xl font-semibold text-[var(--text)]">
                                @if ($schemaAvailable && $datasetRows)
                                    {{ number_format((int) $datasetRows) }}
                                    <span class="text-xs font-sans font-normal text-[var(--muted)]">{{ __('home.hero.stat_rows_unit') }}</span>
                                @elseif ($schemaAvailable)
                                    {{ count($schema['features'] ?? []) }} <span class="text-xs font-sans font-normal text-[var(--muted)]">var</span>
                                @else
                                    —
                                @endif
                            </p>
                        </div>

                        {{-- Stat 2: Final Model Name --}}
                        <div class="p-4 rounded-2xl bg-[var(--surface)]/90 backdrop-blur-xs border border-[var(--pink-border)]">
                            <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--muted)]">
                                {{ __('home.hero.stat_model_label') }}
                            </p>
                            <p class="mt-1.5 font-semibold text-sm leading-snug text-[var(--pink-deep)]">
                                {{ $schemaAvailable ? $modelName : __('home.hero.stat_offline_note') }}
                            </p>
                        </div>

                        {{-- Stat 3: ROC-AUC / Test Accuracy --}}
                        <div class="p-4 rounded-2xl bg-[var(--surface)]/90 backdrop-blur-xs border border-[var(--pink-border)]">
                            <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--muted)]">
                                {{ __('home.hero.stat_auc_label') }}
                            </p>
                            @if ($schemaAvailable && $rocAuc !== null)
                                <p class="mt-1 font-editorial text-2xl font-semibold text-[var(--text)]">
                                    {{ number_format((float) $rocAuc, 2) }}%
                                </p>
                                @if ($accuracy !== null)
                                    <p class="font-mono text-[11px] text-[var(--muted)]">
                                        {{ __('home.hero.stat_auc_sub', ['acc' => number_format((float) $accuracy, 2)]) }}
                                    </p>
                                @endif
                            @else
                                <p class="mt-1 font-editorial text-2xl font-semibold text-[var(--muted)]">—</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Interactive 360° 3D Ovary Viewer (Digital Pedestal Atmosphere Scoped Strictly Here) --}}
            <div class="lg:col-span-6 relative" data-reveal>
                {{-- Decorative Siklus Orbital Rings Around Viewer --}}
                <div aria-hidden="true" class="orbit-ring hidden sm:block absolute -inset-4 lg:-inset-6"></div>
                <div aria-hidden="true" class="orbit-ring-solid hidden sm:block absolute -inset-2 lg:-inset-3"></div>

                <div
                    x-data="ovaraViewer3d(@js($hotspots))"
                    data-glb-url="{{ $glbUrl }}"
                    class="viewer-pedestal-stage relative z-10 p-4 sm:p-5"
                >
                    {{-- Top Bar: Educational Disclaimer & Camera Controls --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[var(--surface)]/85 border border-[var(--pink-border)] font-mono text-[11px] text-[var(--muted)]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--pink-deep)]"></span>
                            {{ __('home.viewer3d.disclaimer') }}
                        </span>

                        <div class="flex items-center gap-1.5">
                            <button
                                type="button"
                                data-ovary-reset
                                class="px-2.5 py-1 rounded-full text-xs font-medium bg-[var(--surface)]/90 border border-[var(--pink-border)] text-[var(--text)] hover:border-[var(--pink-deep)] transition-colors cursor-pointer"
                            >
                                {{ __('home.viewer3d.reset_btn') }}
                            </button>
                            <button
                                type="button"
                                data-ovary-fullscreen
                                data-enter-label="{{ __('home.viewer3d.fullscreen_btn') }}"
                                data-exit-label="{{ __('home.viewer3d.exit_fullscreen_btn') }}"
                                class="px-2.5 py-1 rounded-full text-xs font-medium bg-[var(--surface)]/90 border border-[var(--pink-border)] text-[var(--text)] hover:border-[var(--pink-deep)] transition-colors cursor-pointer"
                            >
                                <span data-ovary-fullscreen-label>{{ __('home.viewer3d.fullscreen_btn') }}</span>
                            </button>
                        </div>
                    </div>

                    {{-- 3D Canvas Viewport + Projected Hotspots + WebGL Static Fallback --}}
                    <div class="relative w-full h-[320px] sm:h-[380px] lg:h-[400px] rounded-2xl overflow-hidden">
                        <div data-ovary-canvas-wrap class="w-full h-full"></div>

                        {{-- Projected 3D Hotspot Pins --}}
                        <div data-ovary-hotspots class="absolute inset-0 pointer-events-none">
                            @foreach ($hotspots as $idx => $spot)
                                <button
                                    type="button"
                                    data-hotspot-id="{{ $spot['id'] }}"
                                    @click="selectHotspot('{{ $spot['id'] }}')"
                                    :aria-label="'{{ e($spot['label']) }}'"
                                    class="absolute top-0 left-0 w-7 h-7 rounded-full flex items-center justify-center font-mono text-xs font-semibold bg-[var(--surface)]/95 text-[var(--pink-deep)] border-2 border-[var(--pink-deep)] shadow-md hover:scale-110 transition-transform cursor-pointer"
                                    style="opacity: 0"
                                >
                                    {{ $idx + 1 }}
                                </button>
                            @endforeach
                        </div>

                        {{-- Active Hotspot Floating Note --}}
                        <div
                            x-cloak
                            x-show="activeHotspot"
                            x-transition.opacity.duration.200ms
                            class="absolute left-3 right-3 bottom-3 sm:right-auto sm:max-w-xs p-3 rounded-xl bg-[var(--surface)]/95 backdrop-blur-md border border-[var(--pink-border)] shadow-md"
                        >
                            <div class="flex items-start justify-between gap-2">
                                <p class="font-semibold text-xs text-[var(--pink-deep)]" x-text="activeHotspot?.label"></p>
                                <button
                                    type="button"
                                    @click="activeHotspot = null"
                                    class="text-[var(--muted)] hover:text-[var(--text)] text-xs leading-none px-1 cursor-pointer"
                                    aria-label="Close"
                                >
                                    ✕
                                </button>
                            </div>
                            <p class="mt-1 text-xs text-[var(--muted)] leading-relaxed" x-text="activeHotspot?.detail"></p>
                        </div>

                        {{-- Static SVG Illustration Fallback if WebGL Unavailable --}}
                        <div data-ovary-fallback class="hidden absolute inset-0 flex flex-col items-center justify-center p-6 text-center bg-[var(--surface-subtle)]">
                            <svg class="w-60 h-40 text-[var(--pink-deep)]" viewBox="0 0 260 170" role="img" aria-label="{{ __('home.viewer3d.fallback_alt') }}">
                                {{-- Fallopian tubes --}}
                                <path d="M98 52 C 62 42, 34 52, 36 86" fill="none" stroke="currentColor" stroke-width="7" stroke-linecap="round"/>
                                <path d="M162 52 C 198 42, 226 52, 224 86" fill="none" stroke="currentColor" stroke-width="7" stroke-linecap="round"/>
                                {{-- Uterus & vaginal canal --}}
                                <path d="M95 48 C 112 28, 148 28, 165 48 L 146 105 L 144 148 L 116 148 L 114 105 Z" fill="var(--pink-soft)" stroke="currentColor" stroke-width="2.2"/>
                                <path d="M106 54 L 154 54 L 134 102 L 126 102 Z" fill="currentColor" opacity="0.32"/>
                                {{-- Left normal smooth ovary --}}
                                <ellipse cx="56" cy="88" rx="19" ry="14" fill="#F6D2D8" stroke="currentColor" stroke-width="1.8"/>
                                {{-- Right enlarged PCOS ovary with raised follicles --}}
                                <ellipse cx="204" cy="88" rx="23" ry="18" fill="var(--pink-soft)" stroke="currentColor" stroke-width="1.8"/>
                                <circle cx="194" cy="81" r="4" fill="#FFF4EA" stroke="currentColor" stroke-width="1.2"/>
                                <circle cx="206" cy="78" r="4.5" fill="#FFF4EA" stroke="currentColor" stroke-width="1.2"/>
                                <circle cx="216" cy="85" r="4" fill="#FFF4EA" stroke="currentColor" stroke-width="1.2"/>
                                <circle cx="196" cy="94" r="4.2" fill="#FFF4EA" stroke="currentColor" stroke-width="1.2"/>
                                <circle cx="210" cy="96" r="4.5" fill="#FFF4EA" stroke="currentColor" stroke-width="1.2"/>
                            </svg>
                            <p class="mt-2 text-xs text-[var(--muted)]">{{ __('home.viewer3d.fallback_note') }}</p>
                        </div>
                    </div>

                    <p class="mt-2 text-center font-mono text-[11px] text-[var(--muted)]">
                        {{ __('home.viewer3d.hint_drag') }}
                    </p>

                    {{-- Pedestal Placard Below 3D Specimen --}}
                    <div class="mt-3 p-3.5 sm:p-4 rounded-2xl bg-[var(--surface)]/92 border border-[var(--pink-border)]">
                        <p class="font-mono text-[10px] uppercase tracking-widest text-[var(--pink-deep)]">
                            {{ __('home.viewer3d.placard_kicker') }}
                        </p>
                        <h2 class="mt-0.5 font-editorial text-base sm:text-lg font-semibold text-[var(--text)]">
                            {{ __('home.viewer3d.placard_title') }}
                        </h2>
                        <p class="mt-1 text-xs sm:text-sm text-[var(--muted)] leading-relaxed">
                            {{ __('home.viewer3d.placard_caption') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
