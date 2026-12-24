<?php

namespace App\Services\Llm;

use Illuminate\Support\Facades\Http;

/**
 * Groq (free tier, bohot tez). OpenAI jaisa API format.
 * Key yahan se milti hai: console.groq.com/keys
 */
class GroqProvider
{
    public function generate(string $model, string $system, array $messages, int $timeout): string
    {
        $key = config('llm.groq_key');
        if (!$key) {
            throw new LlmException('GROQ_API_KEY is not set', 0, true);
        }

        $payload = [['role' => 'system', 'content' => $system]];
        foreach ($messages as $m) {
            $payload[] = ['role' => $m['role'], 'content' => $m['content']];
        }

        $response = Http::connectTimeout(5)
            ->timeout($timeout)
            ->withUserAgent('WebTalker/1.0')
            ->withToken($key)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => $model,
                'messages' => $payload,
                'temperature' => 0.2,
                'max_tokens' => (int) config('llm.max_output_tokens', 600),
            ]);

        if ($response->failed()) {
            $message = data_get($response->json(), 'error.message', $response->body());
            throw new LlmException((string) $message, $response->status());
        }

        $text = trim((string) data_get($response->json(), 'choices.0.message.content', ''));
        if ($text === '') {
            throw new LlmException('Empty answer', 200);
        }

        return $text;
    }
}
