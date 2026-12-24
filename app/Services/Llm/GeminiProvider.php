<?php

namespace App\Services\Llm;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Google Gemini (REST). API key sirf server ke .env mein rehti hai.
 */
class GeminiProvider
{
    public function generate(string $model, string $system, array $messages, int $timeout): string
    {
        $key = config('services.gemini.key');
        if (!$key) {
            throw new LlmException('GEMINI_API_KEY is not set', 0, true);
        }

        $contents = [];
        foreach ($messages as $m) {
            $contents[] = [
                'role' => $m['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $m['content']]],
            ];
        }

        $config = ['maxOutputTokens' => (int) config('llm.max_output_tokens', 600)];
        $level = config('llm.gemini_thinking');
        if ($level) {
            $config['thinkingConfig'] = ['thinkingLevel' => $level];
        }

        $response = $this->post($model, $key, $system, $contents, $config, $timeout);

        // Kuch models yeh thinking level nahi mante: ek baar bina is ke dobara try
        if ($response->status() === 400 && isset($config['thinkingConfig'])) {
            unset($config['thinkingConfig']);
            $response = $this->post($model, $key, $system, $contents, $config, $timeout);
        }

        if ($response->failed()) {
            $message = data_get($response->json(), 'error.message', $response->body());
            throw new LlmException((string) $message, $response->status());
        }

        $json = $response->json();
        $parts = data_get($json, 'candidates.0.content.parts', []);
        $text = trim(collect($parts)->pluck('text')->filter()->implode(''));

        if ($text === '') {
            $reason = data_get($json, 'promptFeedback.blockReason') ?? data_get($json, 'candidates.0.finishReason', 'unknown');
            throw new LlmException('Empty answer (' . $reason . ')', 200);
        }

        return $text;
    }

    private function post(string $model, string $key, string $system, array $contents, array $config, int $timeout): Response
    {
        return Http::connectTimeout(5)
            ->timeout($timeout)
            ->withHeaders(['x-goog-api-key' => $key])
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                'system_instruction' => ['parts' => [['text' => $system]]],
                'contents' => $contents,
                'generationConfig' => $config,
            ]);
    }
}
