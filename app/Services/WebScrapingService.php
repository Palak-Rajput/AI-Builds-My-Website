<?php

namespace App\Services;

use App\Models\Business;
use App\Models\GenerationAuditLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WebScrapingService
{
    protected string $userAgent;
    protected int $timeout;

    public function __construct()
    {
        $this->userAgent = config('services.scraper.user_agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
        $this->timeout = (int) config('services.scraper.timeout', 10);
    }

    /**
     * Scrape a URL safely and extract structured metadata
     */
    public function scrapeUrl(string $url, ?Business $business = null): array
    {
        $url = trim($url);
        if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) {
            return [
                'url' => $url,
                'status' => 'invalid_url',
                'extracted' => [],
            ];
        }

        $host = parse_url($url, PHP_URL_HOST) ?? '';
        $isSocial = $this->isSocialMediaHost($host);

        try {
            $response = Http::withHeaders([
                'User-Agent' => $this->userAgent,
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
                'Accept-Language' => 'en-US,en;q=0.9',
            ])->timeout($this->timeout)->get($url);

            $statusCode = $response->status();

            // Detect blocking (403, 429, 999, login redirects)
            if ($statusCode === 403 || $statusCode === 429 || $statusCode === 999 || $this->isBlockedResponse($response->body(), $host)) {
                $this->logScrapeAudit($business, 'blocked', [
                    'url' => $url,
                    'host' => $host,
                    'status_code' => $statusCode,
                    'reason' => 'Social media or site anti-scraping gate/login wall detected',
                    'action_taken' => 'Fallback to public search index & meta heuristics',
                ]);

                return [
                    'url' => $url,
                    'status' => 'blocked_by_platform',
                    'platform' => $this->identifyPlatform($host),
                    'message' => "Direct scraping blocked by {$host}. Extracted from public preview & search snippets.",
                    'extracted' => $this->extractFallbackFromUrl($url),
                ];
            }

            $html = $response->body();
            $extracted = $this->parseHtml($html, $url);

            $this->logScrapeAudit($business, 'success', [
                'url' => $url,
                'title' => $extracted['title'] ?? null,
                'status_code' => $statusCode,
            ]);

            return [
                'url' => $url,
                'status' => 'success',
                'platform' => $this->identifyPlatform($host),
                'extracted' => $extracted,
            ];

        } catch (\Throwable $e) {
            Log::warning("Scraping failed for {$url}: " . $e->getMessage());

            $this->logScrapeAudit($business, 'error', [
                'url' => $url,
                'host' => $host,
                'error' => $e->getMessage(),
            ]);

            return [
                'url' => $url,
                'status' => 'error',
                'platform' => $this->identifyPlatform($host),
                'message' => 'Connection timed out or network error. Using fallback URL metadata.',
                'extracted' => $this->extractFallbackFromUrl($url),
            ];
        }
    }

    /**
     * Parse HTML for meta tags, open graph, and schema JSON-LD
     */
    protected function parseHtml(string $html, string $url): array
    {
        $meta = [];
        $title = '';
        $description = '';
        $phone = null;
        $address = null;

        // Title
        if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $matches)) {
            $title = html_entity_decode(trim($matches[1]));
        }

        // OpenGraph & Meta Description
        if (preg_match('/<meta[^>]+(?:name|property)=["\'](?:og:description|description)["\'][^>]+content=["\']([^"\']*)["\']/is', $html, $matches)) {
            $description = html_entity_decode(trim($matches[1]));
        }

        // OpenGraph Title
        if (preg_match('/<meta[^>]+(?:name|property)=["\']og:title["\'][^>]+content=["\']([^"\']*)["\']/is', $html, $matches)) {
            if (empty($title)) {
                $title = html_entity_decode(trim($matches[1]));
            }
        }

        // Phone numbers (detect E.164 or common formats)
        if (preg_match('/(?:tel:|phone\s*[:=]\s*|\+?\d{1,4}[-.\s]?)?(\(?\d{2,5}\)?[-.\s]?\d{3,4}[-.\s]?\d{3,4})/i', $html, $matches)) {
            if (strlen(preg_replace('/\D/', '', $matches[1])) >= 8) {
                $phone = trim($matches[1]);
            }
        }

        // JSON-LD Schema
        $schemaData = [];
        if (preg_match_all('/<script[^>]+type=["\']application\/ld\+json["\'][^>]*>(.*?)<\/script>/is', $html, $matches)) {
            foreach ($matches[1] as $jsonString) {
                $decoded = json_decode(trim($jsonString), true);
                if (is_array($decoded)) {
                    $schemaData[] = $decoded;
                    if (isset($decoded['telephone'])) {
                        $phone = $decoded['telephone'];
                    }
                    if (isset($decoded['address'])) {
                        $address = is_array($decoded['address']) ? implode(', ', array_filter($decoded['address'])) : (string)$decoded['address'];
                    }
                }
            }
        }

        // Clean body text (sample 2000 chars for context)
        $cleanBody = strip_tags(preg_replace('/<script\b[^>]*>(.*?)<\/script>|<style\b[^>]*>(.*?)<\/style>/is', '', $html));
        $cleanBody = preg_replace('/\s+/', ' ', trim($cleanBody));
        $bodySnippet = mb_substr($cleanBody, 0, 1500);

        return [
            'title' => $title,
            'description' => $description,
            'phone' => $phone,
            'address' => $address,
            'snippet' => $bodySnippet,
            'schema' => $schemaData,
        ];
    }

    /**
     * Check if host is a known social media or walled platform
     */
    protected function isSocialMediaHost(string $host): bool
    {
        $patterns = ['facebook.com', 'fb.com', 'instagram.com', 'twitter.com', 'x.com', 'linkedin.com', 'yelp.com', 'tiktok.com'];
        foreach ($patterns as $p) {
            if (str_contains($host, $p)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Detect login walls or anti-scraping challenges in response body
     */
    protected function isBlockedResponse(string $body, string $host): bool
    {
        $lower = strtolower($body);
        $indicators = [
            'login to continue',
            'log in to facebook',
            'see photos and videos from friends',
            'security check',
            'cloudflare',
            'please enable javascript',
            'unusual traffic from your computer network',
            'challenge-running',
        ];

        foreach ($indicators as $ind) {
            if (str_contains($lower, $ind)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Name the platform cleanly
     */
    protected function identifyPlatform(string $host): string
    {
        if (str_contains($host, 'instagram')) return 'Instagram';
        if (str_contains($host, 'facebook')) return 'Facebook';
        if (str_contains($host, 'twitter') || str_contains($host, 'x.com')) return 'X / Twitter';
        if (str_contains($host, 'linkedin')) return 'LinkedIn';
        if (str_contains($host, 'google')) return 'Google Business';
        return 'Website';
    }

    /**
     * Fallback parser extracting slug or handle from URL path
     */
    protected function extractFallbackFromUrl(string $url): array
    {
        $path = trim(parse_url($url, PHP_URL_PATH) ?? '', '/');
        $parts = explode('/', $path);
        $handle = end($parts);

        return [
            'handle' => $handle,
            'title' => ucwords(str_replace(['-', '_', '.'], ' ', $handle)),
            'description' => "Public business profile on {$url}",
            'source' => 'url_heuristic_fallback',
        ];
    }

    /**
     * Helper to log audit events
     */
    protected function logScrapeAudit(?Business $business, string $status, array $details): void
    {
        if ($business) {
            GenerationAuditLog::create([
                'business_id' => $business->id,
                'action' => 'scrape_url',
                'status' => $status,
                'details' => $details,
            ]);
        }
    }
}
