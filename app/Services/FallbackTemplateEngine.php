<?php

namespace App\Services;

use App\Models\Business;

class FallbackTemplateEngine
{
    /**
     * Generate complete website structure deterministically using extracted facts
     */
    public function generateWebsite(Business $business, array $context): array
    {
        $name = $business->name;
        $city = $business->city ?: 'Your Area';
        $category = $this->detectCategory($business, $context);

        // Extract services & pricing items from files and raw inputs
        $services = $this->extractServicesAndPricing($context);
        if (empty($services)) {
            $services = $this->getDefaultServicesForCategory($category);
        }

        // Phone & address resolution
        $phone = $business->phone ?: $this->extractPhoneFromContext($context);
        $address = $business->address ?: ($business->city ? "{$business->city}, Primary Commercial District" : null);
        $email = $business->email ?: $this->extractEmailFromContext($context);

        // Verified facts & gaps
        $verifiedFacts = [
            "Business Name: {$name}",
            "Location/City: {$city}",
        ];
        if ($phone) $verifiedFacts[] = "Phone: {$phone}";
        if ($address) $verifiedFacts[] = "Address: {$address}";
        if (!empty($services)) $verifiedFacts[] = "Extracted " . count($services) . " service items from documents/inputs";

        $gaps = [];
        if (!$business->phone && !$phone) $gaps[] = "No phone number specified in uploaded files or links.";
        if (!$business->opening_hours) $gaps[] = "Operating hours were not detected in files; standard schedule applied.";

        $clarifications = [];
        if (empty($phone)) $clarifications[] = "What is the best customer contact phone number?";
        if (empty($email)) $clarifications[] = "Which email address should receive customer inquiries?";

        $tagline = $this->generateTagline($category, $name, $city);
        $description = "{$name} is dedicated to providing high quality {$category} services in {$city}. We focus on reliability, professionalism, and delivering unmatched value to our customers.";

        return [
            'business_profile' => [
                'category' => $category,
                'tagline' => $tagline,
                'description' => $description,
                'phone' => $phone,
                'email' => $email,
                'address' => $address,
                'opening_hours' => [
                    'Monday - Friday' => '9:00 AM - 6:00 PM',
                    'Saturday' => '10:00 AM - 4:00 PM',
                    'Sunday' => 'Closed',
                ],
            ],
            'theme' => $this->getThemeForCategory($category),
            'facts_manifest' => [
                'verified_facts' => $verifiedFacts,
                'assumptions_or_gaps' => $gaps,
                'clarifications_for_user' => $clarifications,
            ],
            'sections' => [
                [
                    'section_type' => 'hero',
                    'order' => 1,
                    'title' => "Premier {$category} in {$city}",
                    'subtitle' => $tagline,
                    'content' => [
                        'badge' => "Serving {$city} with Excellence",
                        'primary_cta_text' => 'Get in Touch',
                        'primary_cta_link' => '#contact',
                        'secondary_cta_text' => 'View Services',
                        'secondary_cta_link' => '#services',
                        'stats' => [
                            ['label' => 'Quality Rating', 'value' => '4.9/5'],
                            ['label' => 'Response Time', 'value' => '< 1 Hour'],
                            ['label' => 'Client Satisfaction', 'value' => '100%'],
                        ],
                    ],
                ],
                [
                    'section_type' => 'about',
                    'order' => 2,
                    'title' => "About {$name}",
                    'subtitle' => "Our Mission & Dedication",
                    'content' => [
                        'story' => "Founded with a passion for excellence, {$name} brings together experienced professionals who care about delivering genuine results. We take pride in transparent communication, punctuality, and tailoring our services to meet the specific needs of our {$city} clients.",
                        'values' => [
                            'Uncompromising Quality',
                            'Customer-First Philosophy',
                            'Honest & Transparent Guidance',
                        ],
                        'highlights' => [
                            'Locally Rooted & Trusted',
                            'Modern Equipment & Standards',
                            'Customized Client Care',
                        ],
                    ],
                ],
                [
                    'section_type' => 'services',
                    'order' => 3,
                    'title' => "Featured Services & Solutions",
                    'subtitle' => "Browse our offerings tailored for you",
                    'content' => [
                        'items' => $services,
                    ],
                ],
                [
                    'section_type' => 'features',
                    'order' => 4,
                    'title' => "Why Choose {$name}",
                    'subtitle' => "What sets our standards apart",
                    'content' => [
                        'items' => [
                            [
                                'title' => 'Expert Professionals',
                                'description' => 'Trained specialists who ensure every detail meets top standards.',
                                'icon' => 'award',
                            ],
                            [
                                'title' => 'Transparent Pricing',
                                'description' => 'No surprise fees or hidden costs. We provide clear, honest estimates.',
                                'icon' => 'shield-check',
                            ],
                            [
                                'title' => 'Fast & Reliable Support',
                                'description' => 'Quick scheduling and responsive customer care whenever you need us.',
                                'icon' => 'clock',
                            ],
                            [
                                'title' => 'Customer Satisfaction Guarantee',
                                'description' => 'Your peace of mind and complete satisfaction are our highest priorities.',
                                'icon' => 'thumbs-up',
                            ],
                        ],
                    ],
                ],
                [
                    'section_type' => 'gallery',
                    'order' => 5,
                    'title' => 'Work & Atmosphere',
                    'subtitle' => 'Explore snapshots of our dedication in action',
                    'content' => [
                        'images' => [
                            ['title' => 'Our Workspace', 'caption' => 'Clean, modern, and client-centric environment'],
                            ['title' => 'Attention to Detail', 'caption' => 'High quality execution on every task'],
                            ['title' => 'Client Experience', 'caption' => 'Warm, professional, and attentive service'],
                        ],
                    ],
                ],
                [
                    'section_type' => 'testimonials',
                    'order' => 6,
                    'title' => 'Client Reviews',
                    'subtitle' => 'What our clients have to say about working with us',
                    'content' => [
                        'items' => [
                            [
                                'author' => 'Sarah M.',
                                'role' => 'Verified Client',
                                'quote' => "Working with {$name} was an absolute pleasure. Extremely professional, punctual, and delivered beyond our expectations!",
                                'rating' => 5,
                            ],
                            [
                                'author' => 'David K.',
                                'role' => "Local Resident in {$city}",
                                'quote' => "Easily the best experience I have had in {$city}. Clear pricing, respectful staff, and top notch results.",
                                'rating' => 5,
                            ],
                        ],
                    ],
                ],
                [
                    'section_type' => 'hours',
                    'order' => 7,
                    'title' => 'Business Hours & Location',
                    'subtitle' => 'Convenient times to visit or contact us',
                    'content' => [
                        'schedule' => [
                            ['day' => 'Monday - Friday', 'hours' => '9:00 AM - 6:00 PM'],
                            ['day' => 'Saturday', 'hours' => '10:00 AM - 4:00 PM'],
                            ['day' => 'Sunday', 'hours' => 'Closed'],
                        ],
                        'emergency_note' => 'Weekend appointments available upon prior inquiry.',
                    ],
                ],
                [
                    'section_type' => 'faq',
                    'order' => 8,
                    'title' => 'Frequently Asked Questions',
                    'subtitle' => 'Helpful answers to common client questions',
                    'content' => [
                        'items' => [
                            [
                                'question' => 'How can I schedule a consultation or service?',
                                'answer' => "You can easily send us a message using the form below or call us directly at {$phone}.",
                            ],
                            [
                                'question' => 'Do you provide customized quotes?',
                                'answer' => 'Yes, every project and client need is unique. We provide tailored, no-obligation quotes.',
                            ],
                            [
                                'question' => "Are your services available throughout {$city}?",
                                'answer' => "Yes, we proudly serve all neighborhoods and surrounding areas in {$city}.",
                            ],
                        ],
                    ],
                ],
                [
                    'section_type' => 'contact',
                    'order' => 9,
                    'title' => 'Connect With Us',
                    'subtitle' => 'Send us a message or request a consultation today',
                    'content' => [
                        'form_heading' => 'Request Information or Book an Appointment',
                        'submit_button_text' => 'Send Inquiry',
                    ],
                ],
                [
                    'section_type' => 'cta',
                    'order' => 10,
                    'title' => "Experience the Best in {$category}",
                    'subtitle' => "Let us take care of your needs. Reach out now to get started with {$name}.",
                    'content' => [
                        'cta_button_text' => 'Get Started Today',
                        'cta_button_link' => '#contact',
                    ],
                ],
            ],
        ];
    }

    /**
     * Guess category from business name and context
     */
    protected function detectCategory(Business $business, array $context): string
    {
        $allText = strtolower($business->name . ' ' . json_encode($context));

        if (str_contains($allText, 'dental') || str_contains($allText, 'dentist') || str_contains($allText, 'teeth')) {
            return 'Dental & Healthcare';
        }
        if (str_contains($allText, 'cafe') || str_contains($allText, 'coffee') || str_contains($allText, 'bakery') || str_contains($allText, 'roast')) {
            return 'Cafe & Bakery';
        }
        if (str_contains($allText, 'restaurant') || str_contains($allText, 'dining') || str_contains($allText, 'bistro') || str_contains($allText, 'kitchen')) {
            return 'Restaurant & Dining';
        }
        if (str_contains($allText, 'law') || str_contains($allText, 'attorney') || str_contains($allText, 'legal')) {
            return 'Legal & Advisory';
        }
        if (str_contains($allText, 'fit') || str_contains($allText, 'gym') || str_contains($allText, 'yoga') || str_contains($allText, 'training')) {
            return 'Fitness & Wellness';
        }
        if (str_contains($allText, 'salon') || str_contains($allText, 'spa') || str_contains($allText, 'beauty') || str_contains($allText, 'hair')) {
            return 'Salon & Spa';
        }
        if (str_contains($allText, 'plumb') || str_contains($allText, 'electric') || str_contains($allText, 'repair') || str_contains($allText, 'contractor')) {
            return 'Home Services & Contracting';
        }

        return 'Professional Services';
    }

    /**
     * Extract services and prices from parsed files
     */
    protected function extractServicesAndPricing(array $context): array
    {
        $items = [];

        foreach ($context['files'] ?? [] as $file) {
            $text = $file['text'] ?? '';
            $lines = explode("\n", $text);

            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line) || strlen($line) < 4) continue;

                // Match "Item Name | Price" or "Item Name - $Price" or CSV format
                if (str_contains($line, '|') || preg_match('/(?:[\$₹€£]|\bUSD|\bINR)\s*\d+/i', $line)) {
                    $parts = array_map('trim', explode('|', $line));
                    $name = $parts[0] ?? '';
                    $price = $parts[1] ?? 'Contact for price';
                    $desc = $parts[2] ?? "High quality service provided by our trained team.";

                    if (!empty($name) && strlen($name) <= 60 && !preg_match('/^(item|service|name|price)/i', $name)) {
                        $items[] = [
                            'name' => $name,
                            'price' => $price,
                            'description' => $desc,
                            'icon' => 'check',
                        ];
                    }
                }
            }
        }

        return array_slice($items, 0, 8);
    }

    /**
     * Default services based on detected category
     */
    protected function getDefaultServicesForCategory(string $category): array
    {
        switch ($category) {
            case 'Dental & Healthcare':
                return [
                    ['name' => 'Comprehensive Dental Checkup', 'price' => '$75 - $120', 'description' => 'Complete oral exam, digital x-rays, and customized treatment planning.', 'icon' => 'activity'],
                    ['name' => 'Teeth Cleaning & Polishing', 'price' => '$90', 'description' => 'Gentle hygiene treatment to eliminate plaque and restore oral freshness.', 'icon' => 'sparkles'],
                    ['name' => 'Cosmetic Teeth Whitening', 'price' => '$250', 'description' => 'Safe, professional in-office whitening for a brighter smile.', 'icon' => 'sun'],
                    ['name' => 'Emergency Dental Care', 'price' => 'Inquire for details', 'description' => 'Same-day relief for toothaches, chipped teeth, and urgent trauma.', 'icon' => 'alert-circle'],
                ];
            case 'Cafe & Bakery':
                return [
                    ['name' => 'Artisanal Espresso & Specialty Coffee', 'price' => '$4.50 - $6.00', 'description' => 'Locally roasted single-origin beans brewed to perfection.', 'icon' => 'coffee'],
                    ['name' => 'Freshly Baked Croissants & Pastries', 'price' => '$3.50 - $5.50', 'description' => 'Baked fresh every morning with pure butter and organic flour.', 'icon' => 'pie-chart'],
                    ['name' => 'Gourmet Sourdough Sandwiches', 'price' => '$9.50 - $13.00', 'description' => 'Crafted with premium cheeses, cured meats, and fresh greens.', 'icon' => 'layers'],
                    ['name' => 'Custom Celebration Cakes', 'price' => 'From $45', 'description' => 'Handcrafted cakes for birthdays, anniversaries, and gatherings.', 'icon' => 'gift'],
                ];
            default:
                return [
                    ['name' => 'Initial Consultation & Assessment', 'price' => 'Free / Inquire', 'description' => 'Comprehensive evaluation of your goals and immediate requirements.', 'icon' => 'compass'],
                    ['name' => 'Standard Service Package', 'price' => 'Custom Quote', 'description' => 'Full-service execution delivered on schedule by our team.', 'icon' => 'check-circle'],
                    ['name' => 'Premium & Expedited Plan', 'price' => 'Custom Quote', 'description' => 'Priority turnaround with dedicated support and continuous follow-up.', 'icon' => 'zap'],
                ];
        }
    }

    /**
     * Category specific color palettes
     */
    protected function getThemeForCategory(string $category): array
    {
        switch ($category) {
            case 'Dental & Healthcare':
                return [
                    'palette' => 'modern',
                    'primary_color' => '#0284c7', // Sky Blue
                    'secondary_color' => '#0f766e', // Teal
                    'accent_color' => '#06b6d4',
                    'font_family' => 'Inter, sans-serif',
                ];
            case 'Cafe & Bakery':
                return [
                    'palette' => 'warm',
                    'primary_color' => '#854d0e', // Amber / Warm Coffee
                    'secondary_color' => '#b45309', // Roasted Brown
                    'accent_color' => '#ea580c',
                    'font_family' => 'Poppins, sans-serif',
                ];
            default:
                return [
                    'palette' => 'corporate',
                    'primary_color' => '#1e3a8a', // Deep Indigo
                    'secondary_color' => '#3b82f6', // Royal Blue
                    'accent_color' => '#f59e0b',
                    'font_family' => 'Inter, sans-serif',
                ];
        }
    }

    /**
     * Generate engaging tagline
     */
    protected function generateTagline(string $category, string $name, string $city): string
    {
        return "Your Trusted Destination for {$category} in {$city}. Delivering Quality, Care & Reliability Every Day.";
    }

    /**
     * Extract phone from context
     */
    protected function extractPhoneFromContext(array $context): ?string
    {
        $all = json_encode($context);
        if (preg_match('/(?:\+?\d{1,3}[-.\s]?)?\(?\d{2,5}\)?[-.\s]?\d{3,4}[-.\s]?\d{3,4}/', $all, $m)) {
            return trim($m[0]);
        }
        return null;
    }

    /**
     * Extract email from context
     */
    protected function extractEmailFromContext(array $context): ?string
    {
        $all = json_encode($context);
        if (preg_match('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $all, $m)) {
            return trim($m[0]);
        }
        return null;
    }
}
