<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Website;
use App\Models\WebsiteSection;
use Tests\TestCase;

class WebsiteBuilderTest extends TestCase
{
    public function test_dashboard_renders_and_lists_websites(): void
    {
        $response = $this->get(route('builder.index'));
        $response->assertStatus(200);
        $response->assertSee('AI Builds My Website');
        $response->assertSee('One-Click Real Business Demos');
    }

    public function test_create_page_renders_with_form_fields(): void
    {
        $response = $this->get(route('builder.create'));
        $response->assertStatus(200);
        $response->assertSee('Business Identification');
        $response->assertSee('Share what you have');
    }

    public function test_can_generate_website_from_inputs(): void
    {
        $payload = [
            'business_name' => 'Metro Auto Repair',
            'city' => 'Denver, CO',
            'phone' => '+1 (303) 555-0144',
            'email' => 'service@metroauto.com',
            'address' => '1420 Colfax Ave, Denver, CO 80218',
        ];

        $response = $this->post(route('builder.store'), $payload);
        $response->assertRedirect();

        $business = Business::where('name', 'Metro Auto Repair')->first();
        $this->assertNotNull($business);
        $this->assertNotNull($business->website);

        // Verify sections generated
        $sectionsCount = $business->website->sections()->count();
        $this->assertGreaterThanOrEqual(8, $sectionsCount);
    }

    public function test_editor_renders_for_existing_website(): void
    {
        $website = Website::first();
        if (!$website) {
            $this->markTestSkipped('No website seeded.');
        }

        $response = $this->get(route('builder.edit', $website->id));
        $response->assertStatus(200);
        $response->assertSee($website->title);
        $response->assertSee('Golden Rule: Verified Facts Only');
    }

    public function test_can_update_section_content(): void
    {
        $section = WebsiteSection::first();
        if (!$section) {
            $this->markTestSkipped('No section found.');
        }

        $response = $this->postJson(route('builder.section.update', $section->id), [
            'title' => 'Updated Custom Section Title',
            'subtitle' => 'Updated Custom Subtitle',
            'content' => $section->content,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertEquals('Updated Custom Section Title', $section->fresh()->title);
    }

    public function test_can_toggle_section_visibility(): void
    {
        $section = WebsiteSection::first();
        if (!$section) {
            $this->markTestSkipped('No section found.');
        }

        $originalVisibility = $section->is_visible;

        $response = $this->postJson(route('builder.section.toggle', $section->id));
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertEquals(!$originalVisibility, $section->fresh()->is_visible);
    }

    public function test_can_update_website_theme(): void
    {
        $website = Website::first();
        if (!$website) {
            $this->markTestSkipped('No website found.');
        }

        $response = $this->postJson(route('builder.theme.update', $website->id), [
            'theme' => 'corporate',
            'primary_color' => '#1e3a8a',
            'secondary_color' => '#f59e0b',
            'font_family' => 'Poppins, sans-serif',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertEquals('corporate', $website->fresh()->theme);
    }

    public function test_can_publish_and_unpublish_website(): void
    {
        $website = Website::first();
        if (!$website) {
            $this->markTestSkipped('No website found.');
        }

        // Publish
        $response = $this->postJson(route('builder.publish', $website->id));
        $response->assertStatus(200);
        $this->assertTrue($website->fresh()->is_published);

        // Unpublish
        $response = $this->postJson(route('builder.unpublish', $website->id));
        $response->assertStatus(200);
        $this->assertFalse($website->fresh()->is_published);
    }
}
