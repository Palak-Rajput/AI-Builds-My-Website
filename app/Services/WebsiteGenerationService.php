<?php

namespace App\Services;

use App\Models\Business;
use App\Models\GenerationAuditLog;
use App\Models\Website;
use App\Models\WebsiteSection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class WebsiteGenerationService
{
    public function __construct(
        protected FileExtractionService $fileExtractor,
        protected WebScrapingService $webScraper,
        protected WebSearchService $webSearcher,
        protected ConflictDetectionService $conflictDetector,
        protected GeminiAiService $geminiAi,
        protected FallbackTemplateEngine $fallbackEngine
    ) {}

    /**
     * Complete pipeline from user inputs to full database-persisted website
     */
    public function generateWebsite(array $inputs, array $uploadedFiles = []): array
    {
        return DB::transaction(function () use ($inputs, $uploadedFiles) {
            $name = trim($inputs['business_name'] ?? '');
            $city = trim($inputs['city'] ?? '');
            $slug = Str::slug($name . '-' . ($city ?: 'site') . '-' . Str::random(4));

            // 1. Create initial business record
            $business = Business::create([
                'name' => $name,
                'slug' => $slug,
                'city' => $city,
                'phone' => $inputs['phone'] ?? null,
                'email' => $inputs['email'] ?? null,
                'address' => $inputs['address'] ?? null,
                'google_maps_url' => $inputs['google_business_url'] ?? null,
                'social_links' => [
                    'facebook' => $inputs['facebook_url'] ?? null,
                    'instagram' => $inputs['instagram_url'] ?? null,
                    'linkedin' => $inputs['linkedin_url'] ?? null,
                    'website' => $inputs['website_url'] ?? null,
                ],
                'raw_inputs' => $inputs,
                'status' => 'generating',
            ]);

            // 2. Process uploaded files
            $extractedFilesData = [];
            foreach ($uploadedFiles as $file) {
                $media = $this->fileExtractor->processFile($file, $business);
                $extractedFilesData[] = [
                    'id' => $media->id,
                    'name' => $media->original_name,
                    'type' => $media->file_type,
                    'text' => $media->extracted_text,
                ];
            }

            // 3. Scrape provided links (social & Google Business)
            $scrapedData = [];
            $linksToScrape = array_filter([
                'google_maps' => $inputs['google_business_url'] ?? null,
                'facebook' => $inputs['facebook_url'] ?? null,
                'instagram' => $inputs['instagram_url'] ?? null,
                'linkedin' => $inputs['linkedin_url'] ?? null,
                'website' => $inputs['website_url'] ?? null,
            ]);

            foreach ($linksToScrape as $platformKey => $url) {
                $scrapedData[$platformKey] = $this->webScraper->scrapeUrl($url, $business);
            }

            // 4. Perform Web Search (and detect duplicate names)
            $searchResult = $this->webSearcher->searchBusiness($name, $city, $business);

            // 5. Gather sources for conflict detection
            $sourcesForConflictCheck = [
                'direct_user_input' => [
                    'phone' => $inputs['phone'] ?? null,
                    'email' => $inputs['email'] ?? null,
                    'address' => $inputs['address'] ?? null,
                ],
            ];
            foreach ($extractedFilesData as $f) {
                $sourcesForConflictCheck['file: ' . $f['name']] = [
                    'phone' => $this->extractPhoneFromString($f['text']),
                    'address' => $this->extractAddressFromString($f['text']),
                ];
            }
            foreach ($scrapedData as $key => $s) {
                if (!empty($s['extracted'])) {
                    $sourcesForConflictCheck['link: ' . $key] = [
                        'phone' => $s['extracted']['phone'] ?? null,
                        'address' => $s['extracted']['address'] ?? null,
                    ];
                }
            }

            // Detect conflicts
            $conflicts = $this->conflictDetector->detectConflicts($business, $sourcesForConflictCheck);

            // 6. Build Context for AI
            $context = [
                'files' => $extractedFilesData,
                'scraped' => $scrapedData,
                'search_results' => $searchResult['results'] ?? [],
                'inputs' => $inputs,
            ];

            // 7. Invoke Gemini AI (with graceful fallback)
            $aiResponse = $this->geminiAi->generateWebsiteStructure($business, $context);

            $websiteData = null;
            $isAiGenerated = false;

            if ($aiResponse['success'] && !empty($aiResponse['data'])) {
                $websiteData = $aiResponse['data'];
                $isAiGenerated = true;
            } else {
                Log::info("Generating website via FallbackTemplateEngine for business: {$name}");
                $websiteData = $this->fallbackEngine->generateWebsite($business, $context);
            }

            // 8. Update Business Profile with confirmed details
            $profile = $websiteData['business_profile'] ?? [];
            $business->update([
                'category' => $profile['category'] ?? $business->category,
                'tagline' => $profile['tagline'] ?? $business->tagline,
                'description' => $profile['description'] ?? $business->description,
                'phone' => $business->phone ?: ($profile['phone'] ?? null),
                'email' => $business->email ?: ($profile['email'] ?? null),
                'address' => $business->address ?: ($profile['address'] ?? null),
                'opening_hours' => $profile['opening_hours'] ?? null,
                'facts_manifest' => $websiteData['facts_manifest'] ?? null,
                'extracted_data' => $context,
                'status' => 'ready',
            ]);

            // 9. Create Website Record
            $themeData = $websiteData['theme'] ?? [];
            $website = Website::create([
                'business_id' => $business->id,
                'title' => $name . ($business->city ? " - {$business->city}" : ''),
                'slug' => $slug,
                'meta_description' => Str::limit($business->description ?: $business->tagline, 160),
                'theme' => $themeData['palette'] ?? 'modern',
                'theme_config' => [
                    'primary_color' => $themeData['primary_color'] ?? '#2563eb',
                    'secondary_color' => $themeData['secondary_color'] ?? '#0ea5e9',
                    'accent_color' => $themeData['accent_color'] ?? '#f59e0b',
                    'font_family' => $themeData['font_family'] ?? 'Inter, sans-serif',
                ],
                'is_published' => false,
                'published_url' => url("/site/{$slug}"),
            ]);

            // 10. Create Website Sections
            $sections = $websiteData['sections'] ?? [];
            foreach ($sections as $index => $sec) {
                WebsiteSection::create([
                    'website_id' => $website->id,
                    'section_type' => $sec['section_type'] ?? 'custom',
                    'order' => $sec['order'] ?? ($index + 1),
                    'is_visible' => true,
                    'title' => $sec['title'] ?? null,
                    'subtitle' => $sec['subtitle'] ?? null,
                    'content' => $sec['content'] ?? [],
                    'style_config' => $sec['style_config'] ?? [],
                    'ai_generation_notes' => $isAiGenerated ? 'Generated via Gemini 1.5' : 'Rule-Based Fallback Engine',
                ]);
            }

            GenerationAuditLog::create([
                'business_id' => $business->id,
                'action' => 'website_generation_completed',
                'status' => 'success',
                'details' => [
                    'website_id' => $website->id,
                    'sections_count' => count($sections),
                    'is_ai_generated' => $isAiGenerated,
                    'conflicts_count' => count($conflicts),
                    'disambiguation_required' => !$business->is_disambiguated,
                ],
            ]);

            return [
                'business' => $business->fresh(),
                'website' => $website->load('sections'),
                'is_ai_generated' => $isAiGenerated,
                'has_conflicts' => $business->has_unresolved_conflicts,
                'needs_disambiguation' => !$business->is_disambiguated,
            ];
        });
    }

    /**
     * Extract phone number candidate from raw text
     */
    protected function extractPhoneFromString(string $text): ?string
    {
        if (preg_match('/(?:\+?\d{1,3}[-.\s]?)?\(?\d{2,5}\)?[-.\s]?\d{3,4}[-.\s]?\d{3,4}/', $text, $m)) {
            $num = trim($m[0]);
            if (strlen(preg_replace('/\D/', '', $num)) >= 8) {
                return $num;
            }
        }
        return null;
    }

    /**
     * Extract address snippet candidate from raw text
     */
    protected function extractAddressFromString(string $text): ?string
    {
        if (preg_match('/(\d+[\w\s,]+(?:Street|St|Road|Rd|Avenue|Ave|Boulevard|Blvd|Lane|Ln|Sector|Bazaar|Market|Plaza|Floor|Building|Tower)[\w\s,]*)/i', $text, $m)) {
            $addr = trim($m[1]);
            if (strlen($addr) > 10 && strlen($addr) < 120) {
                return $addr;
            }
        }
        return null;
    }
}
