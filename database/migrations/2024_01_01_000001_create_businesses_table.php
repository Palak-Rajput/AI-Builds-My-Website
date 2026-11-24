<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('category')->nullable();
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->string('website_url')->nullable();
            $table->text('google_maps_url')->nullable();
            $table->json('social_links')->nullable();
            $table->json('opening_hours')->nullable();
            $table->json('raw_inputs')->nullable();
            $table->json('extracted_data')->nullable();
            $table->json('facts_manifest')->nullable();
            $table->json('conflicts')->nullable();
            $table->boolean('has_unresolved_conflicts')->default(false);
            $table->boolean('is_disambiguated')->default(true);
            $table->string('status')->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
