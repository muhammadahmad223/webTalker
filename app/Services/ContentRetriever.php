<?php

namespace App\Services;

use App\Models\Bot;
use Illuminate\Support\Facades\Cache;

/**
 * Bari site ka poora text har sawal ke saath bhejna slow aur mehnga hota hai.
 * Yeh class site ke text ko tukron mein baant kar sirf sawal se milte julte tukray chunti hai
 * (keyword ranking, BM25 ka saada roop). Chhoti site ka poora text hi bheja jata hai.
 */
class ContentRetriever
{
    private const STOP = [
        // English
        'the', 'is', 'are', 'was', 'were', 'of', 'to', 'in', 'for', 'and', 'or', 'on', 'at', 'by', 'with', 'an',
        'what', 'how', 'do', 'does', 'did', 'you', 'your', 'we', 'our', 'can', 'me', 'my', 'it', 'this', 'that',
        'please', 'tell', 'about', 'there', 'any', 'have', 'has', 'give', 'show',
        // Roman Urdu
        'kya', 'hai', 'hain', 'ka', 'ki', 'ke', 'ko', 'se', 'mein', 'me', 'aur', 'ya', 'kia', 'kaun', 'kon',
        'kese', 'kaise', 'kab', 'kahan', 'kitna', 'kitni', 'aap', 'ap', 'hum', 'mujhe', 'mujhy', 'batao',
        'batain', 'bataein', 'btao', 'ho', 'ha', 'hy', 'kr', 'kar', 'karo', 'krna', 'karna', 'sakta', 'skty',
    ];

    public function context(Bot $bot, string $question): string
    {
        $content = (string) $bot->content;
        $budget = (int) config('llm.context_budget', 5000);

        // Chhoti site: poora text bhejo (sab se accurate)
        if (mb_strlen($content) <= (int) config('llm.full_content_limit', 6500)) {
            return $content;
        }

        $chunks = $this->chunksFor($bot);
        if (!$chunks) {
            return mb_substr($content, 0, $budget);
        }

        $terms = $this->tokens($question);
        $scores = $this->score($chunks, $terms, $question);
        arsort($scores);

        $picked = [0 => true]; // site ka shuru (naam, tarruf) hamesha shamil
        $used = mb_strlen($chunks[0]['text']);
        $hit = false;

        foreach ($scores as $i => $s) {
            if ($s <= 0) {
                break;
            }
            if (isset($picked[$i])) {
                $hit = true;
                continue;
            }
            $len = mb_strlen($chunks[$i]['text']);
            if ($used + $len > $budget) {
                continue;
            }
            $picked[$i] = true;
            $used += $len;
            $hit = true;
        }

        // Koi lafz match nahi hua (jaise bohot general sawal): site ka shuru bhejo
        if (!$hit) {
            return mb_substr($content, 0, $budget);
        }

        ksort($picked);
        $out = [];
        foreach (array_keys($picked) as $i) {
            $out[] = '[Source: ' . $chunks[$i]['url'] . "]\n" . $chunks[$i]['text'];
        }

        return implode("\n\n", $out);
    }

    private function chunksFor(Bot $bot): array
    {
        $key = 'chunks:' . $bot->id . ':' . md5((string) $bot->content);
        try {
            return Cache::remember($key, 3600, fn () => $this->buildChunks((string) $bot->content));
        } catch (\Throwable $e) {
            return $this->buildChunks((string) $bot->content);
        }
    }

    /** Crawler ka format: "PAGE: url\ntext\n\n". Har page ko ~700 character ke tukron mein */
    private function buildChunks(string $content): array
    {
        $chunks = [];
        $size = 700;
        $overlap = 100;

        foreach (preg_split('/\n{2,}/', trim($content)) as $block) {
            if (!preg_match('/^PAGE: (\S+)\n(.*)$/s', $block, $m)) {
                continue;
            }
            $url = $m[1];
            $text = trim($m[2]);
            $len = mb_strlen($text);
            $pos = 0;

            while ($pos < $len) {
                $end = min($len, $pos + $size);
                if ($end < $len) {
                    $window = mb_substr($text, $pos, $end - $pos);
                    $space = mb_strrpos($window, ' ');
                    if ($space !== false && $space > $size * 0.6) {
                        $end = $pos + $space;
                    }
                }
                $piece = trim(mb_substr($text, $pos, $end - $pos));
                if ($piece !== '') {
                    $chunks[] = ['url' => $url, 'text' => $piece];
                }
                if ($end >= $len) {
                    break;
                }
                $pos = max($pos + 1, $end - $overlap);
            }
        }

        return $chunks;
    }

    private function score(array $chunks, array $terms, string $question): array
    {
        $n = count($chunks);
        $docs = [];
        $df = [];
        $lenSum = 0;

        foreach ($chunks as $i => $c) {
            $tokens = $this->tokens($c['text']);
            $tf = array_count_values($tokens);
            $docs[$i] = ['tf' => $tf, 'len' => max(1, count($tokens))];
            $lenSum += $docs[$i]['len'];
            foreach (array_keys($tf) as $term) {
                $df[$term] = ($df[$term] ?? 0) + 1;
            }
        }

        $avg = $lenSum / max(1, $n);
        $boosts = $this->urlBoosts($question);
        $scores = [];

        foreach ($docs as $i => $d) {
            $s = 0.0;
            foreach (array_unique($terms) as $term) {
                $f = $d['tf'][$term] ?? 0;
                if ($f === 0) {
                    continue;
                }
                $d1 = $df[$term] ?? 0;
                $idf = log(1 + ($n - $d1 + 0.5) / ($d1 + 0.5));
                $s += $idf * ($f * 2.2) / ($f + 1.2 * (0.25 + 0.75 * $d['len'] / $avg));
            }

            // "contact", "about", "services" jaise sawalon par us naam wale page ko thora upar
            $url = strtolower($chunks[$i]['url']);
            foreach ($boosts as $needle) {
                if (str_contains($url, $needle)) {
                    $s += 1.5;
                    break;
                }
            }
            $scores[$i] = $s;
        }

        return $scores;
    }

    private function urlBoosts(string $question): array
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($question), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        // [sawal ke lafz, page ke URL mein dhoondne wale lafz]
        $groups = [
            [['contact', 'phone', 'email', 'mail', 'address', 'location', 'number', 'call', 'whatsapp', 'rabta', 'pata'], ['contact']],
            [['about', 'who', 'company', 'team', 'founder', 'ceo', 'owner', 'history'], ['about', 'team']],
            [['service', 'services', 'offer', 'provide', 'price', 'pricing', 'cost', 'fee', 'fees', 'package', 'plan'], ['service', 'pricing', 'price', 'fee']],
        ];

        $needles = [];
        foreach ($groups as [$keywords, $urlParts]) {
            if (array_intersect($keywords, $words)) {
                $needles = array_merge($needles, $urlParts);
            }
        }

        return $needles;
    }

    private function tokens(string $text): array
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $out = [];
        foreach ($words as $w) {
            if (mb_strlen($w) < 2 || in_array($w, self::STOP, true)) {
                continue;
            }
            if (mb_strlen($w) > 4 && str_ends_with($w, 's')) {
                $w = mb_substr($w, 0, -1);
            }
            $out[] = $w;
        }

        return $out;
    }
}
