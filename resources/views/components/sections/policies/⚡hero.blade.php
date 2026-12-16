<?php

use Livewire\Component;

new class extends Component
{
    public string $title = 'Our Travel Policies';

    public string $description = 'Everything you need to know about our booking terms, payments, cancellations and travel guidelines.';

    public ?string $breadcrumbCurrent = null;
};
?>
<section class="policy-hero">
    <div class="policy-hero-overlay"></div>
    <div class="policy-hero-content">
        <h1>{{ $title }}</h1>
        <p>
            {{ $description }}
        </p>
        <div class="hero-breadcrumb">
            <a wire:navigate.hover href="{{ route('home') }}">Home</a>
            <span>/</span>
            @if ($breadcrumbCurrent)
                <a wire:navigate.hover href="{{ route('policies.list') }}">Travel Policies</a>
                <span>/</span>
                <span>{{ $breadcrumbCurrent }}</span>
            @else
                <span>Travel Policies</span>
            @endif
        </div>
    </div>
</section>