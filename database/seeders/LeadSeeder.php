<?php

namespace Database\Seeders;

use App\Models\Lead;
use Illuminate\Database\Seeder;

class LeadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Lead::factory()->count(3)->flights()->create();
        Lead::factory()->count(3)->umrah()->create();
        Lead::factory()->count(2)->contactForm()->create();
    }
}
