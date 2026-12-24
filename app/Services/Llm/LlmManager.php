<?php

namespace App\Services\Llm;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Kai LLM providers/models ko ek list (chain) mein chalata hai.
 * Ek fail ho (busy, limit, timeout) to agla khud try hota hai, aur fail hone wala
 * kuch der ke liye chhor diya jata hai taake agle sawal tez chalein.
 */
class LlmManager
{
    public function __construct(
        private GeminiProvider $gemini,
        private GroqProvider $groq,
    ) {
    }

    /** config('llm.chain') se [[provider, model, id], ...] */
    public function chainEntries(): array
    {
        $entries = [];
        foreach ((array) config('llm.chain') as $item) {
            $item = trim((string) $item);
            if ($item === '' || !str_contains($item, ':')) {
                continue;
            }
            [$provider, $model] = explode(':', $item, 2);
            $entries[] = [strtolower(trim($provider)), trim($model), $item];
        }

        return $entries;
    }

    /** Ek hi model ko bulata hai (llm:test command isi se chalta hai) */
    public function callOne(string $provider, string $model, string $system, array $messages): string
    {
        $timeout = (int) config('llm.attempt_timeout', 20);

        return match ($provider) {
            'gemini' => $this->gemini->generate($model, $system, $messages, $timeout),
            'groq' => $this->groq->generate($model, $system, $messages, $timeout),
            default => throw new LlmException("Unknown provider '{$provider}'", 0, true),
        };
    }

    /**
     * @param  array  $messages  [['role' => 'user'|'assistant', 'content' => '...'], ...]
     * @return array ['text' => jawab, 'via' => 'provider:model', 'ms' => time]
     */
    public function ask(string $system, array $messages): array
    {
        $started = microtime(true);
        $deadline = (int) config('llm.total_timeout', 40);
        $errors = [];

        foreach ($this->orderedEntries() as [$provider, $model, $id]) {
            if ((microtime(true) - $started) > $deadline) {
                $errors[] = 'time limit reached';
                break;
            }

            $t = microtime(true);
            try {
                $text = $this->callOne($provider, $model, $system, $messages);
                $ms = (int) round((microtime(true) - $t) * 1000);
                Log::info("LLM answered via {$id} in {$ms} ms" . (count($errors) ? ' (earlier failures: ' . implode(' | ', $errors) . ')' : ''));

                return ['text' => $text, 'via' => $id, 'ms' => $ms];
            } catch (LlmException $e) {
                $errors[] = "{$id} [{$e->status}]: " . Str::limit($e->getMessage(), 140);
                if (!$e->skip) {
                    $this->markDown($id, $e->status);
                }
            } catch (ConnectionException $e) {
                $errors[] = "{$id}: network/timeout";
                $this->markDown($id, 0);
            } catch (\Throwable $e) {
                $errors[] = "{$id}: " . Str::limit($e->getMessage(), 140);
                $this->markDown($id, 0);
            }
        }

        throw new \RuntimeException('All LLM options failed: ' . implode(' || ', $errors));
    }

    /** Theek chalne wale pehle, cooldown wale sirf aakhri umeed ke taur par */
    private function orderedEntries(): array
    {
        $up = [];
        $down = [];
        foreach ($this->chainEntries() as $entry) {
            if ($this->cacheHas('llm_down:' . $entry[2])) {
                $down[] = $entry;
            } else {
                $up[] = $entry;
            }
        }

        return array_merge($up, $down);
    }

    private function markDown(string $id, int $status): void
    {
        if ($status === 400) {
            return; // request ka masla ho sakta hai, model ka nahi
        }

        // 401/403 = key ka masla, 404 = model ka naam; baar baar try karne ka faida nahi
        $seconds = in_array($status, [401, 403, 404], true) ? 600 : (int) config('llm.cooldown', 90);

        try {
            Cache::put('llm_down:' . $id, 1, $seconds);
        } catch (\Throwable $e) {
            // cache na chale to bhi chat chalti rahe
        }
    }

    private function cacheHas(string $key): bool
    {
        try {
            return Cache::has($key);
        } catch (\Throwable $e) {
            return false;
        }
    }
}
