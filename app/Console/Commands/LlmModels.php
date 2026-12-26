<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class LlmModels extends Command
{
    protected $signature = 'llm:models';

    protected $description = 'List the model IDs that your Gemini and Groq keys can use right now';

    public function handle(): int
    {
        $this->line('--- Groq ---');
        $groqKey = config('llm.groq_key');
        if (!$groqKey) {
            $this->warn('GROQ_API_KEY is not set in .env');
        } else {
            try {
                $r = Http::connectTimeout(5)->timeout(15)->withUserAgent('WebTalker/1.0')->withToken($groqKey)
                    ->get('https://api.groq.com/openai/v1/models');
                if ($r->failed()) {
                    $this->error('Groq error ' . $r->status() . ': ' . Str::limit($r->body(), 150));
                } else {
                    $ids = collect($r->json('data', []))
                        ->where('active', true)
                        ->pluck('id')
                        ->reject(fn ($id) => preg_match('/whisper|orpheus|guard|tts|playai/i', (string) $id))
                        ->sort()
                        ->values();
                    foreach ($ids as $id) {
                        $this->line('groq:' . $id);
                    }
                }
            } catch (\Throwable $e) {
                $this->error('Groq: ' . Str::limit($e->getMessage(), 150));
            }
        }

        $this->line('');
        $this->line('--- Gemini ---');
        $geminiKey = config('services.gemini.key');
        if (!$geminiKey) {
            $this->warn('GEMINI_API_KEY is not set in .env');
        } else {
            try {
                $r = Http::connectTimeout(5)->timeout(15)->withHeaders(['x-goog-api-key' => $geminiKey])
                    ->get('https://generativelanguage.googleapis.com/v1beta/models', ['pageSize' => 200]);
                if ($r->failed()) {
                    $this->error('Gemini error ' . $r->status() . ': ' . Str::limit($r->body(), 150));
                } else {
                    $ids = collect($r->json('models', []))
                        ->filter(fn ($m) => in_array('generateContent', (array) ($m['supportedGenerationMethods'] ?? []), true))
                        ->map(fn ($m) => Str::after((string) ($m['name'] ?? ''), 'models/'))
                        ->filter(fn ($id) => str_starts_with($id, 'gemini') && !preg_match('/image|tts|embedding|live|audio|robotics|computer/i', $id))
                        ->sort()
                        ->values();
                    foreach ($ids as $id) {
                        $this->line('gemini:' . $id);
                    }
                }
            } catch (\Throwable $e) {
                $this->error('Gemini: ' . Str::limit($e->getMessage(), 150));
            }
        }

        $this->line('');
        $this->line('Chain mein jo naam chahiye wo "provider:model" ki shakal mein .env ke LLM_CHAIN mein likhein.');

        return self::SUCCESS;
    }
}
