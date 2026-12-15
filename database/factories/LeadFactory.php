<?php

namespace Database\Factories;

use App\LeadFormType;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lead>
 */
class LeadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'form_type' => fake()->randomElement(LeadFormType::cases()),
            'submitted_at' => now(),
            'page_url' => url('/'),
            'data' => [
                'departure' => fake()->city(),
                'destination' => fake()->city(),
                'departure_date' => now()->addWeeks(2)->toDateString(),
                'passengers' => '2',
            ],
        ];
    }

    public function flights(): static
    {
        return $this->state(fn (array $attributes): array => [
            'form_type' => LeadFormType::Flights,
            'page_url' => url('/'),
            'data' => [
                'name' => fake()->name(),
                'email' => fake()->safeEmail(),
                'phone' => '+92 300 1234567',
                'departure' => 'Lahore',
                'destination' => 'Jeddah',
                'departure_date' => now()->addDays(14)->toDateString(),
                'return_date' => now()->addDays(28)->toDateString(),
                'passengers' => '2',
            ],
        ]);
    }

    public function umrah(): static
    {
        return $this->state(fn (array $attributes): array => [
            'form_type' => LeadFormType::Umrah,
            'page_url' => url('/'),
            'data' => [
                'name' => fake()->name(),
                'email' => fake()->safeEmail(),
                'phone' => '+92 300 7654321',
                'package' => 'Premium Umrah',
                'city' => 'Lahore',
                'travel_date' => now()->addDays(20)->toDateString(),
                'travelers' => '2 Persons',
            ],
        ]);
    }

    public function contactForm(): static
    {
        return $this->state(fn (array $attributes): array => [
            'form_type' => LeadFormType::ContactForm,
            'page_url' => url('/contact-us'),
            'data' => [
                'name' => fake()->name(),
                'email' => fake()->safeEmail(),
                'phone' => '+92 300 1234567',
                'subject' => 'General Inquiry',
                'message' => fake()->sentence(),
            ],
        ]);
    }

    public function others(): static
    {
        return $this->state(fn (array $attributes): array => [
            'form_type' => LeadFormType::Others,
            'page_url' => url('/'),
            'data' => [
                'notes' => fake()->sentence(),
            ],
        ]);
    }
}
