<?php

use App\Models\UmrahPackage;
use App\Support\CompanySettings;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public ?UmrahPackage $package = null;

    public function mount(?string $slug = null): void
    {
        if (filled($slug)) {
            $this->package = UmrahPackage::query()
                ->active()
                ->with('category')
                ->where('slug', $slug)
                ->firstOrFail();

            return;
        }

        try {
            $this->package = UmrahPackage::query()
                ->active()
                ->with('category')
                ->orderByDesc('is_featured')
                ->ordered()
                ->first();
        } catch (\Throwable) {
            $this->package = null;
        }
    }

    public function render(): View
    {
        if ($this->package !== null) {
            return $this->view()
                ->title($this->package->seoTitle())
                ->layoutData([
                    'description' => $this->package->seoDescription(),
                    'keywords' => $this->package->seoKeywords(),
                    'ogType' => 'product',
                    'ogImage' => $this->package->featuredImageUrl(),
                    'ogImageAlt' => $this->package->title,
                    'canonical' => $this->package->url(),
                    'schema' => $this->package->schemaGraph(),
                ]);
        }

        $siteName = CompanySettings::name();

        return $this->view()
            ->title('Umrah Package Details')
            ->layoutData([
                'description' => "View full itinerary, accommodation options, and booking details for our curated Umrah packages with {$siteName}.",
                'keywords' => 'Umrah package details, Umrah itinerary, Makkah Madinah accommodation, book Umrah',
                'ogType' => 'article',
                'canonical' => route('umrah.show'),
            ]);
    }
};
?>
<div>
    <livewire:sections.umrah.show-hero
        :title="$package?->title ?? 'Umrah Package Details'"
        :breadcrumb-current="$package?->title ?? 'Package Details'"
    />

    <main class="w-full py-8 md:py-10">
        <div class="max-w-[1320px] w-full mx-auto px-4 sm:px-6 lg:px-8">

            <!-- MAIN GRID LAYOUT -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                <!-- LEFT CONTENT -->
                <div class="lg:col-span-8 min-w-0 grid grid-cols-1 gap-6">

                    <!-- PACKAGE HEADER -->
                    <livewire:sections.umrah.package-header :package="$package" />
                    <!-- PACKAGE QUICK INFO CARDS -->
                    <livewire:sections.umrah.package-card :package="$package" />
                    <!-- PACKAGE OVERVIEW -->
                    <livewire:sections.umrah.package-overview :package="$package" />
                    <!-- ACCOMMODATION -->
                    <livewire:sections.umrah.accommodation :package="$package" />
                    <!-- IMAGE GALLERY -->
                    <livewire:sections.umrah.gallery :package="$package" />
                </div>

                <!-- RIGHT BOOKING SIDEBAR -->
                <aside id="book" class="lg:col-span-4 min-w-0 grid grid-cols-1 gap-6 lg:sticky lg:top-28">

                    <!-- BOOKING FORM CARD -->
                    <div class="bg-white border border-[#eae6dc] rounded-2xl shadow-sm overflow-hidden">

                        <!-- FORM HEADER -->
                        <div class="bg-[#303b32] p-6 md:p-7 text-white">

                            <span class="text-[#d7b978] text-[10px] tracking-[2px] font-semibold">
                                START YOUR JOURNEY
                            </span>

                            <h2 class="text-2xl font-semibold mt-3 leading-snug">
                                Book Your
                                <strong class="text-[#d7b978]">Umrah Package</strong>
                            </h2>

                            <p class="text-gray-300 text-xs leading-6 mt-3">
                                Share your details and our team will contact you.
                            </p>

                        </div>

                        <!-- PRICE -->
                        <div class="p-6 bg-[#faf7f0] border-b border-[#eee5d4]">

                            <small class="text-[#9b793e] tracking-widest font-semibold text-[10px]">
                                {{ strtoupper($package?->price ? ($package->price_label ?: 'STARTING FROM') : 'PACKAGE PRICE') }}
                            </small>

                            <h3 class="text-2xl font-semibold text-[#303b32] mt-2">
                                {{ $package?->formattedPrice() ?? 'Request A Quote' }}
                            </h3>

                            <p class="text-gray-500 text-xs mt-2">
                                {{ $package?->price_note ?: 'Price depends on dates and accommodation.' }}
                            </p>

                        </div>

                        <!-- FORM -->
                        <livewire:forms.package_list_form :package-name="$package?->title ?? 'Umrah Package'" />

                    </div>

                    <!-- SIDEBAR SUPPORT -->
                    <div class="bg-[#303b32] rounded-2xl p-6 text-white grid grid-cols-[auto_1fr] gap-4 items-start">

                        <div
                            class="w-12 h-12 rounded-xl bg-white/10 text-[#d7b978] flex items-center justify-center text-xl">
                            <i class="fa-solid fa-headset"></i>
                        </div>

                        <div>
                            <h3 class="text-xl font-semibold">Need Help Booking?</h3>

                            <p class="text-gray-300 text-xs leading-6 mt-2">
                                Have questions? Contact our travel team.
                            </p>

                            <a wire:navigate.hover href="{{ route('contact') }}"
                                class="inline-flex items-center gap-2 text-[#d7b978] text-sm font-semibold mt-4 hover:text-white transition">
                                Contact Safwa
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>

                    </div>

                </aside>

            </div>
        </div>
    </main>
</div>
