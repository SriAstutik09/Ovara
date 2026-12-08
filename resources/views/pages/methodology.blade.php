@extends('layouts.app')

@section('title', __('methodology.meta_title', ['name' => __('brand.name')]))

@php
    $schemaAvailable = (bool) ($schema['available'] ?? false);
    $features = $schema['features'] ?? [];
    $mapping = $schema['mapping'] ?? [];
    $testMetrics = $schema['metrik_uji_80_20'] ?? [];
    $cvMetrics = $schema['metrik_cv'] ?? [];
    $zona = $schema['zona_risiko'] ?? [];
    $libs = $schema['versi_library'] ?? [];
    $stages = __('methodology.stages');
    $algorithms = __('methodology.algorithms');
    $limitations = __('methodology.limitations');
    $privacyPoints = __('methodology.privacy_points');
    $metricLabels = __('methodology.metric_labels');
@endphp

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-16">
        {{-- Top Breadcrumb & Hero --}}
        <section class="space-y-6" data-reveal>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-[var(--pink-deep)] hover:underline">
                <span>← {{ __('methodology.back_home') }}</span>
            </a>

            <div class="space-y-4 max-w-3xl">
                <span class="inline-block px-3.5 py-1 rounded-full bg-[var(--pink-soft)]/75 border border-[var(--pink-border)] font-mono text-xs text-[var(--pink-deep)]">
                    {{ __('methodology.eyebrow') }}
                </span>
                <h1 class="font-editorial text-3xl sm:text-5xl font-semibold leading-tight text-[var(--text)]">
                    {{ __('methodology.title', ['name' => __('brand.name')]) }}
                </h1>
                <p class="text-base sm:text-lg text-[var(--muted)] leading-relaxed">
                    {{ __('methodology.lead') }}
                </p>
            </div>

            {{-- Download Notebook CTA Card --}}
            <div class="p-6 rounded-3xl bg-[var(--surface-subtle)] border border-[var(--pink-border)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <p class="text-sm text-[var(--muted)] max-w-xl">
                    {{ __('methodology.download_sub') }}
                </p>
                <a
                    href="{{ asset('downloads/Prediksi_PCOS_Final.ipynb') }}"
                    download="Prediksi_PCOS_Final.ipynb"
                    class="inline-flex items-center justify-center gap-2.5 px-6 py-3 rounded-full text-sm font-semibold btn-primary-cta shrink-0"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0l-4-4m4 4l4-4M4 19h16"/>
                    </svg>
                    <span>{{ __('methodology.download_cta') }}</span>
                </a>
            </div>
        </section>

        @include('partials.orbit-divider')

        {{-- 6-Stage Research Flow --}}
        <section class="space-y-6" data-reveal>
            <div>
                <h2 class="font-editorial text-2xl sm:text-3xl font-semibold text-[var(--text)]">
                    {{ __('methodology.pipeline_title') }}
                </h2>
                <p class="mt-1 text-sm text-[var(--muted)]">
                    {{ __('methodology.pipeline_subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($stages as $stage)
                    <article class="card-siklus p-6 space-y-3">
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[var(--pink-soft)] text-[var(--pink-deep)] font-mono text-xs font-semibold">
                            {{ $stage['step'] }}
                        </span>
                        <h3 class="font-editorial text-lg font-semibold text-[var(--text)]">
                            {{ $stage['title'] }}
                        </h3>
                        <p class="text-sm text-[var(--muted)] leading-relaxed">
                            {{ $stage['desc'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Live Schema Metrics Section --}}
        <section class="space-y-6" data-reveal>
            <div>
                <h2 class="font-editorial text-2xl sm:text-3xl font-semibold text-[var(--text)]">
                    {{ __('methodology.metrics_title') }}
                </h2>
                <p class="mt-1 text-sm text-[var(--muted)]">
                    {{ __('methodology.metrics_subtitle') }}
                </p>
            </div>

            @if (! $schemaAvailable)
                <div class="card-siklus p-6 text-sm text-[var(--muted)]">
                    {{ __('methodology.metrics_unavailable') }}
                </div>
            @else
                {{-- Model Identity & Calibrated Thresholds --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="card-siklus p-5">
                        <p class="font-mono text-[11px] uppercase text-[var(--muted)]">{{ __('methodology.model_card.model_name') }}</p>
                        <p class="mt-1.5 font-editorial text-lg font-semibold text-[var(--pink-deep)]">{{ $schema['model_final'] ?? '—' }}</p>
                    </div>
                    <div class="card-siklus p-5">
                        <p class="font-mono text-[11px] uppercase text-[var(--muted)]">{{ __('methodology.model_card.feature_set') }}</p>
                        <p class="mt-1.5 font-mono text-base font-semibold text-[var(--text)]">{{ $schema['set_fitur'] ?? '—' }}</p>
                    </div>
                    <div class="card-siklus p-5">
                        <p class="font-mono text-[11px] uppercase text-[var(--muted)]">{{ __('methodology.model_card.dataset_size') }}</p>
                        <p class="mt-1.5 font-editorial text-xl font-semibold text-[var(--text)]">
                            {{ $schema['dataset_rows'] ? number_format((int) $schema['dataset_rows']) : '—' }}
                            <span class="text-xs font-sans font-normal text-[var(--muted)]">{{ __('methodology.model_card.dataset_unit') }}</span>
                        </p>
                    </div>
                    <div class="card-siklus p-5">
                        <p class="font-mono text-[11px] uppercase text-[var(--muted)]">{{ __('methodology.model_card.thresholds') }}</p>
                        @if (isset($zona['batas_bawah'], $zona['batas_atas']))
                            <div class="mt-1.5 space-y-1 font-mono text-xs">
                                <p class="text-[var(--zone-low)]">{{ __('methodology.model_card.low_zone', ['val' => $zona['batas_bawah']]) }}</p>
                                <p class="text-[var(--zone-uncertain)]">{{ __('methodology.model_card.uncertain_zone', ['low' => $zona['batas_bawah'], 'high' => $zona['batas_atas']]) }}</p>
                                <p class="text-[var(--red)]">{{ __('methodology.model_card.high_zone', ['val' => $zona['batas_atas']]) }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- 80:20 Test Set vs 5x3 Repeated CV Metrics --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="card-siklus p-6 space-y-4">
                        <h3 class="font-editorial text-xl font-semibold text-[var(--text)]">
                            {{ __('methodology.test_metrics_heading') }}
                        </h3>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach ($testMetrics as $k => $val)
                                <div class="p-3.5 rounded-2xl bg-[var(--surface-subtle)] border border-[var(--pink-border)]">
                                    <p class="font-mono text-[11px] text-[var(--muted)]">{{ $metricLabels[$k] ?? $k }}</p>
                                    <p class="mt-1 font-editorial text-2xl font-semibold text-[var(--text)]">
                                        {{ is_numeric($val) ? number_format((float) $val, 2).'%' : $val }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="card-siklus p-6 space-y-4">
                        <h3 class="font-editorial text-xl font-semibold text-[var(--text)]">
                            {{ __('methodology.cv_metrics_heading') }}
                        </h3>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach ($cvMetrics as $k => $val)
                                @continue($k === 'Model')
                                <div class="p-3.5 rounded-2xl bg-[var(--surface-subtle)] border border-[var(--pink-border)]">
                                    <p class="font-mono text-[11px] text-[var(--muted)]">{{ $metricLabels[$k] ?? $k }}</p>
                                    <p class="mt-1 font-editorial text-2xl font-semibold text-[var(--text)]">
                                        @if (is_numeric($val))
                                            {{ $k === 'AUC std' ? '±'.number_format((float) $val, 4) : number_format((float) $val * 100, 2).'%' }}
                                        @else
                                            {{ $val }}
                                        @endif
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Active Model Feature Table (Dynamic from /schema) --}}
                <div class="card-siklus p-6 sm:p-8 space-y-4 overflow-hidden">
                    <div>
                        <h3 class="font-editorial text-2xl font-semibold text-[var(--text)]">
                            {{ __('methodology.features_title', ['count' => count($features)]) }}
                        </h3>
                        <p class="mt-1 text-sm text-[var(--muted)]">
                            {{ __('methodology.features_subtitle') }}
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b border-[var(--pink-border)] font-mono text-xs text-[var(--muted)]">
                                    <th class="py-3 pr-4">{{ __('methodology.feature_col_order') }}</th>
                                    <th class="py-3 px-4">{{ __('methodology.feature_col_code') }}</th>
                                    <th class="py-3 px-4">{{ __('methodology.feature_col_question') }}</th>
                                    <th class="py-3 pl-4">{{ __('methodology.feature_col_type') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[var(--pink-border)]">
                                @foreach ($features as $idx => $feat)
                                    <tr>
                                        <td class="py-3 pr-4 font-mono text-xs text-[var(--pink-deep)]">
                                            {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                        </td>
                                        <td class="py-3 px-4 font-mono text-xs font-semibold text-[var(--text)]">
                                            {{ $feat }}
                                        </td>
                                        <td class="py-3 px-4 text-[var(--text)]">
                                            {{ __("form.fields.{$feat}.question") }}
                                        </td>
                                        <td class="py-3 pl-4 font-mono text-xs text-[var(--muted)]">
                                            @if (isset($mapping[$feat]) && is_array($mapping[$feat]))
                                                {{ implode(' · ', array_keys($mapping[$feat])) }}
                                            @else
                                                {{ __('methodology.feature_type_numeric') }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </section>

        {{-- 7 Benchmarked Algorithms --}}
        <section class="space-y-5" data-reveal>
            <h2 class="font-editorial text-2xl sm:text-3xl font-semibold text-[var(--text)]">
                {{ __('methodology.algorithms_title') }}
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($algorithms as $alg)
                    <div class="p-5 rounded-2xl bg-[var(--surface)] border border-[var(--pink-border)]">
                        <h3 class="font-mono text-sm font-semibold text-[var(--pink-deep)]">{{ $alg['name'] }}</h3>
                        <p class="mt-1.5 text-sm text-[var(--muted)] leading-relaxed">{{ $alg['role'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Study Limitations & Privacy Commitment --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8" data-reveal>
            <div class="lg:col-span-7 card-siklus p-6 sm:p-8 space-y-4">
                <h2 class="font-editorial text-2xl font-semibold text-[var(--text)]">
                    {{ __('methodology.limitations_title') }}
                </h2>
                <div class="space-y-4">
                    @foreach ($limitations as $lim)
                        <div class="p-4 rounded-2xl bg-[var(--surface-subtle)] border border-[var(--pink-border)]">
                            <h3 class="font-semibold text-sm text-[var(--text)]">{{ $lim['title'] }}</h3>
                            <p class="mt-1 text-xs sm:text-sm text-[var(--muted)] leading-relaxed">{{ $lim['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-5 space-y-6">
                <div class="card-siklus p-6 sm:p-8 space-y-4">
                    <h2 class="font-editorial text-2xl font-semibold text-[var(--text)]">
                        {{ __('methodology.privacy_title') }}
                    </h2>
                    <ul class="space-y-3">
                        @foreach ($privacyPoints as $pt)
                            <li class="flex items-start gap-2.5 text-xs sm:text-sm text-[var(--muted)] leading-relaxed">
                                <span class="mt-1.5 w-2 h-2 rounded-full bg-[var(--pink-deep)] shrink-0"></span>
                                <span>{{ $pt }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @if ($schemaAvailable && ! empty($libs))
                    <div class="card-siklus p-6 space-y-3">
                        <h3 class="font-mono text-xs uppercase tracking-wider text-[var(--muted)]">
                            {{ __('methodology.libs_title') }}
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($libs as $pkg => $ver)
                                <span class="px-3 py-1 rounded-full bg-[var(--surface-subtle)] border border-[var(--pink-border)] font-mono text-xs text-[var(--text)]">
                                    {{ $pkg }}=={{ $ver }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
