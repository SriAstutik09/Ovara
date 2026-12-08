<?php

namespace App\Http\Controllers;

use App\Http\Requests\PredictRequest;
use App\Services\MlService;
use Illuminate\Http\JsonResponse;

class PredictController extends Controller
{
    public function __invoke(PredictRequest $request, MlService $mlService): JsonResponse
    {
        $schema = $request->schema();

        if (! ($schema['available'] ?? false)) {
            return response()->json([
                'message' => __('messages.ml_unavailable'),
            ], 503);
        }

        $result = $mlService->predict($request->sanitizedPayload());

        if (! ($result['ok'] ?? false)) {
            return response()->json([
                'message' => $result['message'] ?? __('messages.ml_unavailable'),
            ], (int) ($result['status'] ?? 503));
        }

        $zone = $result['zone'];
        $probability = (float) $result['probability'];

        // Jawaban maupun hasil prediksi TIDAK disimpan ke database atau log.
        return response()->json([
            'probability' => $probability,
            'percentage' => round($probability * 100, 1),
            'zone' => $zone,
            'zone_title' => __("result.zones.{$zone}.title"),
            'zone_badge' => __("result.zones.{$zone}.badge"),
            'zone_summary' => __("result.zones.{$zone}.summary"),
            'zone_steps' => __("result.zones.{$zone}.steps"),
            'disclaimer' => __('result.disclaimer'),
        ]);
    }
}
