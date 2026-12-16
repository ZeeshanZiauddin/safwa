<?php

use Livewire\Component;

new class extends Component
{
    public string $title = 'Umrah Package Details';

    public string $breadcrumbCurrent = 'Package Details';
};
?>

<section class="policy-hero policy-hero--compact">
    <div class="policy-hero-overlay"></div>
    <div class="policy-hero-content">
        <h1>{{ $title }}</h1>

        <div class="hero-breadcrumb">
            <a wire:navigate.hover href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a wire:navigate.hover href="{{ route('umrah.list') }}">Umrah Packages</a>
            <span>/</span>
            <span>{{ $breadcrumbCurrent }}</span>
        </div>
    </div>
</section>
