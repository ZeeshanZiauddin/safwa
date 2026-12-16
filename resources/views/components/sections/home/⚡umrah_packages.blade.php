<?php

use App\Models\UmrahPackage;
use Illuminate\Support\Collection;
use Livewire\Component;

new class extends Component
{
    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        try {
            $packages = UmrahPackage::query()
                ->active()
                ->with('category')
                ->orderByDesc('is_featured')
                ->ordered()
                ->limit(6)
                ->get();
        } catch (\Throwable) {
            $packages = new Collection;
        }

        return [
            'packages' => $packages,
        ];
    }
};
?>

<section class="packages-section section-padding">

    <div class="max-w-7xl mx-auto px-5">

        <div class="section-top">

            <div>
                <div class="section-label">EXPLORE OUR SERVICES</div>

                <h2 class="section-heading">
                    Featured <span class="gold-text">Umrah Packages</span>
                </h2>

                <p class="text-gray-500 text-xs mt-4 leading-7 max-w-xl">
                    Discover travel options designed to make your sacred
                    journey comfortable and convenient.
                </p>
            </div>

            <a wire:navigate.hover href="{{ route('umrah.list') }}" class="outline-btn">
                View All Packages
                <i class="fa-solid fa-arrow-right ml-2"></i>
            </a>

        </div>

        @if ($packages->isNotEmpty())
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach ($packages as $package)
                    <article wire:key="home-package-{{ $package->id }}" class="package-card">

                        <a wire:navigate.hover href="{{ $package->url() }}" class="package-image block">
                            <img src="{{ $package->featuredImageUrl() }}"
                                alt="{{ $package->title }}"
                                loading="lazy">

                            @if (filled($package->badge_text) || $package->category)
                                <span class="package-badge">
                                    {{ strtoupper($package->badge_text ?: $package->category->name) }}
                                </span>
                            @endif
                        </a>

                        <div class="package-content">

                            @if ($package->category)
                                <span class="text-[10px] font-bold uppercase tracking-[2px] text-[#A88619]">
                                    {{ $package->category->name }}
                                </span>
                            @endif

                            <h3 class="mt-1">
                                <a wire:navigate.hover href="{{ $package->url() }}" class="hover:text-[#A88619] transition">
                                    {{ $package->title }}
                                </a>
                            </h3>

                            <div class="package-meta">
                                <span>
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ $package->duration ?: ($package->dates_label ?: 'Flexible Dates') }}
                                </span>
                                <span>
                                    <i class="fa-solid fa-hotel"></i>
                                    {{ $package->accommodation_summary ?: 'Hotel Stay' }}
                                </span>
                            </div>

                            <div class="package-bottom">
                                <div class="package-price">
                                    <small>{{ $package->price ? ($package->price_label ?: 'Starting From') : 'Package Details' }}</small>
                                    <strong>{{ $package->formattedPrice() }}</strong>
                                </div>

                                <a wire:navigate.hover href="{{ $package->url() }}" class="package-link">
                                    Explore <i class="fa-solid fa-arrow-right ml-1"></i>
                                </a>
                            </div>

                        </div>

                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-[#e9e3d8] bg-white p-10 text-center">
                <p class="text-sm text-gray-500">
                    New Umrah packages are being prepared.
                    <a wire:navigate.hover href="{{ route('contact') }}" class="font-semibold text-[#A88619] underline">
                        Contact our team
                    </a>
                    for a personalized quotation.
                </p>
            </div>
        @endif
    </div>
</section>
