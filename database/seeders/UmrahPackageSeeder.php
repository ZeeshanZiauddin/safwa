<?php

namespace Database\Seeders;

use App\Models\UmrahCategory;
use App\Models\UmrahPackage;
use Illuminate\Database\Seeder;

class UmrahPackageSeeder extends Seeder
{
    public function run(): void
    {
        $economy = UmrahCategory::query()->updateOrCreate(
            ['slug' => 'economy'],
            [
                'name' => 'Economy',
                'tagline' => 'Essential Comfort',
                'description' => 'Practical, budget-conscious Umrah arrangements with reliable hotels and transfers.',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $standard = UmrahCategory::query()->updateOrCreate(
            ['slug' => 'standard'],
            [
                'name' => 'Standard',
                'tagline' => 'Enhanced Comfort',
                'description' => 'Balanced 4-star Umrah packages offering comfort, convenience, and close proximity to the Haram.',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        $premium = UmrahCategory::query()->updateOrCreate(
            ['slug' => 'premium'],
            [
                'name' => 'Premium',
                'tagline' => 'Premium Comfort',
                'description' => '5-star luxury Umrah packages with clock-tower or Haram-view hotels and private VIP transport.',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ]
        );

        UmrahPackage::query()->updateOrCreate(
            ['slug' => 'economy-umrah-package-2026'],
            [
                'umrah_category_id' => $economy->id,
                'title' => 'Economy Umrah Package 2026',
                'badge_text' => 'BEST VALUE',
                'status_label' => 'Enquiry Open',
                'short_description' => 'A practical and budget-conscious 10-night Umrah package with shuttle-connected Makkah and Madinah hotels, visa processing, and guided transfers.',
                'price' => 895,
                'currency' => 'GBP',
                'price_label' => 'Per Person',
                'price_note' => 'Based on quad sharing. Flexible departure dates available.',
                'duration' => '10 Nights',
                'dates_label' => 'Flexible Dates',
                'location_label' => 'Makkah & Madinah',
                'accommodation_summary' => '3-Star Hotels',
                'departure_cities' => 'London, Manchester & Birmingham',
                'travelers_label' => 'Individual / Group',
                'overview' => '<p>Designed for pilgrims seeking a peaceful, well-organized Umrah experience at an affordable budget. Our team coordinates your Umrah visa, comfortable 3-star stays in both holy cities, and seamless inter-city transfers.</p>',
                'note_title' => 'Customizable Economy Options',
                'note_body' => 'Upgrade to double or triple rooms, add guided Ziyarat tours, or adjust your nights in Makkah and Madinah upon enquiry.',
                'features' => [
                    '5 Nights Makkah & 5 Nights Madinah 3-Star Hotels',
                    'Return flight arrangement assistance',
                    'Complete Umrah visa processing',
                    'Shared air-conditioned ground transfers',
                ],
                'makkah_hotel_name' => 'Emaar Al Khalil Makkah',
                'makkah_hotel_rating' => 3,
                'makkah_nights' => 5,
                'makkah_distance' => '800m from Masjid al-Haram',
                'makkah_hotel_description' => 'Clean, comfortable rooms on Ibrahim Al Khalil Road with easy walking access to the Haram.',
                'madinah_hotel_name' => 'Emaar Taiba Madinah',
                'madinah_hotel_rating' => 3,
                'madinah_nights' => 5,
                'madinah_distance' => '450m from Masjid an-Nabawi',
                'madinah_hotel_description' => 'Welcoming accommodation in the central area within a short walk of Masjid an-Nabawi.',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        UmrahPackage::query()->updateOrCreate(
            ['slug' => 'standard-umrah-package-2026'],
            [
                'umrah_category_id' => $standard->id,
                'title' => 'Standard Umrah Package 2026',
                'badge_text' => 'POPULAR OPTION',
                'status_label' => 'Enquiry Open',
                'short_description' => 'A balanced 14-night Umrah journey featuring 4-star hotels near the Haram, return flight support, Umrah visa, and guided Ziyarat.',
                'price' => 1295,
                'currency' => 'GBP',
                'price_label' => 'Per Person',
                'price_note' => 'Includes 4-star hotels with breakfast. Family rooms available.',
                'duration' => '14 Nights',
                'dates_label' => 'Flexible Dates',
                'location_label' => 'Makkah & Madinah',
                'accommodation_summary' => '4-Star Hotels',
                'departure_cities' => 'London, Manchester & Birmingham',
                'travelers_label' => 'Family / Individual',
                'overview' => '<p>Our most popular 14-night Umrah package combines convenience and comfort with hand-selected 4-star hotels close to Masjid al-Haram and Masjid an-Nabawi, daily breakfast, and full ground support.</p>',
                'note_title' => 'Tailored For Families',
                'note_body' => 'Interconnecting rooms, wheelchair assistance, and Haramain high-speed rail upgrades can be arranged on request.',
                'features' => [
                    '7 Nights Makkah & 7 Nights Madinah 4-Star Hotels',
                    'Return flight arrangement assistance',
                    'Umrah visa & travel planning support',
                    'Private or executive ground transport',
                ],
                'makkah_hotel_name' => 'Voco Makkah by IHG',
                'makkah_hotel_rating' => 4,
                'makkah_nights' => 7,
                'makkah_distance' => '24/7 Shuttle to Masjid al-Haram',
                'makkah_hotel_description' => 'Modern 4-star international hospitality with spacious rooms, dining options, and dedicated Haram shuttle.',
                'madinah_hotel_name' => 'Saja Al Madinah',
                'madinah_hotel_rating' => 4,
                'madinah_nights' => 7,
                'madinah_distance' => '300m from Masjid an-Nabawi',
                'madinah_hotel_description' => 'Well-rated 4-star hotel located in the Northern Central Area steps from the Prophet\'s Mosque.',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        UmrahPackage::query()->updateOrCreate(
            ['slug' => 'premium-umrah-package-2026'],
            [
                'umrah_category_id' => $premium->id,
                'title' => 'Premium Umrah Package 2026',
                'badge_text' => '5-STAR LUXURY',
                'status_label' => 'Enquiry Open',
                'short_description' => 'An elevated 14-night 5-star Umrah experience with steps-from-Haram hotels, private VIP transfers, Haramain train, and 24/7 concierge care.',
                'price' => 1895,
                'currency' => 'GBP',
                'price_label' => 'Per Person',
                'price_note' => 'Price depends on dates, Haram view upgrades, and room occupancy.',
                'duration' => '14 Nights',
                'dates_label' => 'Flexible Dates',
                'location_label' => 'Makkah & Madinah',
                'accommodation_summary' => '5-Star Luxury Hotels',
                'departure_cities' => 'London, Manchester & Multiple Cities',
                'travelers_label' => 'Family / Couples / VIP',
                'overview' => '<p>Experience an unforgettable, stress-free sacred journey with 5-star hotels overlooking the holy sanctuaries, daily gourmet breakfast, private chauffeur transfers, and dedicated 24/7 assistance throughout your stay.</p>',
                'note_title' => 'Personalized VIP Arrangements',
                'note_body' => 'Kaaba-view suites, business-class flights, and private guided Ziyarat tours in Makkah and Madinah are available upon request.',
                'features' => [
                    '7 Nights 5-Star Makkah & 7 Nights 5-Star Madinah',
                    'Direct flight & business-class options',
                    'Private VIP airport & Haramain transfers',
                    'Dedicated 24/7 Umrah concierge support',
                ],
                'makkah_hotel_name' => 'Swissotel Al Maqam Makkah',
                'makkah_hotel_rating' => 5,
                'makkah_nights' => 7,
                'makkah_distance' => 'Direct Access to Masjid al-Haram',
                'makkah_hotel_description' => 'Iconic 5-star hotel in the Abraj Al Bait complex with direct lift access to the Haram courtyard.',
                'madinah_hotel_name' => 'Anwar Al Madinah Movenpick',
                'madinah_hotel_rating' => 5,
                'madinah_nights' => 7,
                'madinah_distance' => '50m from Masjid an-Nabawi',
                'madinah_hotel_description' => 'Premier 5-star luxury hotel directly facing the Ladies Gate of Masjid an-Nabawi.',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ]
        );
    }
}
