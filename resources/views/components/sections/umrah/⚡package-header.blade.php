<?php

use App\Models\UmrahPackage;
use Livewire\Component;

new class extends Component
{
    public ?UmrahPackage $package = null;
};
?>

<section class="bg-white border border-[#eae6dc] rounded-2xl p-6 md:p-9 shadow-sm">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">

        <span class="inline-flex items-center gap-2 bg-[#f6f0e4] text-[#9b793e] px-4 py-2 rounded-full text-xs font-semibold tracking-wider uppercase">
            <i class="fa-solid fa-kaaba"></i>
            {{ $package?->category?->name ? $package->category->name.' Umrah' : 'UMRAH PACKAGE' }}
        </span>
        <span class="bg-green-50 text-green-700 px-4 py-2 rounded-full text-xs font-semibold">
            {{ $package?->status_label ?: 'Enquiry Open' }}
        </span>

    </div>

    <h2 class="text-3xl md:text-4xl font-semibold leading-tight text-[#303b32] mb-5">
        {{ $package?->title ?? 'Premium Umrah Package 2026' }}
    </h2>

    <p class="text-gray-500 text-sm md:text-base leading-8 max-w-2xl mb-7">
        {{ $package?->short_description ?: 'Plan your blessed Umrah journey with Safwa Travel. Explore accommodation options and personalized travel assistance.' }}
    </p>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 border-t border-gray-100 pt-6">

        <div class="flex items-center gap-3 text-sm text-gray-600">
            <i class="fa-regular fa-calendar text-[#b18a48]"></i>
            {{ $package?->dates_label ?: 'Flexible Dates' }}
        </div>

        <div class="flex items-center gap-3 text-sm text-gray-600">
            <i class="fa-solid fa-moon text-[#b18a48]"></i>
            {{ $package?->duration ?: 'Duration On Request' }}
        </div>

        <div class="flex items-center gap-3 text-sm text-gray-600">
            <i class="fa-solid fa-location-dot text-[#b18a48]"></i>
            {{ $package?->location_label ?: 'Makkah & Madinah' }}
        </div>

    </div>
</section>