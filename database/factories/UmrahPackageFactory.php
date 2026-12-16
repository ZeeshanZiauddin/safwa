<?php

namespace Database\Factories;

use App\Models\UmrahCategory;
use App\Models\UmrahPackage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<UmrahPackage>
 */
class UmrahPackageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true).' Umrah Package';

        return [
            'umrah_category_id' => UmrahCategory::factory(),
            'title' => Str::title($title),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 999),
            'badge_text' => 'POPULAR CHOICE',
            'status_label' => 'Enquiry Open',
            'short_description' => 'Thoughtfully arranged Umrah package with comfortable Makkah and Madinah accommodation, visa support, and ground transport.',
            'price' => fake()->randomElement([995, 1295, 1695]),
            'currency' => 'GBP',
            'price_label' => 'Per Person',
            'price_note' => 'Price depends on travel dates and room occupancy.',
            'duration' => fake()->randomElement(['7 Nights', '10 Nights', '14 Nights']),
            'dates_label' => 'Flexible Dates',
            'location_label' => 'Makkah & Madinah',
            'accommodation_summary' => '4 & 5-Star Hotels',
            'departure_cities' => 'London, Manchester & Birmingham',
            'travelers_label' => 'Family / Individual',
            'overview' => '<p>Experience a spiritually uplifting Umrah journey with dedicated guidance from departure to return.</p>',
            'note_title' => 'Personalized Package Options',
            'note_body' => 'Final hotel selections, flights, and room sharing can be tailored to your group requirements.',
            'features' => [
                'Selected Makkah & Madinah hotels',
                'Return flight arrangement assistance',
                'Umrah visa processing',
                'Air-conditioned ground transfers',
            ],
            'makkah_hotel_name' => 'Swissotel Al Maqam Makkah',
            'makkah_hotel_rating' => 5,
            'makkah_nights' => 7,
            'makkah_distance' => '100m from Masjid al-Haram',
            'makkah_hotel_description' => 'Direct access to the Haram courtyard with modern family rooms and daily breakfast.',
            'madinah_hotel_name' => 'Anwar Al Madinah Movenpick',
            'madinah_hotel_rating' => 5,
            'madinah_nights' => 7,
            'madinah_distance' => '50m from Masjid an-Nabawi',
            'madinah_hotel_description' => 'Steps from the Prophet\'s Mosque with spacious suites and attentive hospitality.',
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (): array => [
            'is_featured' => true,
        ]);
    }

    public function quoteOnly(): static
    {
        return $this->state(fn (): array => [
            'price' => null,
            'price_label' => 'Request a Quote',
        ]);
    }
}
