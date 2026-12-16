<?php

use App\Models\UmrahPackage;
use Livewire\Component;

new class extends Component
{
    public ?UmrahPackage $package = null;
};
?>

<section class="bg-white border border-[#eae6dc] rounded-2xl p-6 md:p-8 shadow-sm">

    <div class="flex items-center gap-4 mb-7">
        <div class="w-12 h-12 shrink-0 rounded-xl bg-[#f7f1e6] text-[#ae8745] flex items-center justify-center text-lg">
            <i class="fa-solid fa-hotel"></i>
        </div>
        <div>
            <span class="text-[10px] font-semibold tracking-[2px] text-[#b18a48]">STAY ARRANGEMENTS</span>
            <h2 class="text-2xl font-semibold text-[#303b32]">Accommodation</h2>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <div class="grid grid-cols-1 sm:grid-cols-[120px_1fr] md:grid-cols-1 xl:grid-cols-[120px_1fr] gap-4 items-center border border-gray-100 rounded-xl p-3">

            <img
                src="{{ $package?->makkahHotelImageUrl() ?? UmrahPackage::DEFAULT_MAKKAH_IMAGE }}"
                alt="{{ $package?->makkah_hotel_name ?: 'Makkah hotel accommodation' }}"
                loading="lazy"
                class="w-full h-32 sm:h-28 md:h-40 xl:h-32 object-cover rounded-lg">

            <div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-[10px] tracking-widest font-semibold text-[#b18a48]">
                        MAKKAH{{ $package?->makkah_nights ? ' • '.$package->makkah_nights.' NIGHTS' : '' }}
                    </span>

                    @if ($package?->makkah_hotel_rating)
                        <span class="text-[10px] text-[#C9A227]" aria-label="{{ $package->makkah_hotel_rating }} star hotel">
                            @for ($i = 0; $i < $package->makkah_hotel_rating; $i++)
                                <i class="fa-solid fa-star"></i>
                            @endfor
                        </span>
                    @endif
                </div>

                <h3 class="text-xl font-semibold mt-1 text-[#303b32]">
                    {{ $package?->makkah_hotel_name ?: 'Makkah Hotel' }}
                </h3>

                @if (filled($package?->makkah_distance))
                    <p class="text-[11px] font-medium text-[#9b793e] mt-1">
                        <i class="fa-solid fa-location-dot mr-1"></i>
                        {{ $package->makkah_distance }}
                    </p>
                @endif

                <p class="text-gray-500 text-xs leading-6 mt-2">
                    {{ $package?->makkah_hotel_description ?: 'Hotel category and location will be confirmed with your quotation.' }}
                </p>
            </div>

        </div>

        <div class="grid grid-cols-1 sm:grid-cols-[120px_1fr] md:grid-cols-1 xl:grid-cols-[120px_1fr] gap-4 items-center border border-gray-100 rounded-xl p-3">

            <img
                src="{{ $package?->madinahHotelImageUrl() ?? UmrahPackage::DEFAULT_MADINAH_IMAGE }}"
                alt="{{ $package?->madinah_hotel_name ?: 'Madinah hotel accommodation' }}"
                loading="lazy"
                class="w-full h-32 sm:h-28 md:h-40 xl:h-32 object-cover rounded-lg">

            <div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-[10px] tracking-widest font-semibold text-[#b18a48]">
                        MADINAH{{ $package?->madinah_nights ? ' • '.$package->madinah_nights.' NIGHTS' : '' }}
                    </span>

                    @if ($package?->madinah_hotel_rating)
                        <span class="text-[10px] text-[#C9A227]" aria-label="{{ $package->madinah_hotel_rating }} star hotel">
                            @for ($i = 0; $i < $package->madinah_hotel_rating; $i++)
                                <i class="fa-solid fa-star"></i>
                            @endfor
                        </span>
                    @endif
                </div>

                <h3 class="text-xl font-semibold mt-1 text-[#303b32]">
                    {{ $package?->madinah_hotel_name ?: 'Madinah Hotel' }}
                </h3>

                @if (filled($package?->madinah_distance))
                    <p class="text-[11px] font-medium text-[#9b793e] mt-1">
                        <i class="fa-solid fa-location-dot mr-1"></i>
                        {{ $package->madinah_distance }}
                    </p>
                @endif

                <p class="text-gray-500 text-xs leading-6 mt-2">
                    {{ $package?->madinah_hotel_description ?: 'Suitable accommodation options according to availability.' }}
                </p>
            </div>

        </div>

    </div>
</section>