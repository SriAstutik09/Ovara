<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class GeminiService
{
    private string $apiKey;

    private string $model;

    private int $timeout;

    private int $maxHistory;

    public function __construct()
    {
        $this->apiKey = trim((string) config('services.gemini.api_key', ''));
        $rawModel = trim((string) config('services.gemini.model', 'gemini-3.8-flash'));
        $rawModel = preg_replace('#^models/#i', '', $rawModel) ?? $rawModel;
        $this->model = preg_replace('#:generateContent$#i', '', $rawModel) ?? $rawModel;
        $this->timeout = (int) config('services.gemini.timeout', 20);
        $this->maxHistory = (int) config('services.gemini.max_history_messages', 10);
    }

    /**
     * Send message to Google Gemini REST API from backend.
     * Conversation content is NEVER written to application logs.
     */
    public function reply(string $userMessage, array $history, string $locale = 'id', ?array $resultContext = null): array
    {
        if ($this->apiKey === '') {
            return [
                'ok' => false,
                'status' => 503,
                'message' => __('chat.error_unconfigured'),
            ];
        }

        $locale = in_array($locale, ['id', 'en'], true) ? $locale : 'id';
        $systemPrompt = str_replace(
            ':brand',
            (string) config('app.name', 'Ovara'),
            (string) config("chatbot.system_prompts.{$locale}")
        );

        if ($resultContext !== null && isset($resultContext['zone'], $resultContext['probability'])) {
            $pct = round(((float) $resultContext['probability']) * 100, 1);
            $zoneKey = (string) $resultContext['zone'];
            $zoneLabel = __("result.zones.{$zoneKey}.title");

            $contextNote = $locale === 'en'
                ? "\n\nActive screening context shared by the user (zone + probability only, no personal answers): Risk zone = {$zoneLabel} ({$zoneKey}), estimated probability = {$pct}%. Explain gently as a non-diagnostic early screening indicator."
                : "\n\nKonteks hasil skrining awal yang dibagikan pengguna (hanya zona + probabilitas, tanpa jawaban pribadi): Zona = {$zoneLabel} ({$zoneKey}), estimasi probabilitas = {$pct}%. Jelaskan secara tenang dan hati-hati sebagai skrining awal non-diagnostik.";

            $systemPrompt .= $contextNote;
        }

        $contents = [];
        $recentHistory = array_slice($history, -$this->maxHistory);

        foreach ($recentHistory as $turn) {
            if (! is_array($turn) || empty($turn['text']) || empty($turn['role'])) {
                continue;
            }
            $role = $turn['role'] === 'assistant' ? 'model' : 'user';
            $contents[] = [
                'role' => $role,
                'parts' => [
                    ['text' => $this->sanitizePlainText((string) $turn['text'])],
                ],
            ];
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [
                ['text' => $this->sanitizePlainText($userMessage)],
            ],
        ];

        $endpoint = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
            rawurlencode($this->model)
        );

        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->asJson()
                ->withHeaders([
                    'x-goog-api-key' => $this->apiKey,
                ])
                ->post($endpoint, [
                    'system_instruction' => [
                        'parts' => [
                            ['text' => $systemPrompt],
                        ],
                    ],
                    'contents' => $contents,
                    'generationConfig' => [
                        'temperature' => 0.45,
                        'maxOutputTokens' => 700,
                    ],
                ]);

            if ($response->successful()) {
                $parts = $response->json('candidates.0.content.parts', []);
                $combined = '';
                if (is_array($parts)) {
                    foreach ($parts as $part) {
                        if (is_array($part) && isset($part['text']) && is_string($part['text'])) {
                            $combined .= $part['text'];
                        }
                    }
                }

                $cleanReply = $this->sanitizePlainText($combined);
                if ($cleanReply !== '') {
                    return [
                        'ok' => true,
                        'reply' => $cleanReply,
                    ];
                }
            }

            if ($response->status() === 429) {
                return [
                    'ok' => false,
                    'status' => 429,
                    'message' => __('chat.error_throttled'),
                ];
            }
        } catch (Throwable) {
            // Jangan log isi percakapan maupun API key.
        }

        return [
            'ok' => false,
            'status' => 503,
            'message' => __('chat.error_unavailable'),
        ];
    }

    public function sanitizePlainText(string $text): string
    {
        // Buang tag HTML mentah demi keamanan XSS, pertahankan baris baru & bullet teks sederhana
        $stripped = strip_tags($text);
        $stripped = html_entity_decode($stripped, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $stripped = strip_tags($stripped);
        $stripped = preg_replace("/\r\n|\r/", "\n", $stripped) ?? $stripped;
        $stripped = preg_replace("/\n{3,}/", "\n\n", $stripped) ?? $stripped;

        return trim($stripped);
    }
}
