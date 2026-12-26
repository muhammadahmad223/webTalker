<?php

namespace App\Console\Commands;

use App\Services\Llm\LlmManager;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class LlmTest extends Command
{
    protected $signature = 'llm:test';

    protected $description = 'Check every LLM in the chain: key, speed and errors';

    public function handle(LlmManager $llm): int
    {
        $entries = $llm->chainEntries();
        if (!$entries) {
            $this->error('LLM_CHAIN is empty.');

            return self::FAILURE;
        }

        foreach ($entries as [$provider, $model, $id]) {
            $t = microtime(true);
            try {
                $text = $llm->callOne($provider, $model, 'You are a test assistant.', [
                    ['role' => 'user', 'content' => 'Reply with the single word OK.'],
                ]);
                $ms = (int) round((microtime(true) - $t) * 1000);
                $this->info(sprintf('%-42s OK    %5d ms   "%s"', $id, $ms, Str::limit(trim($text), 30)));
            } catch (\Throwable $e) {
                $this->error(sprintf('%-42s FAIL  %s', $id, Str::limit($e->getMessage(), 110)));
            }
        }

        return self::SUCCESS;
    }
}
