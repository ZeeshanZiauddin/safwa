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
        return [
            'logoUrl' => CompanySettings::logoUrl(),
            'logoAlt' => CompanySettings::name().' Logo',
        ];
    }
};
?>

<header class="main-navbar flex justify-center " id="mainNavbar">
    <div class="min-w-7xl mx-auto px-5">
        <div class="navbar-inner">
            <!-- LOGO -->
            <a wire:navigate.hover href="{{ route('home') }}" class="logo-wrapper">
                <img class="header-logo" src="{{ $logoUrl }}" alt="{{ $logoAlt }}">
            </a>
            <!-- NAVIGATION -->
            <nav class="nav-links" id="navLinks">
                <a wire:navigate.hover href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a>
                <a wire:navigate.hover href="{{ route('about') }}" @class(['active' => request()->routeIs('about')])>About</a>
                <a wire:navigate.hover href="{{ route('umrah.show') }}" @class(['active' => request()->routeIs('umrah.show')])>Umrah</a>
                <a wire:navigate.hover href="{{ route('umrah.list') }}" @class(['active' => request()->routeIs('umrah.list')])>Umrah List</a>
                <a wire:navigate.hover href="{{ route('policies.list') }}" @class(['active' => request()->routeIs('policies.*')])>Policies</a>
                <a wire:navigate.hover href="{{ route('contact') }}" @class(['active' => request()->routeIs('contact')])>Contact</a>
            </nav>

            <!-- NAV ACTIONS -->
            <div class="nav-actions">

                <a wire:navigate.hover href="{{ route('contact') }}" class="gold-btn nav-book-btn">
                    Book Your Journey
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

                <button type="button" class="menu-toggle" id="menuToggle" aria-label="Toggle navigation"
                    aria-expanded="false">
                    <i class="fa-solid fa-bars"></i>
                </button>

            </div>

        </div>

    </div>

</header>
