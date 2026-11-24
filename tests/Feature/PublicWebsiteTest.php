<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\Website;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    public function test_can_view_published_website(): void
    {
        $website = Website::where('slug', 'apex-dental-chicago')->first();
        if (!$website) {
            $this->markTestSkipped('Seed data not loaded.');
        }

        $website->update(['is_published' => true]);
        $initialViews = $website->fresh()->views_count;

        $response = $this->get(route('public.site', $website->slug));
        $response->assertStatus(200);
        $response->assertSee('Apex Dental Care');
        $response->assertSee('Magnificent Mile');
        $response->assertSee('Request an Appointment');

        // Verify view count incremented
        $this->assertEquals($initialViews + 1, $website->fresh()->views_count);
    }

    public function test_can_submit_contact_inquiry_on_public_site(): void
    {
        $website = Website::where('slug', 'apex-dental-chicago')->first();
        if (!$website) {
            $this->markTestSkipped('Seed data not loaded.');
        }

        $payload = [
            'name' => 'Dr. Robert Harrison',
            'email' => 'robert.h@example.com',
            'phone' => '+1 (312) 555-9011',
            'service_requested' => 'Comprehensive Exam & Cleaning',
            'message' => 'Hello, I would like to schedule an initial consultation.',
        ];

        $response = $this->post(route('public.inquiry', $website->slug), $payload);
        $response->assertSessionHas('inquiry_success');

        $inquiry = Inquiry::where('email', 'robert.h@example.com')->first();
        $this->assertNotNull($inquiry);
        $this->assertEquals('Comprehensive Exam & Cleaning', $inquiry->service_requested);
        $this->assertEquals($website->id, $inquiry->website_id);
    }
}
