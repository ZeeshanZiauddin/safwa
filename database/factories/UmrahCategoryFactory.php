<?php

namespace Database\Factories;

use App\Models\UmrahCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<UmrahCategory>
 */
class UmrahCategoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Economy',
            'Standard',
            'Premium',
            'Ramadan Umrah',
            'Family Umrah',
            'Luxury 5-Star',
            'Group Umrah',
        ]).' '.fake()->unique()->numberBetween(1, 999);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'tagline' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
