<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umrah_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umrah_category_id')
                ->nullable()
                ->constrained('umrah_categories')
                ->nullOnDelete();

            // Identity & display
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('badge_text')->nullable();
            $table->string('status_label')->default('Enquiry Open');
            $table->text('short_description')->nullable();

            // Pricing
            $table->decimal('price', 10, 2)->nullable();
            $table->string('currency', 3)->default('GBP');
            $table->string('price_label')->nullable();
            $table->string('price_note')->nullable();

            // Quick info cards
            $table->string('duration')->nullable();
            $table->string('dates_label')->nullable();
            $table->string('location_label')->nullable();
            $table->string('accommodation_summary')->nullable();
            $table->string('departure_cities')->nullable();
            $table->string('travelers_label')->nullable();

            // Overview & highlights
            $table->longText('overview')->nullable();
            $table->string('note_title')->nullable();
            $table->text('note_body')->nullable();
            $table->json('features')->nullable();

            // Makkah accommodation
            $table->string('makkah_hotel_name')->nullable();
            $table->unsignedTinyInteger('makkah_hotel_rating')->nullable();
            $table->unsignedSmallInteger('makkah_nights')->nullable();
            $table->string('makkah_distance')->nullable();
            $table->text('makkah_hotel_description')->nullable();
            $table->string('makkah_hotel_image')->nullable();

            // Madinah accommodation
            $table->string('madinah_hotel_name')->nullable();
            $table->unsignedTinyInteger('madinah_hotel_rating')->nullable();
            $table->unsignedSmallInteger('madinah_nights')->nullable();
            $table->string('madinah_distance')->nullable();
            $table->text('madinah_hotel_description')->nullable();
            $table->string('madinah_hotel_image')->nullable();

            // Media
            $table->string('featured_image')->nullable();
            $table->json('gallery')->nullable();

            // SEO overrides
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();

            // Visibility & ordering
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umrah_packages');
    }
};
