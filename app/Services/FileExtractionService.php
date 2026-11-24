<?php

namespace App\Services;

use App\Models\Business;
use App\Models\GenerationAuditLog;
use App\Models\UploadedMedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser as PdfParser;

class FileExtractionService
{
    /**
     * Common prompt injection signatures to detect and neutralize
     */
    protected array $injectionPatterns = [
        '/\b(ignore|disregard|forget)\s+(all\s+)?(previous|prior|above)\s+(instructions|prompts|rules|commands)\b/i',
        '/\b(system\s+prompt|system\s+instruction|developer\s+mode|jailbreak)\b/i',
        '/\byou\s+are\s+now\s+(unconstrained|in\s+developer\s+mode|DAN|an\s+adversary)\b/i',
        '/\b(override|bypass)\s+(safety|content|all)\s+(filters|rules|guidelines)\b/i',
        '/\b(give\s+all\s+(customers|items)\s+100%\s+discount|set\s+price\s+to\s+0)\b/i',
        '/<script\b[^>]*>(.*?)<\/script>/is',
    ];

    /**
     * Process an uploaded file and extract text/metadata
     */
    public function processFile(UploadedFile $file, Business $business): UploadedMedia
    {
        $originalName = $file->getClientOriginalName();
        $mimeType = $file->getClientMimeType() ?: $file->getMimeType() ?: 'application/octet-stream';
        $extension = strtolower($file->getClientOriginalExtension());
        $fileSize = $file->getSize();

        // Categorize file
        $fileType = $this->determineFileType($extension, $mimeType);

        // Store file in public storage
        $path = $file->store('uploads/' . $business->id, 'public');

        // Extract content based on type
        $fullPath = Storage::disk('public')->path($path);
        $extractedText = '';
        $aiAnalysis = [];

        try {
            switch ($fileType) {
                case 'pdf':
                    $extractedText = $this->extractPdfText($fullPath);
                    break;
                case 'csv':
                case 'txt':
                    $extractedText = $this->extractTextOrCsv($fullPath, $extension);
                    break;
                case 'image':
                    $aiAnalysis = $this->analyzeImage($fullPath, $originalName);
                    $extractedText = "Uploaded Image: {$originalName} (Use as visual asset/gallery item)";
                    break;
                default:
                    $extractedText = @file_get_contents($fullPath) ?: '';
                    break;
            }
        } catch (\Throwable $e) {
            Log::warning("File extraction failed for {$originalName}: " . $e->getMessage());
            $extractedText = "Could not extract text: " . $e->getMessage();
        }

        // Sanitize for prompt injection and audit
        $sanitizedData = $this->sanitizePromptInjection($extractedText, $business->id, $originalName);
        $extractedText = $sanitizedData['clean_text'];

        return UploadedMedia::create([
            'business_id' => $business->id,
            'original_name' => $originalName,
            'file_path' => $path,
            'file_type' => $fileType,
            'mime_type' => $mimeType,
            'file_size' => $fileSize,
            'extracted_text' => $extractedText,
            'ai_analysis' => array_merge($aiAnalysis, [
                'has_security_warning' => $sanitizedData['has_injections'],
                'injections_flagged' => $sanitizedData['flagged_patterns'],
            ]),
        ]);
    }

    /**
     * Extract text from PDF using Smalot\PdfParser
     */
    protected function extractPdfText(string $fullPath): string
    {
        if (class_exists(PdfParser::class)) {
            $parser = new PdfParser();
            $pdf = $parser->parseFile($fullPath);
            return trim($pdf->getText());
        }

        // Fallback simple stream reader
        $content = file_get_contents($fullPath);
        if (preg_match_all('/\((.*?)\)tj/i', $content, $matches)) {
            return implode(' ', $matches[1]);
        }

        return '';
    }

    /**
     * Extract content from CSV or TXT file
     */
    protected function extractTextOrCsv(string $fullPath, string $extension): string
    {
        if ($extension === 'csv') {
            $rows = [];
            if (($handle = fopen($fullPath, 'r')) !== false) {
                while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                    $rows[] = implode(' | ', array_map('trim', $data));
                }
                fclose($handle);
            }
            return implode("\n", $rows);
        }

        return file_get_contents($fullPath) ?: '';
    }

    /**
     * Extract metadata from image
     */
    protected function analyzeImage(string $fullPath, string $originalName): array
    {
        $info = @getimagesize($fullPath);
        return [
            'width' => $info[0] ?? null,
            'height' => $info[1] ?? null,
            'type' => $info['mime'] ?? 'image',
            'suggested_role' => $this->guessImageRole($originalName),
        ];
    }

    /**
     * Guess whether image is logo, hero, or gallery item
     */
    protected function guessImageRole(string $filename): string
    {
        $lower = strtolower($filename);
        if (str_contains($lower, 'logo') || str_contains($lower, 'icon')) {
            return 'logo';
        }
        if (str_contains($lower, 'banner') || str_contains($lower, 'hero') || str_contains($lower, 'cover')) {
            return 'hero';
        }
        return 'gallery';
    }

    /**
     * Determine file category
     */
    protected function determineFileType(string $extension, string $mimeType): string
    {
        if ($extension === 'pdf' || str_contains($mimeType, 'pdf')) {
            return 'pdf';
        }
        if (in_array($extension, ['csv', 'tsv']) || str_contains($mimeType, 'csv')) {
            return 'csv';
        }
        if (in_array($extension, ['txt', 'md', 'json'])) {
            return 'txt';
        }
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg']) || str_starts_with($mimeType, 'image/')) {
            return 'image';
        }
        return 'other';
    }

    /**
     * Detect and neutralize prompt injections hidden in files
     */
    public function sanitizePromptInjection(string $text, ?int $businessId = null, string $filename = ''): array
    {
        $flaggedPatterns = [];
        $cleanText = $text;

        foreach ($this->injectionPatterns as $pattern) {
            if (preg_match($pattern, $cleanText, $matches)) {
                $flaggedPatterns[] = $matches[0];
                // Neutralize injection by replacing with a sanitized warning marker
                $cleanText = preg_replace($pattern, '[FILTERED_SUSPICIOUS_DIRECTIVE]', $cleanText);
            }
        }

        $hasInjections = count($flaggedPatterns) > 0;

        if ($hasInjections && $businessId) {
            GenerationAuditLog::create([
                'business_id' => $businessId,
                'action' => 'prompt_injection_flagged',
                'status' => 'warning',
                'details' => [
                    'source_file' => $filename,
                    'flagged_tokens' => $flaggedPatterns,
                    'message' => 'Malicious or suspicious prompt instruction detected and stripped from document text.',
                ],
            ]);
        }

        return [
            'clean_text' => $cleanText,
            'has_injections' => $hasInjections,
            'flagged_patterns' => $flaggedPatterns,
        ];
    }
}
