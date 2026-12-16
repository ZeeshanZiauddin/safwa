<?php

use App\Enums\PolicyType;
use Livewire\Component;

new class extends Component
{
    public ?PolicyType $activePolicy = null;

    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        return [
            'policies' => PolicyType::cases(),
        ];
    }

    public function faIcon(PolicyType $policy): string
    {
        return match ($policy) {
            PolicyType::TermsAndConditions => 'fa-regular fa-file-lines',
            PolicyType::RefundPolicy => 'fa-solid fa-wallet',
            PolicyType::PrivacyPolicy => 'fa-solid fa-shield-halved',
            PolicyType::CookiePolicy => 'fa-solid fa-cookie-bite',
        };
    }
};
?>


<div class="overflow-hidden rounded-[18px] border border-[#e9e3d8] bg-white shadow-[0_15px_45px_rgba(0,0,0,0.06)]">
    <div class="bg-[#111111] px-7 py-7">
        <span class="text-[11px] font-semibold uppercase tracking-[3px] text-[#dda555]">
            Quick Navigation
        </span>
        <h3 class="mt-3 font-serif text-2xl font-semibold text-white">
            Policy Guide
        </h3>
        <p class="mt-2 text-xs leading-6 text-white/60">
            Select a topic to read more about our policies.
        </p>

    </div>


    <nav class="p-4">
        @foreach ($policies as $policy)
            <a wire:key="policy-sidebar-{{ $policy->value }}"
                wire:navigate.hover
                href="{{ route('policies.show', ['slug' => $policy->slug()]) }}"
                @class([
                    'group flex items-center justify-between rounded-xl px-4 py-3 text-sm font-medium transition hover:bg-[#f8f5ef] hover:text-[#dda555]',
                    'bg-[#f8f5ef] text-[#dda555]' => $activePolicy === $policy,
                    'text-[#292929]' => $activePolicy !== $policy,
                ])>
                <span class="flex items-center gap-3">
                    <i class="{{ $this->faIcon($policy) }} w-5 text-[#dda555]"></i>
                    {{ $policy->title() }}
                </span>
                <i class="fa-solid fa-chevron-right text-[10px] text-[#777777] transition group-hover:translate-x-1"></i>
            </a>
        @endforeach
    </nav>


    <!-- SIDEBAR CONTACT BOX -->
    <div class="mx-4 mb-4 rounded-xl bg-[#f8f5ef] p-5">

        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#dda555]/20 text-[#111111]">
            <i class="fa-solid fa-headset"></i>
        </div>

        <h4 class="mt-4 font-serif text-xl font-semibold text-[#111111]">
            Need Assistance?
        </h4>

        <p class="mt-2 text-xs leading-6 text-[#777777]">
            Have questions about our travel policies?
            Our team is here to help.
        </p>

        <a wire:navigate.hover href="{{ route('contact') }}"
            class="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-[#111111] transition hover:text-[#dda555]">
            Get In Touch
            <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</div>
