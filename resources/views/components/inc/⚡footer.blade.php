<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<footer class="footer">

    <div class="max-w-7xl mx-auto px-5">

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-10">

            <!-- BRAND -->
            <div class="footer-brand">

                <a href="index.html" class="brand-logo">
                    <div>
                        SAFWA<span>.</span>
                        <small>TRAVEL & TOURS</small>
                    </div>
                </a>

                <p>
                    Making your sacred journey meaningful through
                    thoughtful planning, dedicated assistance
                    and comfortable travel arrangements.
                </p>

                <div class="flex gap-3 mt-6">

                    <a href="#"
                        class="w-9 h-9 rounded-full border border-gray-700 flex items-center justify-center hover:bg-yellow-600 transition">
                        <i class="fa-brands fa-facebook-f text-xs"></i>
                    </a>

                    <a href="#"
                        class="w-9 h-9 rounded-full border border-gray-700 flex items-center justify-center hover:bg-yellow-600 transition">
                        <i class="fa-brands fa-instagram text-xs"></i>
                    </a>

                    <a href="#"
                        class="w-9 h-9 rounded-full border border-gray-700 flex items-center justify-center hover:bg-yellow-600 transition">
                        <i class="fa-brands fa-whatsapp text-xs"></i>
                    </a>

                </div>

            </div>


            <!-- QUICK LINKS -->
            <div>

                <h4>Quick Links</h4>

                <div class="footer-links">
                    <a href="index.html">Home</a>
                    <a wire:navigate.hover href="{{ route('about') }}">About Us</a>
                    <a href="umrah.html">Umrah</a>
                    <a href="umrah-list.html">Umrah Packages</a>
                    <a href="contact.html">Contact Us</a>
                </div>

            </div>


            <!-- INFORMATION -->
            <div>

                <h4>Information</h4>

                <div class="footer-links">
                    <a href="policies.html">Privacy Policy</a>
                    <a href="policies.html">Terms & Conditions</a>
                    <a href="policies.html">Cancellation Policy</a>
                    <a href="policies.html">Refund Policy</a>
                </div>

            </div>


            <!-- CONTACT -->
            <div>

                <h4>Get In Touch</h4>

                <div class="footer-contact">

                    <p>
                        <i class="fa-solid fa-location-dot"></i>
                        Lahore, Pakistan
                    </p>

                    <p>
                        <i class="fa-solid fa-phone"></i>
                        +92 300 1234567
                    </p>

                    <p>
                        <i class="fa-solid fa-envelope"></i>
                        info@safwatravel.com
                    </p>

                    <p>
                        <i class="fa-regular fa-clock"></i>
                        Monday - Saturday
                    </p>

                </div>

            </div>

        </div>


        <div class="footer-bottom">

            <p>
                © 2026 Safwa Travel. All Rights Reserved.
            </p>

            <p>
                Designed with care for your sacred journey.
            </p>

        </div>
    </div>
</footer>