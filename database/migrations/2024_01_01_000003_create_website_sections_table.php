<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('website_id')->constrained('websites')->cascadeOnDelete();
            $table->string('section_type'); // hero, about, services, pricing, features, gallery, testimonials, contact, faq, hours, cta
            $table->integer('order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->json('content'); // structured data for the section
            $table->json('style_config')->nullable(); // alignment, bg_color, layout_variant
            $table->text('ai_generation_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_sections');
    }
};
