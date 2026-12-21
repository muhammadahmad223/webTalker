<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Gemini API ko call karne wali class.
 * API key sirf server par rehti hai (.env mein), browser/widget mein kabhi nahi.
 *
 * Agar pehla model busy ho (503) ya limit khatam ho (429), to agla model try hota hai.
 * Models ki list: .env ka GEMINI_MODEL (pehla) + GEMINI_FALLBACK_MODELS (comma se alag).
 */
class GeminiService
{
    public function ask(string $systemPrompt, string $question): string
    {
        $key = config('services.gemini.key');
        if (!$key) {
            throw new \RuntimeException('GEMINI_API_KEY .env mein set nahi hai (ya php artisan config:clear chalana baaki hai).');
        }

        $fallbacks = (string) config('services.gemini.fallbacks', 'gemini-3.5-flash,gemini-3.1-flash-lite');
        $models = array_values(array_unique(array_filter(array_map('trim', array_merge(
            [(string) config('services.gemini.model', 'gemini-3.7-flash')],
            explode(',', $fallbacks)
        )))));

        $errors = [];

        foreach ($models as $model) {
            try {
                $response = Http::timeout(30)
                    ->withHeaders(['x-goog-api-key' => $key])
                    ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                        'system_instruction' => ['parts' => [['text' => $systemPrompt]]],
                        'contents' => [
                            ['role' => 'user', 'parts' => [['text' => $question]]],
                        ],
                    ]);
            } catch (ConnectionException $e) {
                $errors[] = "{$model}: network/timeout";
                continue; // agla model try karo
            }

            if ($response->successful()) {
                $json = $response->json();
                $parts = data_get($json, 'candidates.0.content.parts', []);
                $text = collect($parts)->pluck('text')->filter()->implode('');

                if ($text !== '') {
                    if (count($errors) > 0) {
                        Log::info("Gemini fallback chala: jawab {$model} se aaya. Pehle fail: " . implode(' | ', $errors));
                    }
                    return $text;
                }

                $reason = data_get($json, 'promptFeedback.blockReason')
                    ?? data_get($json, 'candidates.0.finishReason', 'unknown');
                $errors[] = "{$model}: khaali jawab ({$reason})";
                continue;
            }

            $status = $response->status();
            $msg = data_get($response->json(), 'error.message', $response->body());
            $errors[] = "{$model} [{$status}]: " . Str::limit((string) $msg, 140);

            // 429 (limit), 500/503 (busy), 404 (model nahi mila): agla model try karo.
            // Baaqi errors (400/403, galat key wagera) mein doosra model bhi nahi chalega, ruk jao.
            if (!in_array($status, [404, 429, 500, 503], true)) {
                break;
            }
        }

        throw new \RuntimeException('Sab models fail: ' . implode(' || ', $errors));
    }
}
 