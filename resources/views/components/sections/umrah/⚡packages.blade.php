<?php

use App\Models\UmrahCategory;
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
            $categories = UmrahCategory::query()
                ->active()
                ->ordered()
                ->get();

            $packages = UmrahPackage::query()
                ->active()
                ->with('category')
                ->ordered()
                ->get();
        } catch (\Throwable) {
            $categories = new Collection;
            $packages = new Collection;
        }

        return [
            'categories' => $categories,
            'packages' => $packages,
        ];
    }
};
?>

<section id="umrah-packages" class="py-24 bg-[#F8F6F0] relative"
    x-data="{
        activeCategory: 'all',
        init() {
            const param = new URLSearchParams(window.location.search).get('category');
            if (param && this.$el.querySelector(`[data-filter='${param}']`)) {
                this.activeCategory = param;
            }
        },
        selectCategory(slug) {
            this.activeCategory = slug;
        },
        matches(slug) {
            return this.activeCategory === 'all' || this.activeCategory === slug;
        },
        visibleCount() {
            if (this.activeCategory === 'all') {
                return {{ $packages->count() }};
            }
            return this.$el.querySelectorAll(`article[data-category='${this.activeCategory}']`).length;
        }
    }">

    <div class="container mx-auto px-5 lg:px-10">

        <div class="text-center max-w-3xl mx-auto mb-14 reveal">

            <span class="section-label">EXPLORE OUR UMRAH OPTIONS</span>

            <h2 class="section-title mt-5">
                Find The Right
                <span class="gold-text">Umrah Package.</span>
            </h2>

            <p class="text-gray-500 leading-8 mt-5">
                Every traveler has different preferences.
                Explore our package categories and contact our team
                for current availability and pricing.
            </p>

        </div>

        <!-- CLIENT-SIDE CATEGORY FILTERS -->
        @if ($categories->isNotEmpty())
            <div class="flex flex-wrap justify-center gap-3 mb-12 reveal" role="tablist" aria-label="Umrah Package Categories">
                <button type="button"
                    class="package-filter"
                    data-alpine-filter="true"
                    data-filter="all"
                    :class="{ 'active': activeCategory === 'all' }"
                    :aria-pressed="activeCategory === 'all'"
                    x-on:click="selectCategory('all')">
                    All Packages
                </button>

                @foreach ($categories as $category)
                    <button wire:key="umrah-filter-{{ $category->id }}"
                        type="button"
                        class="package-filter"
                        data-alpine-filter="true"
                        data-filter="{{ $category->slug }}"
                        :class="{ 'active': activeCategory === @js($category->slug) }"
                        :aria-pressed="activeCategory === @js($category->slug)"
                        x-on:click="selectCategory(@js($category->slug))">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>
        @endif

        <!-- PACKAGE CARDS -->
        @if ($packages->isNotEmpty())
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($packages as $package)
                    @php
                        $categorySlug = $package->category?->slug ?? 'uncategorized';
                        $categoryName = $package->category?->name ?? 'Umrah';
                        $features = array_slice($package->featureList(), 0, 4);
                    @endphp

                    <article wire:key="umrah-package-{{ $package->id }}"
                        class="package-card reveal {{ $package->is_featured ? 'featured-package' : '' }}"
                        data-alpine-filter="true"
                        data-category="{{ $categorySlug }}"
                        x-show="matches(@js($categorySlug))"
                        x-transition.opacity.duration.250ms>

                        @if (filled($package->badge_text))
                            <div class="featured-ribbon">
                                {{ strtoupper($package->badge_text) }}
                            </div>
                        @endif

                        <a wire:navigate.hover href="{{ $package->url() }}" class="package-image block">
                            <img src="{{ $package->featuredImageUrl() }}"
                                alt="{{ $package->title }}"
                                loading="lazy" />

                            <span class="package-category">{{ strtoupper($categoryName) }}</span>
                        </a>

                        <div class="p-7">

                            <div class="flex items-center justify-between gap-3">
                                <span class="text-xs uppercase tracking-wider text-[#A88619] font-bold">
                                    {{ $package->category?->tagline ?: ($package->duration ?: 'Umrah Package') }}
                                </span>

                                <i class="fa-solid {{ $package->is_featured ? 'fa-crown' : 'fa-star' }} text-[#C9A227]"></i>
                            </div>

                            <h3 class="text-2xl font-bold text-[#111111] mt-3">
                                <a wire:navigate.hover href="{{ $package->url() }}" class="hover:text-[#A88619] transition">
                                    {{ $package->title }}
                                </a>
                            </h3>

                            @if (filled($package->short_description))
                                <p class="text-gray-500 text-sm leading-7 mt-3">
                                    {{ $package->short_description }}
                                </p>
                            @endif

                            <div class="package-divider"></div>

                            @if ($features !== [])
                                <ul class="package-features">
                                    @foreach ($features as $feature)
                                        <li wire:key="pkg-{{ $package->id }}-feat-{{ $loop->index }}">
                                            <i class="fa-solid fa-check"></i>
                                            {{ $feature }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            <div class="package-price">
                                <div>
                                    <span>{{ $package->price ? ($package->price_label ?: 'Starting From') : 'Package Price' }}</span>
                                    <h4>{{ $package->formattedPrice() }}</h4>
                                </div>
                                <a wire:navigate.hover href="{{ $package->url() }}" class="price-icon" aria-label="View {{ $package->title }}">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>

                            <a wire:navigate.hover href="{{ $package->url() }}" class="package-btn">
                                View Package Details
                                <i class="fa-solid fa-arrow-right ml-2"></i>
                            </a>

                        </div>

                    </article>
                @endforeach
            </div>

            <div x-cloak x-show="visibleCount() === 0" class="mt-8 rounded-2xl border border-[#e9e3d8] bg-white p-10 text-center">
                <p class="text-sm text-gray-500">
                    No packages are currently listed in this category.
                </p>
                <button type="button" x-on:click="selectCategory('all')" class="gold-btn mt-4">
                    Show All Packages
                </button>
            </div>
        @else
            <div class="rounded-2xl border border-[#e9e3d8] bg-white p-12 text-center">
                <p class="text-sm text-gray-500">
                    No Umrah packages are published yet. Please
                    <a wire:navigate.hover href="{{ route('contact') }}" class="font-semibold text-[#A88619] underline">
                        contact our team
                    </a>
                    for a custom quote.
                </p>
            </div>
        @endif

        <p class="text-center text-xs text-gray-400 mt-9 leading-6">
            Package inclusions, hotels, flight availability, duration
            and prices are confirmed at the time of enquiry.
        </p>

    </div>
</section>
