@php
    $formAvailable = (bool) ($formConfig['available'] ?? false);
    $exceedsLimit = (bool) ($formConfig['exceeds_limit'] ?? false);
    $steps = $formConfig['steps'] ?? [];

    $alpineInit = [
        'steps' => $steps,
        'predictUrl' => route('predict', [], false),
        'csrfToken' => csrf_token(),
        'validation' => __('form.validation'),
        'bmiCategories' => __('form.body.bmi_categories'),
        'bmiWaitingText' => __('form.body.bmi_waiting'),
        'offlineMessage' => __('messages.ml_unavailable'),
        'askAiPrompt' => __('chat.suggestions.3'),
    ];
@endphp

<section id="periksa" aria-labelledby="screen-heading" class="relative py-14 sm:py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        {{-- Section Header --}}
        <div class="text-center max-w-2xl mx-auto space-y-3" data-reveal>
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[var(--pink-soft)]/75 border border-[var(--pink-border)] font-mono text-xs text-[var(--pink-deep)]">
                {{ __('form.eyebrow') }}
            </span>
            <h2 id="screen-heading" class="font-editorial text-3xl sm:text-4xl font-semibold text-[var(--text)]">
                {{ __('form.title') }}
            </h2>
            <p class="text-sm sm:text-base text-[var(--muted)] leading-relaxed">
                {{ __('form.subtitle') }}
            </p>
        </div>

        @if (! $formAvailable)
            {{-- Friendly Offline State if FastAPI Service is Down --}}
            <div class="card-siklus p-8 text-center space-y-3" role="status">
                <div class="w-12 h-12 mx-auto rounded-full bg-[var(--pink-soft)] flex items-center justify-center text-[var(--pink-deep)]">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                    </svg>
                </div>
                <h3 class="font-editorial text-xl font-semibold text-[var(--text)]">{{ __('form.unavailable_title') }}</h3>
                <p class="text-sm text-[var(--muted)] max-w-lg mx-auto">{{ __('form.unavailable_desc') }}</p>
            </div>
        @else
            @if ($exceedsLimit)
                <div class="p-4 rounded-2xl bg-[var(--surface-subtle)] border border-[var(--red)] text-sm text-[var(--text)]" role="alert">
                    {{ __('form.exceeds_limit_warning') }}
                </div>
            @endif

            <div
                x-data="ovaraScreening(@js($alpineInit))"
                @keydown.window="handleKeydown($event)"
                class="space-y-8"
                data-reveal
            >
                {{-- STEPPER CARD (Hidden once result is displayed) --}}
                <div x-show="!result" class="card-siklus p-6 sm:p-9 lg:p-10 relative overflow-hidden">
                    {{-- Top Bar: Group Pill & Step Counter --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-5 border-b border-[var(--pink-border)]">
                        <span
                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[var(--surface-subtle)] border border-[var(--pink-border)] font-mono text-xs font-medium text-[var(--pink-deep)]"
                            x-text="currentStep?.group_label"
                        ></span>

                        <span class="font-mono text-xs text-[var(--muted)]">
                            <span x-text="currentIndex + 1"></span> / <span x-text="totalSteps"></span>
                        </span>
                    </div>

                    {{-- String-of-Pearls Follicle Progress Bar --}}
                    <div
                        class="py-5 flex items-center justify-center gap-1.5 sm:gap-2.5 flex-wrap"
                        role="progressbar"
                        :aria-valuenow="currentIndex + 1"
                        aria-valuemin="1"
                        :aria-valuemax="totalSteps"
                        aria-label="{{ __('form.pearl_progress_aria') }}"
                    >
                        <template x-for="(step, idx) in steps" :key="step.id">
                            <button
                                type="button"
                                @click="jumpToStep(idx)"
                                :aria-label="step.group_label + ' ' + (idx + 1)"
                                :class="{
                                    'is-active': idx === currentIndex,
                                    'is-done': idx !== currentIndex && isStepComplete(idx)
                                }"
                                class="pearl-node cursor-pointer"
                            ></button>
                        </template>
                    </div>

                    {{-- Active Question Step Content --}}
                    <div class="mt-2 min-h-[240px] flex flex-col justify-between">
                        <div class="space-y-2">
                            <h3
                                class="font-editorial text-2xl sm:text-[1.75rem] font-semibold text-[var(--text)] leading-snug"
                                x-text="currentStep?.question"
                            ></h3>
                            <p
                                x-show="currentStep?.help"
                                class="text-sm text-[var(--muted)] leading-relaxed"
                                x-text="currentStep?.help"
                            ></p>
                        </div>

                        {{-- Step Type 1: Body Metrics (Weight kg + Height cm -> Live Auto BMI) --}}
                        <div x-show="currentStep?.type === 'body'" class="mt-6 space-y-5">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="input-weight-kg" class="block text-sm font-semibold text-[var(--text)] mb-1.5">
                                        {{ __('form.body.weight_label') }}
                                    </label>
                                    <div class="relative">
                                        <input
                                            id="input-weight-kg"
                                            type="number"
                                            inputmode="decimal"
                                            min="25"
                                            max="200"
                                            step="0.1"
                                            x-model="weightKg"
                                            @input="stepError = ''"
                                            placeholder="{{ __('form.body.weight_placeholder') }}"
                                            class="w-full px-4 py-3.5 pr-12 rounded-2xl bg-[var(--surface-subtle)] border border-[var(--pink-border)] text-[var(--text)] font-mono text-base focus:border-[var(--pink-deep)] focus:outline-none"
                                        >
                                        <span class="absolute right-4 top-1/2 -translate-y-1/2 font-mono text-xs text-[var(--muted)]">
                                            {{ __('form.body.weight_unit') }}
                                        </span>
                                    </div>
                                </div>

                                <div>
                                    <label for="input-height-cm" class="block text-sm font-semibold text-[var(--text)] mb-1.5">
                                        {{ __('form.body.height_label') }}
                                    </label>
                                    <div class="relative">
                                        <input
                                            id="input-height-cm"
                                            type="number"
                                            inputmode="decimal"
                                            min="120"
                                            max="220"
                                            step="0.5"
                                            x-model="heightCm"
                                            @input="stepError = ''"
                                            placeholder="{{ __('form.body.height_placeholder') }}"
                                            class="w-full px-4 py-3.5 pr-12 rounded-2xl bg-[var(--surface-subtle)] border border-[var(--pink-border)] text-[var(--text)] font-mono text-base focus:border-[var(--pink-deep)] focus:outline-none"
                                        >
                                        <span class="absolute right-4 top-1/2 -translate-y-1/2 font-mono text-xs text-[var(--muted)]">
                                            {{ __('form.body.height_unit') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Live Calculated BMI Display Pill --}}
                            <div class="p-4 rounded-2xl bg-[var(--surface-subtle)] border border-[var(--pink-border)] flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="font-mono text-xs text-[var(--muted)]">{{ __('form.body.bmi_preview_label') }}</p>
                                    <p class="text-xs font-medium text-[var(--pink-deep)] mt-0.5" x-text="bmiCategoryLabel"></p>
                                </div>
                                <div class="font-editorial text-2xl sm:text-3xl font-semibold text-[var(--text)]">
                                    <span x-text="computedBmi !== null ? computedBmi.toFixed(1) : '—'"></span>
                                    <span x-show="computedBmi !== null" class="text-xs font-mono font-normal text-[var(--muted)]">kg/m²</span>
                                </div>
                            </div>
                        </div>

                        {{-- Step Type 2: Categorical Feature Large Choice Buttons --}}
                        <div
                            x-show="currentStep?.type === 'categorical'"
                            class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3.5"
                            :class="(currentStep?.options?.length === 3) ? 'sm:grid-cols-3' : 'sm:grid-cols-2'"
                        >
                            <template x-for="(opt, oIdx) in (currentStep?.options || [])" :key="opt.value">
                                <button
                                    type="button"
                                    @click="chooseOption(currentStep.id, opt.value)"
                                    :aria-pressed="(answers[currentStep?.id] === opt.value).toString()"
                                    :class="answers[currentStep?.id] === opt.value
                                        ? 'bg-[var(--pink-deep)] text-white border-[var(--pink-deep)] shadow-md scale-[1.01]'
                                        : 'bg-[var(--surface-subtle)] text-[var(--text)] border-[var(--pink-border)] hover:border-[var(--pink-deep)]'"
                                    class="group text-left p-4 sm:p-5 rounded-2xl border-2 transition-all duration-200 cursor-pointer flex flex-col justify-between gap-2"
                                >
                                    <div class="flex items-center justify-between gap-2 w-full">
                                        <span class="font-semibold text-base sm:text-lg" x-text="opt.label"></span>
                                        <span
                                            :class="answers[currentStep?.id] === opt.value ? 'bg-white/20 text-white' : 'bg-[var(--surface)] text-[var(--muted)]'"
                                            class="w-6 h-6 rounded-full inline-flex items-center justify-center font-mono text-xs"
                                            x-text="oIdx + 1"
                                        ></span>
                                    </div>
                                    <p
                                        x-show="opt.hint"
                                        :class="answers[currentStep?.id] === opt.value ? 'text-white/90' : 'text-[var(--muted)]'"
                                        class="text-xs leading-relaxed"
                                        x-text="opt.hint"
                                    ></p>
                                </button>
                            </template>
                        </div>

                        {{-- Inline Validation / Server Error Feedback --}}
                        <div aria-live="polite" class="mt-4 min-h-[1.5rem]">
                            <p x-cloak x-show="stepError" class="text-sm font-medium text-[var(--red)] flex items-center gap-1.5">
                                <span aria-hidden="true">●</span>
                                <span x-text="stepError"></span>
                            </p>
                            <p x-cloak x-show="serverError" class="text-sm font-medium text-[var(--red)] flex items-center gap-1.5">
                                <span aria-hidden="true">●</span>
                                <span x-text="serverError"></span>
                            </p>
                        </div>

                        {{-- Stepper Navigation Footer --}}
                        <div class="mt-6 pt-5 border-t border-[var(--pink-border)] flex flex-wrap items-center justify-between gap-3">
                            <button
                                type="button"
                                @click="prevStep()"
                                :disabled="currentIndex === 0 || submitting"
                                :class="currentIndex === 0 ? 'opacity-40 cursor-not-allowed' : 'btn-secondary-siklus cursor-pointer'"
                                class="px-5 py-2.5 rounded-full text-sm font-medium border border-[var(--pink-border)]"
                            >
                                ← {{ __('form.btn_prev') }}
                            </button>

                            <p class="hidden sm:block font-mono text-[11px] text-[var(--muted)]">
                                {{ __('form.keyboard_hint') }}
                            </p>

                            <template x-if="currentIndex < totalSteps - 1">
                                <button
                                    type="button"
                                    @click="nextStep()"
                                    class="px-6 py-2.5 rounded-full text-sm font-semibold bg-[var(--pink-deep)] text-white hover:opacity-95 transition-opacity cursor-pointer"
                                >
                                    {{ __('form.btn_next') }} →
                                </button>
                            </template>

                            <template x-if="currentIndex === totalSteps - 1">
                                <button
                                    type="button"
                                    @click="submitForm()"
                                    :disabled="submitting"
                                    class="px-6 py-3 rounded-full text-sm font-semibold btn-primary-cta cursor-pointer disabled:opacity-60"
                                >
                                    <span x-show="!submitting">{{ __('form.btn_submit') }}</span>
                                    <span x-cloak x-show="submitting">{{ __('form.btn_submitting') }}</span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- PREDICTION RESULT CARD (Single Probability + Single Zone + Circular Follicle Gauge) --}}
                <div
                    x-cloak
                    x-show="result"
                    x-transition.opacity.duration.350ms
                    id="hasil-skrining"
                    aria-live="polite"
                    class="card-siklus p-6 sm:p-10 lg:p-12 space-y-8"
                >
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                        {{-- Circular Cycle / Follicle Probability Ring --}}
                        <div class="md:col-span-5 flex flex-col items-center text-center">
                            <div class="relative w-52 h-52 flex items-center justify-center">
                                <svg class="w-full h-full -rotate-90" viewBox="0 0 180 180" aria-hidden="true">
                                    {{-- Outer decorative pearl nodes --}}
                                    @for ($p = 0; $p < 12; $p++)
                                        @php
                                            $ang = deg2rad($p * 30);
                                            $px = 90 + round(82 * cos($ang), 2);
                                            $py = 90 + round(82 * sin($ang), 2);
                                        @endphp
                                        <circle cx="{{ $px }}" cy="{{ $py }}" r="2.6" fill="var(--pink-soft)"/>
                                    @endfor

                                    {{-- Track circle --}}
                                    <circle
                                        cx="90"
                                        cy="90"
                                        r="66"
                                        fill="none"
                                        stroke="var(--pink-soft)"
                                        stroke-width="10"
                                    />

                                    {{-- Progress arc (circumference = 2 * pi * 66 ≈ 414.69) --}}
                                    <circle
                                        cx="90"
                                        cy="90"
                                        r="66"
                                        fill="none"
                                        :stroke="result?.zone === 'high' ? 'var(--red)' : (result?.zone === 'uncertain' ? 'var(--zone-uncertain)' : 'var(--zone-low)')"
                                        stroke-width="10"
                                        stroke-linecap="round"
                                        stroke-dasharray="414.69"
                                        :stroke-dashoffset="(414.69 * (1 - (result?.probability || 0))).toFixed(2)"
                                        class="transition-all duration-700 ease-out"
                                    />
                                </svg>

                                <div class="absolute inset-0 flex flex-col items-center justify-center px-4">
                                    <span class="font-mono text-[10px] uppercase tracking-wider text-[var(--muted)]">
                                        {{ __('result.probability_label') }}
                                    </span>
                                    <span class="font-editorial text-4xl font-semibold text-[var(--text)] mt-0.5">
                                        <span x-text="result ? result.percentage.toFixed(1) + '%' : ''"></span>
                                    </span>
                                    <span
                                        :class="{
                                            'bg-[var(--zone-low-bg)] text-[var(--zone-low)]': result?.zone === 'low',
                                            'bg-[var(--zone-uncertain-bg)] text-[var(--zone-uncertain)]': result?.zone === 'uncertain',
                                            'bg-[var(--pink-soft)] text-[var(--red)]': result?.zone === 'high'
                                        }"
                                        class="mt-2 px-3 py-0.5 rounded-full font-mono text-[11px] font-semibold"
                                        x-text="result?.zone_badge"
                                    ></span>
                                </div>
                            </div>

                            <p class="mt-2 font-mono text-[11px] text-[var(--muted)]">
                                {{ __('result.privacy_badge') }}
                            </p>
                        </div>

                        {{-- Empathetic Zone Explanation & Recommended Steps --}}
                        <div class="md:col-span-7 space-y-4">
                            <span class="font-mono text-xs uppercase tracking-wider text-[var(--pink-deep)]">
                                {{ __('result.eyebrow') }}
                            </span>
                            <h3 class="font-editorial text-2xl sm:text-3xl font-semibold text-[var(--text)]" x-text="result?.zone_title"></h3>
                            <p class="text-sm sm:text-base text-[var(--muted)] leading-relaxed" x-text="result?.zone_summary"></p>

                            <ul class="space-y-2.5 pt-1">
                                <template x-for="(tip, tIdx) in (result?.zone_steps || [])" :key="tIdx">
                                    <li class="flex items-start gap-2.5 text-sm text-[var(--text)]">
                                        <span class="mt-1.5 w-2 h-2 rounded-full bg-[var(--pink-deep)] shrink-0"></span>
                                        <span x-text="tip"></span>
                                    </li>
                                </template>
                            </ul>

                            {{-- Action Buttons: Ask AI about this result + Retake --}}
                            <div class="pt-3 flex flex-wrap items-center gap-3">
                                <button
                                    type="button"
                                    @click="askAiAboutResult()"
                                    class="inline-flex items-center gap-2 px-5 py-3 rounded-full text-sm font-semibold bg-[var(--pink-deep)] text-white hover:opacity-95 transition-opacity cursor-pointer"
                                >
                                    <span>{{ __('result.ask_ai_cta') }}</span>
                                </button>

                                <button
                                    type="button"
                                    @click="resetScreening()"
                                    class="px-5 py-3 rounded-full text-sm font-medium btn-secondary-siklus cursor-pointer"
                                >
                                    {{ __('result.retake_cta') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Mandatory Medical Disclaimer Banner --}}
                    <div class="p-4 sm:p-5 rounded-2xl bg-[var(--surface-subtle)] border border-[var(--pink-border)]">
                        <p class="font-semibold text-xs uppercase tracking-wider text-[var(--pink-deep)]">
                            {{ __('result.disclaimer_title') }}
                        </p>
                        <p class="mt-1 text-xs sm:text-sm text-[var(--muted)] leading-relaxed" x-text="result?.disclaimer || '{{ __('result.disclaimer') }}'"></p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
