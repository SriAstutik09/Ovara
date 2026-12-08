<?php

namespace App\Http\Controllers;

use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function history(Request $request): JsonResponse
    {
        $history = $request->session()->get('chat_history', []);

        return response()->json([
            'history' => is_array($history) ? array_values($history) : [],
        ]);
    }

    public function send(Request $request, GeminiService $geminiService): JsonResponse
    {
        $maxChars = (int) config('services.gemini.max_input_chars', 800);
        $maxHistory = (int) config('services.gemini.max_history_messages', 10);

        $validated = $request->validate([
            'message' => ['required', 'string', "max:{$maxChars}"],
            'context' => ['nullable', 'array'],
            'context.zone' => ['nullable', 'string', 'in:low,uncertain,high'],
            'context.probability' => ['nullable', 'numeric', 'min:0', 'max:1'],
        ], [
            'message.required' => __('chat.validation_empty'),
            'message.max' => __('chat.validation_too_long', ['max' => $maxChars]),
        ]);

        $cleanUserMessage = $geminiService->sanitizePlainText((string) $validated['message']);
        if ($cleanUserMessage === '') {
            return response()->json([
                'message' => __('chat.validation_empty'),
            ], 422);
        }

        $history = $request->session()->get('chat_history', []);
        if (! is_array($history)) {
            $history = [];
        }

        $context = null;
        if (isset($validated['context']['zone'], $validated['context']['probability'])) {
            $context = [
                'zone' => (string) $validated['context']['zone'],
                'probability' => (float) $validated['context']['probability'],
            ];
        }

        $result = $geminiService->reply(
            userMessage: $cleanUserMessage,
            history: $history,
            locale: app()->getLocale(),
            resultContext: $context,
        );

        if (! ($result['ok'] ?? false)) {
            return response()->json([
                'message' => $result['message'] ?? __('chat.error_unavailable'),
            ], (int) ($result['status'] ?? 503));
        }

        $history[] = ['role' => 'user', 'text' => $cleanUserMessage];
        $history[] = ['role' => 'assistant', 'text' => $result['reply']];
        $history = array_slice($history, -$maxHistory);

        $request->session()->put('chat_history', $history);

        return response()->json([
            'reply' => $result['reply'],
            'history' => array_values($history),
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        $request->session()->forget('chat_history');

        return response()->json([
            'ok' => true,
            'history' => [],
        ]);
    }
}
