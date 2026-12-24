<?php

namespace App\Services\Llm;

/**
 * Kisi LLM provider ki taraf se aane wala masla.
 * $status = HTTP status (0 = network/timeout), $skip = true matlab key set hi nahi (error nahi, bas chhor do).
 */
class LlmException extends \RuntimeException
{
    public function __construct(string $message, public int $status = 0, public bool $skip = false)
    {
        parent::__construct($message);
    }
}
