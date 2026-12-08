<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class MlService
{
    private const FORBIDDEN_LAB_FEATURES = [
        'LH_hormone',
        'FSH_hormone',
        'TSH_hormone',
        'Prolactin_hormone',
        'Hemoglobin_level',
        'Diabetes_measurment',
        'Cyst_ovary',
        'Hormonal_imbalance',
        'Family_background',
    ];

    private const GROUP_ASSIGNMENTS = [
        'body' => [
            'BMI',
            'Weight_kg',
            'Height_m',
            // TODO: Cek definisi rentang usia angka untuk Youth / Young adult / Adult di halaman dataset Kaggle (mdabdulkaium/pcos-dataset) sebelum menampilkan rentang usia angka.
            'Diagnosis_age',
        ],
        'cycle' => [
            'Period_type',
            'Ex_pain_abdominal',
            'Mood_swing_period',
        ],
        'physical' => [
            'Gain_weight',
            'Overweight',
            'Excess_facial_hair',
            'Excess_body_hair',
            'Dark_area',
            'Pimple_face',
            'Hormonal_acne_face',
            'Losing_hair',
            'Blood_pressure',
        ],
        'lifestyle' => [
            'Fast_food',
            'Slow_activity',
            'Insomnia',
            'Mental_stress',
            'Depress',
            'Mood_swing_normal',
            'Craving_PT',
        ],
    ];

    private string $baseUrl;

    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = (string) config('services.ml.url', 'http://127.0.0.1:8001');
        $this->timeout = (int) config('services.ml.timeout', 10);
    }

    public function getSchema(bool $fresh = false): array
    {
        $cacheKey = 'ovara.ml_schema.v1';

        if ($fresh) {
            Cache::forget($cacheKey);
        }

        $cached = Cache::get($cacheKey);
        if (is_array($cached) && ($cached['available'] ?? false) === true) {
            return $cached;
        }

        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->get("{$this->baseUrl}/schema");

            if ($response->successful()) {
                $data = $response->json();
                if (is_array($data) && isset($data['features']) && is_array($data['features'])) {
                    $data['available'] = true;
                    Cache::put($cacheKey, $data, now()->addSeconds(30));

                    return $data;
                }
            }
        } catch (Throwable) {
            // Jangan bocorkan stack trace ke pengguna; kembalikan status tidak tersedia yang ramah.
        }

        return [
            'available' => false,
            'model_final' => null,
            'set_fitur' => null,
            'feature_count' => 0,
            'dataset_rows' => null,
            'features' => [],
            'mapping' => [],
            'input_numerik' => [],
            'bmi_dihitung_dari' => ['Weight_kg', 'Height_m'],
            'zona_risiko' => [],
            'metrik_uji_80_20' => [],
            'metrik_cv' => [],
            'versi_library' => [],
            'peringatan' => __('messages.disclaimer_short'),
        ];
    }

    /**
     * Build dynamic, grouped stepper form definitions strictly from `/schema` features.
     */
    public function buildFormConfig(array $schema): array
    {
        if (! ($schema['available'] ?? false)) {
            return [
                'available' => false,
                'exceeds_limit' => false,
                'steps' => [],
                'groups' => [],
            ];
        }

        $rawFeatures = array_values(array_filter(
            $schema['features'] ?? [],
            fn ($f) => is_string($f) && ! in_array($f, self::FORBIDDEN_LAB_FEATURES, true)
        ));

        $mapping = is_array($schema['mapping'] ?? null) ? $schema['mapping'] : [];
        $featureSet = array_flip($rawFeatures);

        $needsBodyStep = isset($featureSet['BMI'])
            || isset($featureSet['Weight_kg'])
            || isset($featureSet['Height_m']);

        $orderedItems = [];
        $handled = [];

        foreach (self::GROUP_ASSIGNMENTS as $groupKey => $groupFeatures) {
            if ($groupKey === 'body' && $needsBodyStep && ! isset($handled['__body__'])) {
                $orderedItems[] = [
                    'type' => 'body',
                    'key' => 'body_metrics',
                    'group' => 'body',
                ];
                $handled['__body__'] = true;
                $handled['BMI'] = true;
                $handled['Weight_kg'] = true;
                $handled['Height_m'] = true;
            }

            foreach ($groupFeatures as $feat) {
                if (isset($featureSet[$feat]) && ! isset($handled[$feat])) {
                    $orderedItems[] = [
                        'type' => isset($mapping[$feat]) ? 'categorical' : 'numeric',
                        'key' => $feat,
                        'group' => $groupKey,
                    ];
                    $handled[$feat] = true;
                }
            }
        }

        // Fallback untuk fitur baru di metadata_pcos.json yang belum terdaftar di pengelompokan
        foreach ($rawFeatures as $feat) {
            if (! isset($handled[$feat])) {
                $orderedItems[] = [
                    'type' => isset($mapping[$feat]) ? 'categorical' : 'numeric',
                    'key' => $feat,
                    'group' => 'physical',
                ];
                $handled[$feat] = true;
            }
        }

        $steps = [];
        foreach ($orderedItems as $index => $item) {
            $groupKey = $item['group'];
            $groupLabel = __("form.groups.{$groupKey}");

            if ($item['type'] === 'body') {
                $steps[] = [
                    'index' => $index + 1,
                    'id' => 'body_metrics',
                    'type' => 'body',
                    'group' => $groupKey,
                    'group_label' => $groupLabel,
                    'question' => __('form.fields.BMI.question'),
                    'help' => __('form.fields.BMI.help'),
                    'computes_bmi' => isset($featureSet['BMI']),
                    'weight_label' => __('form.body.weight_label'),
                    'weight_placeholder' => __('form.body.weight_placeholder'),
                    'height_label' => __('form.body.height_label'),
                    'height_placeholder' => __('form.body.height_placeholder'),
                    'bmi_preview_label' => __('form.body.bmi_preview_label'),
                ];

                continue;
            }

            $feat = $item['key'];
            $questionKey = "form.fields.{$feat}.question";
            $helpKey = "form.fields.{$feat}.help";

            $question = __($questionKey);
            if ($question === $questionKey) {
                $question = Str::headline(str_replace('_', ' ', $feat)).'?';
            }

            $help = __($helpKey);
            if ($help === $helpKey) {
                $help = '';
            }

            $options = [];
            if ($item['type'] === 'categorical' && isset($mapping[$feat]) && is_array($mapping[$feat])) {
                // Urutkan tampilan opsi agar nyaman dibaca sambil mempertahankan nilai asli mapping
                foreach ($mapping[$feat] as $rawValue => $encodedInt) {
                    $optKey = "form.options.{$feat}.{$rawValue}";
                    $label = __($optKey);
                    if ($label === $optKey) {
                        $commonKey = "form.common_options.{$rawValue}";
                        $commonLabel = __($commonKey);
                        $label = $commonLabel !== $commonKey ? $commonLabel : (string) $rawValue;
                    }

                    $descKey = "form.option_hints.{$feat}.{$rawValue}";
                    $desc = __($descKey);

                    $options[] = [
                        'value' => (string) $rawValue,
                        'label' => $label,
                        'hint' => $desc !== $descKey ? $desc : null,
                        'order' => (int) $encodedInt,
                    ];
                }
            }

            $steps[] = [
                'index' => $index + 1,
                'id' => $feat,
                'type' => $item['type'],
                'group' => $groupKey,
                'group_label' => $groupLabel,
                'question' => $question,
                'help' => $help,
                'options' => $options,
            ];
        }

        return [
            'available' => true,
            'exceeds_limit' => count($steps) > 12,
            'step_count' => count($steps),
            'steps' => $steps,
            'groups' => [
                'body' => __('form.groups.body'),
                'cycle' => __('form.groups.cycle'),
                'physical' => __('form.groups.physical'),
                'lifestyle' => __('form.groups.lifestyle'),
            ],
        ];
    }

    /**
     * Call FastAPI POST /predict without storing or logging user answers.
     */
    public function predict(array $payload): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->asJson()
                ->post("{$this->baseUrl}/predict", $payload);

            if ($response->successful()) {
                $json = $response->json();
                if (isset($json['probability'], $json['zone'])) {
                    return [
                        'ok' => true,
                        'probability' => (float) $json['probability'],
                        'zone' => (string) $json['zone'],
                    ];
                }
            }

            if ($response->status() === 422) {
                $detail = $response->json('detail');
                $msg = is_array($detail)
                    ? ($detail['message'] ?? __('messages.invalid_input'))
                    : (is_string($detail) ? $detail : __('messages.invalid_input'));

                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => $msg,
                ];
            }
        } catch (Throwable) {
            // Jangan log payload kesehatan pengguna dan jangan tampilkan stack trace.
        }

        return [
            'ok' => false,
            'status' => 503,
            'message' => __('messages.ml_unavailable'),
        ];
    }
}
