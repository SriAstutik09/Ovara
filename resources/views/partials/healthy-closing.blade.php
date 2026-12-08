@php
    $pillars = __('home.closing.pillars');
@endphp

<section aria-labelledby="closing-heading" class="relative py-16 sm:py-22">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" data-reveal>
        <div class="relative rounded-[2.25rem] p-8 sm:p-12 lg:p-14 bg-[var(--surface)] border border-[var(--pink-border)] shadow-[var(--shadow-siklus)] overflow-hidden">
            {{-- Subtle Orbital Watermark --}}
            <div aria-hidden="true" class="orbit-ring absolute -top-20 -right-16 w-72 h-72 opacity-50"></div>
            <div aria-hidden="true" class="orbit-ring-solid absolute -bottom-24 -left-16 w-64 h-64 opacity-45"></div>

            <div class="relative z-10 space-y-8">
                <span id="closing-heading" class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[var(--pink-soft)]/80 font-mono text-xs font-medium text-[var(--pink-deep)]">
                    {{ __('home.closing.eyebrow') }}
                </span>

                <blockquote class="font-editorial text-2xl sm:text-3xl lg:text-[2.1rem] leading-[1.35] text-[var(--text)]">
                    {{ __('home.closing.quote') }}
                </blockquote>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 pt-2">
                    @foreach ($pillars as $pillar)
                        <div class="p-5 rounded-2xl bg-[var(--surface-subtle)]/80 border border-[var(--pink-border)]">
                            <h3 class="font-editorial text-lg font-semibold text-[var(--pink-deep)]">
                                {{ $pillar['title'] }}
                            </h3>
                            <p class="mt-1.5 text-sm text-[var(--muted)] leading-relaxed">
                                {{ $pillar['text'] }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="pt-4 border-t border-[var(--pink-border)]">
                    <p class="text-sm sm:text-base font-medium text-[var(--text)] leading-relaxed">
                        {{ __('home.closing.encouragement') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
