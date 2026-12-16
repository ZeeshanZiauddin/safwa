<?php

use App\Support\UmrahSeo;
use Livewire\Component;

new class extends Component
{
    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        return [
            'faqs' => UmrahSeo::defaultFaqs(),
        ];
    }
};
?>
<section class="py-24 bg-[#F8F6F0]">

    <div class="container mx-auto px-5 lg:px-10">

        <div class="grid lg:grid-cols-2 gap-14">

            <div class="reveal">

                <span class="section-label">GOT QUESTIONS?</span>

                <h2 class="section-title mt-5">
                    Frequently Asked
                    <span class="gold-text">Questions.</span>
                </h2>

                <p class="text-gray-500 leading-8 mt-6">
                    Find answers to common questions about Umrah packages
                    and travel arrangements.
                </p>

                <div class="mt-9 p-7 rounded-2xl bg-[#111111] text-white">

                    <div class="text-[#C9A227] text-3xl">
                        <i class="fa-solid fa-headset"></i>
                    </div>

                    <h3 class="text-xl font-bold mt-4">Still Have Questions?</h3>

                    <p class="text-white/60 text-sm leading-7 mt-2">
                        Our team can help you understand available
                        package options and booking requirements.
                    </p>

                    <a wire:navigate.hover href="{{ route('contact') }}" class="gold-btn mt-6">
                        Contact Us
                        <i class="fa-solid fa-arrow-right ml-2"></i>
                    </a>

                </div>

            </div>


            <div class="faq-list reveal">
                @foreach ($faqs as $faq)
                    <div wire:key="umrah-faq-{{ $loop->index }}" class="faq-item {{ $loop->first ? 'active' : '' }}">

                        <button type="button" class="faq-question" aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                            <span>{{ $faq['question'] }}</span>
                            <i class="fa-solid fa-plus"></i>
                        </button>

                        <div class="faq-answer">
                            <p>{{ $faq['answer'] }}</p>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>

    </div>
</section>
