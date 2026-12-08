@php
    $symptoms = __('home.learn.symptoms');
    $actions = __('home.learn.actions');
    $pillars = __('home.learn.rotterdam.pillars');
@endphp

<section id="kenali-pcos" aria-labelledby="learn-heading" class="relative py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        {{-- Section Intro --}}
        <div class="max-w-3xl space-y-4" data-reveal>
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[var(--pink-soft)]/70 border border-[var(--pink-border)] font-mono text-xs text-[var(--pink-deep)]">
                {{ __('home.learn.eyebrow') }}
            </span>
            <h2 id="learn-heading" class="font-editorial text-3xl sm:text-4xl lg:text-[2.65rem] font-semibold leading-tight text-[var(--text)]">
                {{ __('home.learn.title') }}
            </h2>
            <p class="text-base sm:text-lg text-[var(--muted)] leading-relaxed">
                {{ __('home.learn.lead') }}
            </p>
        </div>

        {{-- Part A: 7 Signs & Symptoms Cards ("Siklus" Follicle Cards) --}}
        <div class="space-y-6" data-reveal>
            <div>
                <h3 class="font-editorial text-2xl font-semibold text-[var(--text)]">
                    {{ __('home.learn.symptoms_title') }}
                </h3>
                <p class="mt-1 text-sm text-[var(--muted)]">
                    {{ __('home.learn.symptoms_subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @foreach ($symptoms as $item)
                    <article class="card-siklus p-6 flex flex-col justify-between relative overflow-hidden">
                        <div aria-hidden="true" class="absolute -right-5 -top-5 w-20 h-20 rounded-full border border-dashed border-[var(--pink-border)]"></div>
                        <div>
                            <div class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[var(--pink-soft)] text-[var(--pink-deep)] font-mono text-xs font-semibold">
                                {{ $item['code'] }}
                            </div>
                            <h4 class="mt-4 font-editorial text-lg font-semibold text-[var(--text)] leading-snug">
                                {{ $item['title'] }}
                            </h4>
                            <p class="mt-2 text-sm text-[var(--muted)] leading-relaxed">
                                {{ $item['desc'] }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        {{-- Part B: Rotterdam Clinical Criteria Highlight --}}
        <div class="relative rounded-[2rem] p-6 sm:p-9 lg:p-10 bg-[var(--surface-subtle)] border border-[var(--pink-border)] overflow-hidden" data-reveal>
            <div aria-hidden="true" class="orbit-ring absolute -right-12 -bottom-12 w-56 h-56 opacity-60"></div>

            <div class="relative z-10 space-y-6">
                <div class="max-w-3xl space-y-2.5">
                    <span class="inline-block px-3 py-1 rounded-full bg-[var(--surface)] border border-[var(--pink-border)] font-mono text-xs font-medium text-[var(--pink-deep)]">
                        {{ __('home.learn.rotterdam.badge') }}
                    </span>
                    <h3 class="font-editorial text-2xl sm:text-3xl font-semibold text-[var(--text)]">
                        {{ __('home.learn.rotterdam.title') }}
                    </h3>
                    <p class="text-sm sm:text-base text-[var(--muted)] leading-relaxed">
                        {{ __('home.learn.rotterdam.intro') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach ($pillars as $pillar)
                        <div class="p-5 rounded-2xl bg-[var(--surface)] border border-[var(--pink-border)]">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-[var(--pink-deep)] text-white font-editorial text-sm font-semibold">
                                {{ $pillar['num'] }}
                            </span>
                            <h4 class="mt-3 font-semibold text-base text-[var(--text)]">
                                {{ $pillar['title'] }}
                            </h4>
                            <p class="mt-1.5 text-sm text-[var(--muted)] leading-relaxed">
                                {{ $pillar['desc'] }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <p class="text-xs sm:text-sm font-medium text-[var(--pink-deep)] flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[var(--red)] shrink-0"></span>
                    <span>{{ __('home.learn.rotterdam.note') }}</span>
                </p>
            </div>
        </div>

        {{-- Part C: 8 Supportive Steps Cards --}}
        <div class="space-y-6" data-reveal>
            <div>
                <h3 class="font-editorial text-2xl font-semibold text-[var(--text)]">
                    {{ __('home.learn.actions_title') }}
                </h3>
                <p class="mt-1 text-sm text-[var(--muted)]">
                    {{ __('home.learn.actions_subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($actions as $idx => $action)
                    <article class="card-siklus p-5 space-y-2.5">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-[var(--pink-deep)]"></span>
                            <span class="font-mono text-xs text-[var(--muted)]">0{{ $idx + 1 }}</span>
                        </div>
                        <h4 class="font-semibold text-base text-[var(--text)] leading-snug">
                            {{ $action['title'] }}
                        </h4>
                        <p class="text-sm text-[var(--muted)] leading-relaxed">
                            {{ $action['desc'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
