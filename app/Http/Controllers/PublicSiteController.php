<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Website;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    /**
     * Display the public website
     */
    public function show(Request $request, string $slug): View
    {
        $website = Website::where('slug', $slug)
            ->with(['business.media', 'visibleSections'])
            ->firstOrFail();

        // Increment views if accessed as published site
        if ($website->is_published && !$request->has('preview')) {
            $website->increment('views_count');
        }

        $business = $website->business;
        $sections = $website->visibleSections;
        $isPreview = $request->boolean('preview');

        // Build JSON-LD Schema
        $schemaJson = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => $business->name,
            'description' => $business->description ?: $business->tagline,
            'url' => route('public.site', $website->slug),
            'telephone' => $business->phone,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $business->address,
                'addressLocality' => $business->city,
            ],
            'openingHours' => $this->formatSchemaHours($business->opening_hours),
        ];

        return view('public.site', compact('website', 'business', 'sections', 'isPreview', 'schemaJson'));
    }

    /**
     * Submit an inquiry / lead from the public contact form
     */
    public function submitInquiry(Request $request, string $slug): JsonResponse|RedirectResponse
    {
        $website = Website::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'service_requested' => 'nullable|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $inquiry = Inquiry::create([
            'website_id' => $website->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'service_requested' => $validated['service_requested'] ?? null,
            'message' => $validated['message'],
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your message has been received. Our team will contact you shortly.',
                'inquiry_id' => $inquiry->id,
            ]);
        }

        return back()->with('inquiry_success', 'Thank you! Your message has been received. Our team will contact you shortly.');
    }

    /**
     * Format opening hours for JSON-LD schema
     */
    protected function formatSchemaHours(?array $hours): array
    {
        if (empty($hours)) {
            return ['Mo-Fr 09:00-18:00', 'Sa 10:00-16:00'];
        }

        $formatted = [];
        foreach ($hours as $day => $time) {
            $formatted[] = "{$day}: {$time}";
        }
        return $formatted;
    }
}
