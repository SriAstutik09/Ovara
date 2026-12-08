<section id="tentang-saya" aria-labelledby="about-heading" class="relative py-14 sm:py-20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" data-reveal>
        <div class="card-siklus p-6 sm:p-10 lg:p-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-10 items-center">
                {{-- Portrait Column --}}
                <div class="md:col-span-4 flex justify-center">
                    <div class="relative w-48 sm:w-56 aspect-[4/5] rounded-[1.75rem] overflow-hidden border-2 border-[var(--pink-border)] shadow-md">
                        <img
                            src="{{ asset('images/sri.jpg') }}"
                            alt="{{ __('about.photo_alt') }}"
                            loading="lazy"
                            width="360"
                            height="440"
                            class="w-full h-full object-cover"
                        >
                    </div>
                </div>

                {{-- Profile Copy Column --}}
                <div class="md:col-span-8 space-y-4">
                    <div class="space-y-1">
                        <span class="font-mono text-xs uppercase tracking-wider text-[var(--pink-deep)]">
                            {{ __('about.eyebrow') }}
                        </span>
                        <h2 id="about-heading" class="font-editorial text-3xl sm:text-4xl font-semibold text-[var(--text)]">
                            {{ __('about.name') }}
                        </h2>
                        <p class="text-sm font-medium text-[var(--pink-deep)]">
                            {{ __('about.role') }} · {{ __('about.institution') }}
                        </p>
                    </div>

                    <p class="text-sm sm:text-base text-[var(--muted)] leading-relaxed">
                        {{ __('about.bio_p1') }}
                    </p>
                    <p class="text-sm sm:text-base text-[var(--muted)] leading-relaxed">
                        {{ __('about.bio_p2', ['brand' => __('brand.name')]) }}
                    </p>

                    <div class="p-3.5 rounded-2xl bg-[var(--surface-subtle)] border border-[var(--pink-border)]">
                        <p class="font-mono text-[11px] uppercase tracking-wider text-[var(--muted)]">
                            {{ __('about.focus_label') }}
                        </p>
                        <p class="mt-0.5 text-sm font-medium text-[var(--text)]">
                            {{ __('about.focus_value') }}
                        </p>
                    </div>

                    {{-- Contact / Social Placeholders ([ISI DI SINI]) --}}
                    <div class="pt-2 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        <div class="p-3 rounded-xl border border-[var(--pink-border)] bg-[var(--surface)]">
                            <span class="block font-mono text-[10px] uppercase text-[var(--muted)]">{{ __('about.links.email_label') }}</span>
                            <span class="mt-0.5 block font-medium text-[var(--text)] break-words">{{ __('about.links.email_value') }}</span>
                        </div>
                        <div class="p-3 rounded-xl border border-[var(--pink-border)] bg-[var(--surface)]">
                            <span class="block font-mono text-[10px] uppercase text-[var(--muted)]">{{ __('about.links.linkedin_label') }}</span>
                            <span class="mt-0.5 block font-medium text-[var(--text)] break-words">{{ __('about.links.linkedin_value') }}</span>
                        </div>
                        <div class="p-3 rounded-xl border border-[var(--pink-border)] bg-[var(--surface)]">
                            <span class="block font-mono text-[10px] uppercase text-[var(--muted)]">{{ __('about.links.github_label') }}</span>
                            <span class="mt-0.5 block font-medium text-[var(--text)] break-words">{{ __('about.links.github_value') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
