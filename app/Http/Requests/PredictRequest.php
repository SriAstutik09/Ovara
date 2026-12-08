<?php

namespace App\Http\Requests;

use App\Services\MlService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PredictRequest extends FormRequest
{
    private ?array $cachedSchema = null;

    public function authorize(): bool
    {
        return true;
    }

    public function schema(): array
    {
        if ($this->cachedSchema === null) {
            $this->cachedSchema = app(MlService::class)->getSchema();
        }

        return $this->cachedSchema;
    }

    public function rules(): array
    {
        $schema = $this->schema();
        if (! ($schema['available'] ?? false)) {
            return [];
        }

        $features = $schema['features'] ?? [];
        $mapping = $schema['mapping'] ?? [];
        $rules = [];

        if (in_array('BMI', $features, true) || in_array('Weight_kg', $features, true)) {
            $rules['Weight_kg'] = ['required', 'numeric', 'min:25', 'max:200'];
        }

        if (in_array('BMI', $features, true) || in_array('Height_m', $features, true)) {
            $rules['Height_m'] = ['required', 'numeric', 'min:1.2', 'max:2.2'];
        }

        foreach ($features as $feature) {
            if (in_array($feature, ['BMI', 'Weight_kg', 'Height_m'], true)) {
                continue;
            }

            if (isset($mapping[$feature]) && is_array($mapping[$feature])) {
                $rules[$feature] = [
                    'required',
                    'string',
                    Rule::in(array_keys($mapping[$feature])),
                ];
            } else {
                $rules[$feature] = ['required', 'numeric'];
            }
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'Weight_kg.required' => __('form.validation.weight_required'),
            'Weight_kg.numeric' => __('form.validation.weight_numeric'),
            'Weight_kg.min' => __('form.validation.weight_range'),
            'Weight_kg.max' => __('form.validation.weight_range'),
            'Height_m.required' => __('form.validation.height_required'),
            'Height_m.numeric' => __('form.validation.height_numeric'),
            'Height_m.min' => __('form.validation.height_range'),
            'Height_m.max' => __('form.validation.height_range'),
            '*.required' => __('form.validation.field_required'),
            '*.in' => __('form.validation.field_invalid'),
        ];
    }

    public function sanitizedPayload(): array
    {
        $schema = $this->schema();
        $features = $schema['features'] ?? [];
        $validated = $this->validated();
        $payload = [];

        if (isset($validated['Weight_kg'])) {
            $payload['Weight_kg'] = (float) $validated['Weight_kg'];
        }
        if (isset($validated['Height_m'])) {
            $payload['Height_m'] = (float) $validated['Height_m'];
        }

        foreach ($features as $feature) {
            if ($feature === 'BMI') {
                continue;
            }
            if (array_key_exists($feature, $validated)) {
                $payload[$feature] = $validated[$feature];
            }
        }

        return $payload;
    }
}
