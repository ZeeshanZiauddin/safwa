<?php

use App\Support\CompanySettings;
use Livewire\Component;

new class extends Component
{
    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        $phones = CompanySettings::phones();
        $emails = CompanySettings::emails();

        return [
            'phone' => $phones[0],
            'phoneHref' => CompanySettings::phoneHref($phones[0]),
            'email' => $emails[0],
            'address' => CompanySettings::address(),
            'socialLinks' => CompanySettings::socialLinks(),
        ];
    }
};
?>
<div class="top-bar flex justify-center">
    <div class="min-w-7xl mx-auto px-5">
        <div class="top-bar-inner">

            <div class="top-info">

                <span>
                    <i class="fa-solid fa-phone"></i>
                    <a href="tel:{{ $phoneHref }}">{{ $phone }}</a>
                </span>

                <span>
                    <i class="fa-solid fa-envelope"></i>
                    <a href="mailto:{{ $email }}">{{ $email }}</a>
                </span>

                <span class="top-location">
                    <i class="fa-solid fa-location-dot"></i>
                    {{ $address }}
                </span>

            </div>

            @if ($socialLinks !== [])
                <div class="top-social">
                    @foreach ($socialLinks as $social)
                        <a wire:key="header-social-{{ $social['key'] }}" href="{{ $social['url'] }}"
                            aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}" target="_blank"
                            rel="noopener noreferrer">
                            <i class="{{ $social['icon'] }}"></i>
                        </a>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</div>