<?php

use App\Models\Lead;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public ?Lead $lead = null;

    public function mount(): void
    {
        $leadId = session('last_submitted_lead_id');

        if (is_numeric($leadId)) {
            $this->lead = Lead::query()->find((int) $leadId);
        }

        if ($this->lead === null) {
            $this->redirectRoute('home', navigate: true);
        }
    }

    /**
     * @return array<string, string>
     */
    public function formattedFields(): array
    {
        if ($this->lead === null) {
            return [];
        }

        $fields = [];

        foreach ($this->lead->data as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $fields[Str::headline((string) $key)] = is_scalar($value)
                ? (string) $value
                : (string) json_encode($value);
        }

        return $fields;
    }

    public function render(): View
    {
        return $this->view()
            ->title('Thank You')
            ->layoutData([
                'description' => 'Thank you for submitting your travel enquiry. Our team will review your details and contact you shortly.',
                'noindex' => true,
                'canonical' => route('thank-you'),
            ]);
    }
};
?>

<div class="min-h-screen bg-[#F8F6F0]">
    @if ($lead)
        <section class="relative overflow-hidden bg-[#111111] pt-36 pb-20 text-white">
            <div class="pointer-events-none absolute top-0 right-0 h-80 w-80 rounded-full bg-[#C9A227]/15 blur-[100px]"></div>
            <div class="pointer-events-none absolute bottom-0 left-0 h-64 w-64 rounded-full bg-[#C9A227]/10 blur-[100px]"></div>

            <div class="container relative z-10 mx-auto max-w-4xl px-5 text-center lg:px-10">
                <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full border border-[#C9A227]/40 bg-[#C9A227]/15 text-2xl text-[#E8D18A]">
                    <i class="fa-solid fa-check"></i>
                </div>

                <span class="inline-flex items-center gap-3 text-xs font-semibold uppercase tracking-[4px] text-[#E8D18A]">
                    <span class="h-[1px] w-8 bg-[#C9A227]"></span>
                    Enquiry Received
                    <span class="h-[1px] w-8 bg-[#C9A227]"></span>
                </span>

                <h1 class="mt-5 text-4xl font-bold leading-tight text-white sm:text-5xl">
                    Thank You{{ filled($lead->data['name'] ?? null) ? ', '.$lead->data['name'] : '' }}!
                </h1>

                <p class="mx-auto mt-4 max-w-2xl text-sm leading-7 text-white/75 sm:text-base">
                    We have received your {{ strtolower($lead->form_type->getLabel()) }} enquiry. Our travel specialists will review your details and get in touch with you shortly.
                </p>
            </div>
        </section>

        <section class="py-14 lg:py-20">
            <div class="container mx-auto max-w-4xl px-5 lg:px-10">
                <div class="overflow-hidden rounded-2xl border border-[#C9A227]/20 bg-white shadow-xl">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#e9e3d8] bg-[#faf7f0] px-6 py-5 sm:px-8">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="inline-flex items-center rounded-full bg-[#F5EBD0] px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-[#A88619]">
                                {{ $lead->form_type->getLabel() }}
                            </span>
                            <span class="text-xs font-semibold text-gray-500">
                                Reference #{{ $lead->id }}
                            </span>
                        </div>

                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <i class="fa-regular fa-clock text-[#C9A227]"></i>
                            <span>Submitted on {{ $lead->submitted_at->format('M d, Y \a\t h:i A') }}</span>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        <h2 class="text-lg font-bold text-[#111111]">Your Submitted Details</h2>
                        <p class="mt-1 text-xs text-gray-500">
                            Please review the information you shared with our team below.
                        </p>

                        <dl class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @foreach ($this->formattedFields() as $label => $value)
                                <div wire:key="lead-field-{{ $loop->index }}" class="rounded-xl border border-[#e9e3d8] bg-[#F8F6F0]/60 px-4 py-3.5">
                                    <dt class="text-[11px] font-semibold uppercase tracking-wider text-[#A88619]">
                                        {{ $label }}
                                    </dt>
                                    <dd class="mt-1 break-words text-sm font-medium text-[#111111]">
                                        {{ $value }}
                                    </dd>
                                </div>
                            @endforeach
                        </dl>

                        <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-[#e9e3d8] pt-6">
                            <a wire:navigate.hover href="{{ route('home') }}" class="gold-btn">
                                <i class="fa-solid fa-house"></i>
                                Back to Home
                            </a>

                            <div class="flex flex-wrap items-center gap-3">
                                <a wire:navigate.hover href="{{ route('umrah.list') }}" class="outline-btn">
                                    Explore Umrah Packages
                                </a>
                                <a wire:navigate.hover href="{{ route('contact') }}" class="text-xs font-semibold text-[#A88619] transition hover:text-[#111111]">
                                    Need urgent help? Contact Us
                                    <i class="fa-solid fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
</div>
