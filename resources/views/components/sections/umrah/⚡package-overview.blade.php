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
        $rawOverview = (string) ($this->package?->overview ?? '');
        $overviewHtml = trim(strip_tags($rawOverview)) !== ''
            ? (string) str($rawOverview)->sanitizeHtml()
            : '';

        return [
            'overviewHtml' => $overviewHtml,
            'features' => $this->package?->featureList() ?? [],
            'noteTitle' => $this->package?->note_title ?: 'Personalized Package Options',
            'noteBody' => $this->package?->note_body ?: 'Final package inclusions, availability and quotation will be shared according to your requirements.',
        ];
    }
};
?>

<section class="bg-white border border-[#eae6dc] rounded-2xl p-6 md:p-8 shadow-sm">

    <div class="flex items-center gap-4 mb-6">
        <div class="w-12 h-12 shrink-0 rounded-xl bg-[#f7f1e6] text-[#ae8745] flex items-center justify-center text-lg">
            <i class="fa-solid fa-circle-info"></i>
        </div>
        <div>
            <span class="text-[10px] font-semibold tracking-[2px] text-[#b18a48]">PACKAGE INFORMATION</span>
            <h2 class="text-2xl font-semibold text-[#303b32]">Package Overview</h2>
        </div>
    </div>

    @if ($overviewHtml !== '')
        <div class="space-y-4 text-gray-500 text-sm leading-8 [&_h2]:mt-4 [&_h2]:text-lg [&_h2]:font-semibold [&_h2]:text-[#303b32] [&_h3]:mt-4 [&_h3]:text-base [&_h3]:font-semibold [&_h3]:text-[#303b32] [&_li]:ml-5 [&_ol]:list-decimal [&_ol]:space-y-1.5 [&_strong]:font-semibold [&_strong]:text-[#303b32] [&_ul]:list-disc [&_ul]:space-y-1.5">
            {!! $overviewHtml !!}
        </div>
    @else
        <p class="text-gray-500 text-sm leading-8">
            Experience a peaceful Umrah journey with Safwa Travel.
            Discuss your preferred dates, accommodation, room arrangements
            and travel requirements with our team.
        </p>
    @endif

    @if ($features !== [])
        <div class="mt-6 border-t border-gray-100 pt-6">
            <h3 class="text-sm font-semibold uppercase tracking-[2px] text-[#303b32] mb-4">
                Package Inclusions
            </h3>
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach ($features as $feature)
                    <li wire:key="overview-feature-{{ $loop->index }}" class="flex items-start gap-2.5 text-sm text-gray-600">
                        <i class="fa-solid fa-check text-[#b18a48] mt-1 shrink-0"></i>
                        <span>{{ $feature }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-[auto_1fr] gap-4 mt-6 p-5 rounded-xl bg-[#faf7f0] border border-[#eee5d4]">

        <i class="fa-solid fa-lightbulb text-[#b18a48] text-xl mt-1"></i>

        <div>
            <strong class="text-sm text-[#303b32]">{{ $noteTitle }}</strong>
            <p class="text-gray-500 text-sm leading-7 mt-2">
                {{ $noteBody }}
            </p>
        </div>

    </div>
</section>