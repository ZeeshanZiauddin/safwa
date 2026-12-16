<?php

use App\Enums\PolicyType;
use App\Support\CompanySettings;
use Livewire\Component;

new class extends Component
{
    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        return [
            'companyName' => CompanySettings::name(),
            'footerText' => CompanySettings::footerText(),
            'address' => CompanySettings::address(),
            'phones' => CompanySettings::phones(),
            'emails' => CompanySettings::emails(),
            'socialLinks' => CompanySettings::socialLinks(),
            'policies' => PolicyType::cases(),
        ];
    }
};
?>

<footer class="footer">

    <div class="max-w-7xl mx-auto px-5">

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-10">

            <!-- BRAND -->
            <div class="footer-brand">

                <a wire:navigate.hover href="{{ route('home') }}" class="brand-logo">
                    <div>
                        SAFWA<span>.</span>
                        <small>TRAVEL & TOURS</small>
                    </div>
                </a>

                <p>
                    {{ $footerText }}
                </p>

                @if ($socialLinks !== [])
                    <div class="flex gap-3 mt-6">
                        @foreach ($socialLinks as $social)
                            <a wire:key="footer-social-{{ $social['key'] }}" href="{{ $social['url'] }}"
                                aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}" target="_blank"
                                rel="noopener noreferrer"
                                class="w-9 h-9 rounded-full border border-gray-700 flex items-center justify-center hover:bg-yellow-600 transition">
                                <i class="{{ $social['icon'] }} text-xs"></i>
                            </a>
                        @endforeach
                    </div>
                @endif

            </div>


            <!-- QUICK LINKS -->
            <div>

                <h4>Quick Links</h4>

                <div class="footer-links">
                    <a wire:navigate.hover href="{{ route('home') }}">Home</a>
                    <a wire:navigate.hover href="{{ route('about') }}">About Us</a>
                    <a wire:navigate.hover href="{{ route('umrah.show') }}">Umrah</a>
                    <a wire:navigate.hover href="{{ route('umrah.list') }}">Umrah Packages</a>
                    <a wire:navigate.hover href="{{ route('contact') }}">Contact Us</a>
                </div>

            </div>


            <!-- INFORMATION -->
            <div>

                <h4>Information</h4>

                <div class="footer-links">
                    @foreach ($policies as $policy)
                        <a wire:key="footer-policy-{{ $policy->value }}"
                            wire:navigate.hover
                            href="{{ route('policies.show', ['slug' => $policy->slug()]) }}">
                            {{ $policy->title() }}
                        </a>
                    @endforeach
                </div>

            </div>


            <!-- CONTACT -->
            <div>

                <h4>Get In Touch</h4>

                <div class="footer-contact">

                    <p>
                        <i class="fa-solid fa-location-dot"></i>
                        {{ $address }}
                    </p>

                    @foreach ($phones as $phone)
                        <p wire:key="footer-phone-{{ $loop->index }}">
                            <i class="fa-solid fa-phone"></i>
                            <a href="tel:{{ CompanySettings::phoneHref($phone) }}">{{ $phone }}</a>
                        </p>
                    @endforeach

                    @foreach ($emails as $email)
                        <p wire:key="footer-email-{{ $loop->index }}">
                            <i class="fa-solid fa-envelope"></i>
                            <a href="mailto:{{ $email }}">{{ $email }}</a>
                        </p>
                    @endforeach

                    <p>
                        <i class="fa-regular fa-clock"></i>
                        Monday - Saturday
                    </p>

                </div>

            </div>

        </div>


        <div class="footer-bottom">

            <p>
                © {{ date('Y') }} {{ $companyName }}. All Rights Reserved.
            </p>

            <p>
                Designed with care for your sacred journey.
            </p>

        </div>
    </div>
</footer>