<?php

use App\Enums\PolicyType;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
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

    public function render(): View
    {
        return $this->view()
            ->title('Travel Policies')
            ->layoutData([
                'description' => 'Read our terms and conditions, refund policy, privacy policy, and cookie policy before booking your journey.',
                'keywords' => 'travel policies, terms and conditions, refund policy, privacy policy, cookie policy',
                'canonical' => route('policies.list'),
            ]);
    }
};
?>

<div>
    <livewire:sections.policies.hero />

    <section class="bg-[#f8f5ef] py-16 sm:py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">
            <livewire:sections.policies.policy-section />

            <div class="grid gap-6 sm:grid-cols-2">
                @foreach ($policies as $policy)
                    <a wire:key="policy-card-{{ $policy->value }}"
                        wire:navigate.hover
                        href="{{ route('policies.show', ['slug' => $policy->slug()]) }}"
                        class="group flex items-start gap-5 rounded-[18px] border border-[#e9e3d8] bg-white p-6 shadow-[0_10px_35px_rgba(0,0,0,0.04)] transition duration-300 hover:border-[#dda555]/60 hover:shadow-[0_15px_45px_rgba(0,0,0,0.08)] sm:p-8">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#dda555]/15 text-lg text-[#111111]">
                            <i class="{{ $this->faIcon($policy) }}"></i>
                        </div>

                        <div class="min-w-0 flex-1">
                            <span class="text-[10px] font-semibold uppercase tracking-[2px] text-[#dda555]">
                                Policy 0{{ $loop->iteration }}
                            </span>

                            <h3 class="mt-2 font-serif text-2xl font-semibold text-[#111111] transition group-hover:text-[#dda555]">
                                {{ $policy->title() }}
                            </h3>

                            <p class="mt-3 text-sm leading-7 text-[#777777]">
                                {{ $policy->description() }}
                            </p>

                            <span class="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-[#111111] transition group-hover:text-[#dda555]">
                                Read Policy
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</div>
