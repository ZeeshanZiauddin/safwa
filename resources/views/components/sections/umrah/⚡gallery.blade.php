<?php

use App\Models\UmrahPackage;
use Livewire\Component;

new class extends Component
{
    public ?UmrahPackage $package = null;

    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        $images = $this->package?->galleryUrls() ?? [
            UmrahPackage::DEFAULT_FEATURED_IMAGE,
            'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fit=crop&w=1400&q=85',
            UmrahPackage::DEFAULT_MADINAH_IMAGE,
            UmrahPackage::DEFAULT_MAKKAH_IMAGE,
        ];

        return [
            'images' => $images,
            'packageTitle' => $this->package?->title ?? 'Umrah Gallery',
        ];
    }
};
?>

<section class="bg-white border border-[#eae6dc] rounded-2xl p-6 md:p-8 shadow-sm"
    x-data="{ activeImage: @js($images[0]) }">

    <div class="flex items-center gap-4 mb-7">
        <div class="w-12 h-12 shrink-0 rounded-xl bg-[#f7f1e6] text-[#ae8745] flex items-center justify-center text-lg">
            <i class="fa-solid fa-images"></i>
        </div>
        <div>
            <span class="text-[10px] font-semibold tracking-[2px] text-[#b18a48]">EXPLORE THE HOLY CITIES</span>
            <h2 class="text-2xl font-semibold text-[#303b32]">Umrah Gallery</h2>
        </div>
    </div>

    <div class="relative overflow-hidden rounded-xl">

        <img
            id="mainPackageImage"
            :src="activeImage"
            src="{{ $images[0] }}"
            alt="{{ $packageTitle }}"
            class="w-full h-[260px] sm:h-[350px] md:h-[420px] object-cover transition-opacity duration-200">

        <span class="absolute bottom-5 left-5 bg-black/50 text-white px-4 py-2 rounded-full text-xs tracking-wider">
            <i class="fa-solid fa-camera mr-2"></i>
            UMRAH GALLERY
        </span>

    </div>

    @if (count($images) > 1)
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4">
            @foreach ($images as $image)
                <button wire:key="gallery-thumb-{{ $loop->index }}"
                    type="button"
                    class="gallery-thumb rounded-lg overflow-hidden border-2 transition"
                    :class="activeImage === @js($image) ? 'border-[#b18a48]' : 'border-transparent'"
                    data-image="{{ $image }}"
                    x-on:click="activeImage = @js($image)">
                    <img src="{{ $image }}"
                        alt="{{ $packageTitle }} photo {{ $loop->iteration }}"
                        loading="lazy"
                        class="w-full h-20 sm:h-24 object-cover">
                </button>
            @endforeach
        </div>
    @endif
</section>