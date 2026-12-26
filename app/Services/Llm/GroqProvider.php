<?php

namespace App\Services\Llm;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

/**
 * Groq (free key, bohot tez). OpenAI jaisa API format.
 * Key yahan se milti hai: console.groq.com/keys
 * Aap ki key kaun se models chala sakti hai: php artisan llm:models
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

        $maxTokens = (int) config('llm.max_output_tokens', 600);
        $isGptOss = str_starts_with($model, 'openai/gpt-oss');

        $body = [
            'model' => $model,
            'messages' => $payload,
            'temperature' => 0.2,
            // gpt-oss "soch" kar jawab deta hai, soch ke tokens bhi isi hisaab mein aate hain
            'max_completion_tokens' => $isGptOss ? max(1200, $maxTokens * 2) : $maxTokens,
        ];
        if ($isGptOss) {
            $body['reasoning_effort'] = 'low'; // kam sochna = tez jawab
        }

        $response = $this->post($key, $body, $timeout);

        // Agar yeh setting qabool na ho to ek baar bina is ke dobara
        if ($response->status() === 400 && $isGptOss) {
            unset($body['reasoning_effort']);
            $response = $this->post($key, $body, $timeout);
        }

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

    private function post(string $key, array $body, int $timeout): Response
    {
        return Http::connectTimeout(5)
            ->timeout($timeout)
            ->withUserAgent('WebTalker/1.0')
            ->withToken($key)
            ->post('https://api.groq.com/openai/v1/chat/completions', $body);
    }
}
