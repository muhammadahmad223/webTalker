<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Website ke pages download karke un ka saaf text aur theme color nikalta hai.
 * Koi extra package nahi chahiye: sirf Laravel ka Http aur PHP ka DOMDocument.
 */
class SiteCrawler
{
    private int $maxPages = 8;     // kitne pages padhne hain
    private int $maxChars = 30000; // kitna text rakhna hai

    public function crawl(string $startUrl): array
    {
        $start = $this->normalizeStart($startUrl);
        $this->assertPublicUrl($start);
        $host = $this->bareHost($start);

        $queue = [$start];
        $seen = [];
        $content = '';
        $title = null;
        $color = null;

        while ($queue && count($seen) < $this->maxPages && mb_strlen($content) < $this->maxChars) {
            $pageUrl = array_shift($queue);
            if (isset($seen[$pageUrl])) {
                continue;
            }
            $seen[$pageUrl] = true;

            $html = $this->fetch($pageUrl);
            if ($html === null) {
                continue;
            }

            $dom = $this->loadDom($html);
            $xpath = new \DOMXPath($dom);

            // Pehle page se title aur theme color
            if ($title === null) {
                $title = trim($xpath->evaluate('string(//title)')) ?: $host;
                $color = $this->detectColor($xpath, $pageUrl, $host);
            }

            // Isi site ke aur links queue mein daalo
            foreach ($xpath->query('//a[@href]') as $a) {
                $link = $this->resolveUrl($a->getAttribute('href'), $pageUrl);
                if ($link
                    && $this->bareHost($link) === $host
                    && !isset($seen[$link])
                    && !preg_match('/\.(pdf|jpe?g|png|gif|webp|svg|zip|rar|mp4|mp3|docx?|xlsx?)(\?|$)/i', $link)) {
                    $queue[] = $link;
                }
            }

            $text = $this->extractText($dom);
            if ($text !== '') {
                $content .= "PAGE: {$pageUrl}\n{$text}\n\n";
            }
        }

        return [
            'title' => $title ?: $host,
            'color' => $color ?? '#2563eb',
            'content' => mb_substr($content, 0, $this->maxChars),
            'pages' => count($seen),
        ];
    }

    private function normalizeStart(string $url): string
    {
        $url = trim($url);
        if (!preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }
        return rtrim($url, '/');
    }

    // Security: local/private addresses crawl na hon (SSRF se bachao)
    private function assertPublicUrl(string $url): void
    {
        $parts = parse_url($url);
        if (!$parts || empty($parts['host']) || !in_array($parts['scheme'] ?? '', ['http', 'https'], true)) {
            throw new \InvalidArgumentException('Sahi URL daalein (jaise https://example.com).');
        }
        if (config('services.crawler.allow_private')) {
            return; // sirf local testing ke liye
        }
        $ip = gethostbyname($parts['host']);
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            throw new \InvalidArgumentException('Yeh address allowed nahi hai (ya mil nahi raha).');
        }
    }

    private function bareHost(string $url): string
    {
        return strtolower(preg_replace('/^www\./i', '', (string) parse_url($url, PHP_URL_HOST)));
    }

    private function fetch(string $url, bool $expectHtml = true): ?string
    {
        try {
            $res = Http::timeout(15)
                ->withHeaders(['User-Agent' => 'FypChatbotCrawler/1.0'])
                ->get($url);
        } catch (\Throwable $e) {
            Log::warning("Crawl fail {$url}: " . $e->getMessage());
            return null;
        }

        if (!$res->ok()) {
            return null;
        }
        if ($expectHtml && !str_contains(strtolower($res->header('Content-Type')), 'text/html')) {
            return null;
        }
        return substr($res->body(), 0, 1500000);
    }

    private function loadDom(string $html): \DOMDocument
    {
        // Block tags se pehle space, taake "HomeAboutContact" jaisa jura hua text na bane
        $html = preg_replace('/<(\/?(?:p|div|li|h[1-6]|tr|td|th|section|article|br|ul|ol|header|footer|nav|button|a))\b/i', ' <$1', $html) ?? $html;

        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
        libxml_clear_errors();
        return $dom;
    }

    private function extractText(\DOMDocument $dom): string
    {
        foreach (['script', 'style', 'noscript', 'svg', 'iframe', 'template'] as $tag) {
            foreach (iterator_to_array($dom->getElementsByTagName($tag)) as $node) {
                $node->parentNode?->removeChild($node);
            }
        }
        $body = $dom->getElementsByTagName('body')->item(0);
        $text = $body ? $body->textContent : '';
        return trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
    }

    private function resolveUrl(string $href, string $base): ?string
    {
        $href = trim($href);
        if ($href === '' || preg_match('/^(mailto:|tel:|javascript:|#)/i', $href)) {
            return null;
        }
        $href = preg_replace('/#.*$/', '', $href);
        if ($href === '' || str_starts_with($href, '..')) {
            return null;
        }
        if (preg_match('#^https?://#i', $href)) {
            return rtrim($href, '/');
        }

        $p = parse_url($base);
        $origin = $p['scheme'] . '://' . $p['host'] . (isset($p['port']) ? ':' . $p['port'] : '');

        if (str_starts_with($href, '//')) {
            return rtrim($p['scheme'] . ':' . $href, '/');
        }
        if (str_starts_with($href, '/')) {
            return rtrim($origin . $href, '/');
        }
        $path = $p['path'] ?? '/';
        $dir = str_ends_with($path, '/') ? $path : dirname($path);
        return rtrim($origin . rtrim($dir, '/') . '/' . ltrim($href, './'), '/');
    }

    // Theme color: pehle <meta theme-color>, warna site ke apne CSS ka sab se aam rang
    private function detectColor(\DOMXPath $xpath, string $pageUrl, string $host): ?string
    {
        $meta = trim($xpath->evaluate('string(//meta[@name="theme-color"]/@content)'));
        if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $meta)) {
            return strtolower($meta);
        }

        $css = '';
        foreach ($xpath->query('//style') as $style) {
            $css .= $style->textContent;
        }
        $fetched = 0;
        foreach ($xpath->query('//link[@rel="stylesheet"]/@href') as $attr) {
            if ($fetched >= 2) {
                break;
            }
            $href = $this->resolveUrl($attr->nodeValue, $pageUrl);
            if ($href && $this->bareHost($href) === $host) { // sirf site ka apna CSS (Bootstrap CDN nahi)
                $css .= (string) $this->fetch($href, false);
                $fetched++;
            }
        }
        return $this->dominantColor($css);
    }

    private function dominantColor(string $css): ?string
    {
        preg_match_all('/#([0-9a-fA-F]{6}|[0-9a-fA-F]{3})\b/', $css, $m);
        $counts = [];
        foreach ($m[1] as $hex) {
            if (strlen($hex) === 3) {
                $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
            }
            $hex = strtolower($hex);
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
            if (max($r, $g, $b) - min($r, $g, $b) < 40) {
                continue; // black/white/gray ko ignore karo
            }
            $counts[$hex] = ($counts[$hex] ?? 0) + 1;
        }
        if (!$counts) {
            return null;
        }
        arsort($counts);
        return '#' . array_key_first($counts);
    }
}
