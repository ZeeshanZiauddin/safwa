<?php

use Livewire\Component;

new class extends Component {
    //
};
?>


<section class="about-section section-padding">

    <div class="max-w-7xl mx-auto px-5">

        <div class="grid lg:grid-cols-2 gap-14 items-center">

            <!-- ZIGZAG IMAGE DESIGN -->
            <div class="about-images">
                <img class="about-image-main"
                    src="https://images.unsplash.com/photo-1564769625905-50e93615e769?auto=format&fit=crop&w=1000&q=85"
                    alt="Beautiful Islamic architecture">

                <img class="about-image-small"
                    src="https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fit=crop&w=800&q=85"
                    alt="Sacred journey">

                <div class="about-experience">
                    <strong>01</strong>
                    <span>YOUR JOURNEY STARTS HERE</span>
                </div>

            </div>


            <!-- ABOUT CONTENT -->
            <div class="about-content">

                <div class="section-label">WELCOME TO SAFWA</div>

                <h2 class="section-heading">
                    Making Your Sacred
                    Journey <span class="gold-text">Meaningful</span>
                </h2>

                <p>
                    At Safwa, we believe that every sacred journey deserves
                    care, comfort and attention. Our goal is to make your
                    Umrah experience smooth, peaceful and memorable.
                </p>

                <p>
                    From travel arrangements to accommodation and dedicated
                    guidance, we aim to take care of every important detail
                    so you can focus on your spiritual experience.
                </p>

                <div class="about-points">

                    <div class="about-point">
                        <i class="fa-solid fa-circle-check"></i>
                        Personalized Services
                    </div>

                    <div class="about-point">
                        <i class="fa-solid fa-circle-check"></i>
                        Comfortable Stays
                    </div>

                    <div class="about-point">
                        <i class="fa-solid fa-circle-check"></i>
                        Travel Assistance
                    </div>

                    <div class="about-point">
                        <i class="fa-solid fa-circle-check"></i>
                        Customer Support
                    </div>

                </div>

                <a wire:navigate.hover href="{{ route('about') }}" class="gold-btn">
                    More About Us
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </div>

    </div>

</section>
