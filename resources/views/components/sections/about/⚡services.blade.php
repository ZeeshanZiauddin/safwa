<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<section id="our-services" class="py-24 bg-[#F8F6F0]">
    <div class="container mx-auto px-5 lg:px-10">

        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-14 reveal">
            <div>
                <span class="section-label">WHAT WE OFFER</span>
                <h2 class="section-title mt-5">
                    Travel Services
                    <span class="gold-text">Designed Around You.</span>
                </h2>
            </div>
            <p class="text-gray-500 max-w-md leading-7">
                Explore travel solutions designed to make planning
                your next journey easier and more convenient.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">

            <article class="service-card reveal">
                <div class="service-image">
                    <img src="https://images.unsplash.com/photo-1564769625905-50e93615e769?auto=format&fit=crop&w=800&q=85"
                        alt="Umrah travel" />
                </div>
                <div class="p-7">
                    <div class="service-icon"><i class="fa-solid fa-kaaba"></i></div>
                    <h3 class="text-xl font-bold text-[#111111] mt-5">Umrah Packages</h3>
                    <p class="text-gray-500 leading-7 mt-3 text-sm">
                        Explore Umrah travel arrangements with guidance
                        and package options to suit your needs.
                    </p>
                    <a wire:navigate.hover href="{{ route('umrah.list') }}" class="service-link">Explore More <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </article>

            <article class="service-card reveal">
                <div class="service-image">
                    <img src="https://images.unsplash.com/photo-1519817650390-64a93db51149?auto=format&fit=crop&w=800&q=85"
                        alt="Hajj travel" />
                </div>
                <div class="p-7">
                    <div class="service-icon"><i class="fa-solid fa-mosque"></i></div>
                    <h3 class="text-xl font-bold text-[#111111] mt-5">Hajj Travel</h3>
                    <p class="text-gray-500 leading-7 mt-3 text-sm">
                        Get helpful information and assistance
                        as you prepare for your Hajj journey.
                    </p>
                    <a wire:navigate.hover href="{{ route('contact') }}" class="service-link">Explore More <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </article>

            <article class="service-card reveal">
                <div class="service-image">
                    <img src="https://images.unsplash.com/photo-1511895426328-dc8714191300?auto=format&fit=crop&w=800&q=85"
                        alt="Family travel" />
                </div>
                <div class="p-7">
                    <div class="service-icon"><i class="fa-solid fa-people-group"></i></div>
                    <h3 class="text-xl font-bold text-[#111111] mt-5">Family Travel</h3>
                    <p class="text-gray-500 leading-7 mt-3 text-sm">
                        Plan comfortable family journeys with travel
                        options suited to your preferences.
                    </p>
                    <a wire:navigate.hover href="{{ route('contact') }}" class="service-link">Explore More <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </article>

            <article class="service-card reveal">
                <div class="service-image">
                    <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=800&q=85"
                        alt="Flight booking" />
                </div>
                <div class="p-7">
                    <div class="service-icon"><i class="fa-solid fa-plane"></i></div>
                    <h3 class="text-xl font-bold text-[#111111] mt-5">Flight Assistance</h3>
                    <p class="text-gray-500 leading-7 mt-3 text-sm">
                        Get assistance with flight options and
                        travel arrangements for your plans.
                    </p>
                    <a wire:navigate.hover href="{{ route('contact') }}" class="service-link">Explore More <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </article>

            <article class="service-card reveal">
                <div class="service-image">
                    <img src="https://images.unsplash.com/photo-1542296332-2e4473faf563?auto=format&fit=crop&w=800&q=85"
                        alt="Hotel accommodation" />
                </div>
                <div class="p-7">
                    <div class="service-icon"><i class="fa-solid fa-hotel"></i></div>
                    <h3 class="text-xl font-bold text-[#111111] mt-5">Hotel Arrangements</h3>
                    <p class="text-gray-500 leading-7 mt-3 text-sm">
                        Discover accommodation options to help
                        make your stay more convenient.
                    </p>
                    <a wire:navigate.hover href="{{ route('contact') }}" class="service-link">Explore More <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </article>

            <article class="service-card reveal">
                <div class="service-image">
                    <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=800&q=85"
                        alt="Travel planning" />
                </div>
                <div class="p-7">
                    <div class="service-icon"><i class="fa-solid fa-headset"></i></div>
                    <h3 class="text-xl font-bold text-[#111111] mt-5">Travel Guidance</h3>
                    <p class="text-gray-500 leading-7 mt-3 text-sm">
                        Receive helpful guidance and assistance
                        throughout your travel planning process.
                    </p>
                    <a wire:navigate.hover href="{{ route('contact') }}" class="service-link">Explore More <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </article>

        </div>
    </div>
</section>
