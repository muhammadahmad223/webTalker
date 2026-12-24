<?php

/*
 * LLM settings for WebTalker.
 * Sab values .env se badli ja sakti hain. Zyada tar logon ko kuch badalna nahi parta.
 */
return [

    // Order matters: pehli entry sab se pehle try hoti hai. Format: provider:model
    // Pehla model busy ho (503) ya limit khatam ho to agli entry khud try hoti hai.
    'chain' => array_values(array_filter(array_map('trim', explode(',', (string) env(
        'LLM_CHAIN',
        'gemini:gemini-3.5-flash,gemini:gemini-3.1-flash-lite,groq:llama-3.3-70b-versatile,groq:llama-3.1-8b-instant'
    ))))),

    // Gemini ko kam sochne ko kehna = jaldi jawab (chat ke liye kaafi hai)
    'gemini_thinking' => env('GEMINI_THINKING_LEVEL', 'low'),

    'groq_key' => env('GROQ_API_KEY'),

    'max_output_tokens' => (int) env('LLM_MAX_OUTPUT_TOKENS', 600),

    // Ek koshish ki zyada se zyada muddat (seconds), aur poori koshishon ki kul muddat
    'attempt_timeout' => (int) env('LLM_ATTEMPT_TIMEOUT', 20),
    'total_timeout' => (int) env('LLM_TOTAL_TIMEOUT', 40),

    // Fail hone wala model itni der (seconds) ke liye chhod diya jata hai, taake agle sawal tez chalein
    'cooldown' => (int) env('LLM_COOLDOWN_SECONDS', 90),

    // Wahi sawal dobara aaye to purana jawab itni der (minutes) tak dobara istemal hota hai
    'cache_minutes' => (int) env('LLM_CACHE_MINUTES', 360),

    // Site ka text is se chhota ho to poora bheja jata hai, bara ho to sirf mutalliq hissa
    'full_content_limit' => (int) env('LLM_FULL_CONTENT_LIMIT', 6500),
    'context_budget' => (int) env('LLM_CONTEXT_BUDGET', 5000),
];
