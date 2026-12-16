<?php

use App\Filament\Resources\UmrahCategories\Pages\CreateUmrahCategory;
use App\Filament\Resources\UmrahPackages\Pages\CreateUmrahPackage;
use App\Filament\Resources\UmrahPackages\Pages\ListUmrahPackages;
use App\LeadFormType;
use App\Models\Lead;
use App\Models\UmrahCategory;
use App\Models\UmrahPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('authenticated admin can create an umrah category in filament', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateUmrahCategory::class)
        ->fillForm([
            'name' => 'Ramadan Umrah',
            'slug' => 'ramadan-umrah',
            'tagline' => 'Blessed Month',
            'description' => 'Special Ramadan Umrah arrangements.',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 1,
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect(UmrahCategory::query()->where('slug', 'ramadan-umrah')->exists())->toBeTrue();
});

test('authenticated admin can create an umrah package with webp image optimization in filament', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());

    $category = UmrahCategory::factory()->create([
        'name' => 'Premium',
        'slug' => 'premium',
    ]);

    Livewire::test(CreateUmrahPackage::class)
        ->fillForm([
            'umrah_category_id' => $category->id,
            'title' => 'Luxury Ramadan Umrah 2026',
            'slug' => 'luxury-ramadan-umrah-2026',
            'badge_text' => '5-STAR LUXURY',
            'status_label' => 'Enquiry Open',
            'short_description' => '14-night 5-star Ramadan Umrah package with steps-from-Haram hotels.',
            'price' => 2450,
            'currency' => 'GBP',
            'price_label' => 'Per Person',
            'price_note' => 'Includes return flights and visa.',
            'duration' => '14 Nights',
            'dates_label' => 'Ramadan 2026',
            'location_label' => 'Makkah & Madinah',
            'accommodation_summary' => '5-Star Hotels',
            'departure_cities' => 'London & Manchester',
            'travelers_label' => 'Family / VIP',
            'overview' => '<p>Experience Ramadan in the Two Holy Mosques.</p>',
            'features' => [
                ['feature' => '5-Star Clock Tower Makkah'],
                ['feature' => 'VIP Airport Transfers'],
            ],
            'makkah_hotel_name' => 'Fairmont Makkah Clock Royal Tower',
            'makkah_hotel_rating' => 5,
            'makkah_nights' => 7,
            'makkah_distance' => 'Steps from Masjid al-Haram',
            'makkah_hotel_image' => UploadedFile::fake()->image('makkah.png', 900, 600),
            'madinah_hotel_name' => 'Oberoi Madinah',
            'madinah_hotel_rating' => 5,
            'madinah_nights' => 7,
            'madinah_distance' => '50m from Masjid an-Nabawi',
            'madinah_hotel_image' => UploadedFile::fake()->image('madinah.png', 900, 600),
            'featured_image' => UploadedFile::fake()->image('cover.png', 1300, 800),
            'gallery' => [
                UploadedFile::fake()->image('gallery-1.png', 900, 600),
            ],
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 1,
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $package = UmrahPackage::query()->where('slug', 'luxury-ramadan-umrah-2026')->first();

    expect($package)->not->toBeNull()
        ->and($package->featured_image)->toEndWith('.webp')
        ->and($package->makkah_hotel_image)->toEndWith('.webp')
        ->and($package->madinah_hotel_image)->toEndWith('.webp')
        ->and($package->gallery)->toBeArray()->toHaveCount(1)
        ->and($package->gallery[0])->toEndWith('.webp');

    Storage::disk('public')->assertExists($package->featured_image);
    Storage::disk('public')->assertExists($package->makkah_hotel_image);
    Storage::disk('public')->assertExists($package->madinah_hotel_image);
    Storage::disk('public')->assertExists($package->gallery[0]);

    $coverDimensions = getimagesize(Storage::disk('public')->path($package->featured_image));
    $hotelDimensions = getimagesize(Storage::disk('public')->path($package->makkah_hotel_image));

    expect($coverDimensions[0])->toBeLessThanOrEqual(1200)
        ->and($hotelDimensions[0])->toBeLessThanOrEqual(800);
});

test('authenticated admin can filter umrah packages by category in filament table', function () {
    $this->actingAs(User::factory()->create());

    $economy = UmrahCategory::factory()->create(['name' => 'Economy', 'slug' => 'economy']);
    $premium = UmrahCategory::factory()->create(['name' => 'Premium', 'slug' => 'premium']);

    $economyPackage = UmrahPackage::factory()->for($economy, 'category')->create();
    $premiumPackage = UmrahPackage::factory()->for($premium, 'category')->create();

    Livewire::test(ListUmrahPackages::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$economyPackage, $premiumPackage])
        ->filterTable('umrah_category_id', $premium->id)
        ->assertCanSeeTableRecords([$premiumPackage])
        ->assertCanNotSeeTableRecords([$economyPackage]);
});

test('home page displays featured umrah package cards and itemlist json-ld', function () {
    $category = UmrahCategory::factory()->create(['name' => 'Premium', 'slug' => 'premium']);
    $package = UmrahPackage::factory()->featured()->for($category, 'category')->create([
        'title' => 'Signature 5-Star Umrah',
        'slug' => 'signature-5-star-umrah',
        'price' => 1795,
        'currency' => 'GBP',
        'duration' => '12 Nights',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Signature 5-Star Umrah')
        ->assertSee('£1,795')
        ->assertSee('12 Nights')
        ->assertSee(route('umrah.package', ['slug' => $package->slug]), false)
        ->assertSee('"@type":"ItemList"', false)
        ->assertSee('"@type":"WebSite"', false);
});

test('umrah list page renders client-side category filters, all active packages, and seo json-ld', function () {
    $economy = UmrahCategory::factory()->create(['name' => 'Economy', 'slug' => 'economy', 'sort_order' => 1]);
    $premium = UmrahCategory::factory()->create(['name' => 'Premium', 'slug' => 'premium', 'sort_order' => 2]);

    $economyPkg = UmrahPackage::factory()->for($economy, 'category')->create([
        'title' => 'Budget Umrah 2026',
        'slug' => 'budget-umrah-2026',
    ]);
    $premiumPkg = UmrahPackage::factory()->for($premium, 'category')->create([
        'title' => 'Luxury Umrah 2026',
        'slug' => 'luxury-umrah-2026',
    ]);
    $draftPkg = UmrahPackage::factory()->for($premium, 'category')->create([
        'title' => 'Hidden Draft Package',
        'slug' => 'hidden-draft-package',
        'is_active' => false,
    ]);

    $this->get(route('umrah.list'))
        ->assertOk()
        ->assertSee('class="policy-hero policy-hero--compact"', false)
        ->assertSee('<h1>Umrah Packages</h1>', false)
        ->assertSee('class="hero-breadcrumb"', false)
        ->assertDontSee('A BETTER TRAVEL EXPERIENCE')
        ->assertDontSee('Everything You Need For')
        ->assertSee('x-data', false)
        ->assertSee('data-alpine-filter="true"', false)
        ->assertSee('data-filter="economy"', false)
        ->assertSee('data-filter="premium"', false)
        ->assertSee('data-category="economy"', false)
        ->assertSee('data-category="premium"', false)
        ->assertSee($economyPkg->title)
        ->assertSee($premiumPkg->title)
        ->assertDontSee($draftPkg->title)
        ->assertSee(route('umrah.package', ['slug' => $economyPkg->slug]), false)
        ->assertSee(route('umrah.package', ['slug' => $premiumPkg->slug]), false)
        ->assertSee('"@type":"CollectionPage"', false)
        ->assertSee('"@type":"ItemList"', false)
        ->assertSee('"@type":"FAQPage"', false)
        ->assertSee('"@type":"BreadcrumbList"', false);
});

test('umrah show page displays full package details, seo tags, and touristtrip product json-ld', function () {
    $category = UmrahCategory::factory()->create(['name' => 'Premium', 'slug' => 'premium']);
    $package = UmrahPackage::factory()->for($category, 'category')->create([
        'title' => 'Royal 5-Star Umrah 2026',
        'slug' => 'royal-5-star-umrah-2026',
        'price' => 1950,
        'currency' => 'GBP',
        'duration' => '14 Nights',
        'departure_cities' => 'London Heathrow',
        'makkah_hotel_name' => 'Swissotel Makkah',
        'makkah_distance' => '50m from Masjid al-Haram',
        'madinah_hotel_name' => 'Pullman Zamzam Madinah',
        'madinah_distance' => '120m from Masjid an-Nabawi',
        'features' => ['Direct Flights', 'VIP Ground Transport'],
        'meta_title' => 'Royal 5-Star Umrah 2026 | Best Deals',
        'meta_description' => 'Book our Royal 5-Star Umrah 2026 package with luxury Makkah and Madinah hotels.',
    ]);

    $this->get(route('umrah.package', ['slug' => $package->slug]))
        ->assertOk()
        ->assertSee('<title>Royal 5-Star Umrah 2026 | Best Deals</title>', false)
        ->assertSee('<meta name="description" content="Book our Royal 5-Star Umrah 2026 package with luxury Makkah and Madinah hotels.">', false)
        ->assertSee('<meta property="og:type" content="product">', false)
        ->assertSee('<link rel="canonical" href="'.route('umrah.package', ['slug' => $package->slug]).'">', false)
        ->assertSee('Royal 5-Star Umrah 2026')
        ->assertSee('£1,950')
        ->assertSee('14 Nights')
        ->assertSee('London Heathrow')
        ->assertSee('Swissotel Makkah')
        ->assertSee('50m from Masjid al-Haram')
        ->assertSee('Pullman Zamzam Madinah')
        ->assertSee('Direct Flights')
        ->assertSee('VIP Ground Transport')
        ->assertSee('"@type":["TouristTrip","Product"]', false)
        ->assertSee('"@type":"BreadcrumbList"', false)
        ->assertSee('"@type":"Offer"', false)
        ->assertSee('"price":"1950.00"', false)
        ->assertSee('"priceCurrency":"GBP"', false)
        ->assertSee('Makkah Stay — Swissotel Makkah', false)
        ->assertSee('Madinah Stay — Pullman Zamzam Madinah', false)
        ->assertSee('safwaDatePicker', false)
        ->assertDontSee('type="date"', false);
});

test('umrah show page returns 404 for unknown or inactive package slugs', function () {
    $inactive = UmrahPackage::factory()->create([
        'slug' => 'inactive-umrah-pkg',
        'is_active' => false,
    ]);

    $this->get(route('umrah.package', ['slug' => 'does-not-exist']))
        ->assertNotFound();

    $this->get(route('umrah.package', ['slug' => $inactive->slug]))
        ->assertNotFound();
});

test('umrah package detail booking form creates a validated umrah lead and redirects to thank you', function () {
    $this->travelTo('2026-12-15 12:00:00');

    Livewire::test('forms.package_list_form', ['packageName' => 'Royal 5-Star Umrah 2026'])
        ->set('name', 'Tariq Mahmood')
        ->set('email', 'tariq@example.com')
        ->set('phone', '+44 20 8187 3037')
        ->set('departure_city', 'London')
        ->set('travel_date', '2026-12-25')
        ->set('return_date', '2027-01-08')
        ->set('adults', '2')
        ->set('children', '1')
        ->set('room_preference', 'Family')
        ->set('budget', '1500-2000')
        ->set('message', 'Near Haram preference please.')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect(route('thank-you'));

    $lead = Lead::query()->first();

    expect($lead)->not->toBeNull()
        ->and($lead->form_type)->toBe(LeadFormType::Umrah)
        ->and($lead->data['package'])->toBe('Royal 5-Star Umrah 2026')
        ->and($lead->data['name'])->toBe('Tariq Mahmood')
        ->and($lead->data['departure_city'])->toBe('London')
        ->and($lead->page_url)->not->toBeEmpty();
});

test('umrah package detail booking form rejects invalid dates and fields without creating a lead', function () {
    $this->travelTo('2026-12-16 10:00:00');

    Livewire::test('forms.package_list_form', ['packageName' => 'Royal 5-Star Umrah 2026'])
        ->set('name', 'A')
        ->set('email', 'bad-email')
        ->set('phone', 'abc!')
        ->set('departure_city', 'InvalidCity')
        ->set('travel_date', '2026-12-10')
        ->set('return_date', '2026-12-05')
        ->set('adults', '99')
        ->set('children', '99')
        ->set('room_preference', 'Penthouse')
        ->set('budget', 'InvalidBudget')
        ->call('submit')
        ->assertHasErrors([
            'name' => 'min',
            'email' => 'email',
            'phone' => 'min',
            'departure_city' => 'in',
            'travel_date' => 'after_or_equal',
            'return_date' => 'after_or_equal',
            'adults' => 'in',
            'children' => 'in',
            'room_preference' => 'in',
            'budget' => 'in',
        ])
        ->assertNoRedirect();

    expect(Lead::query()->count())->toBe(0);
});

test('umrah package detail booking form allows optional return date, budget, and message to be blank', function () {
    $this->travelTo('2026-12-16 10:00:00');

    Livewire::test('forms.package_list_form', ['packageName' => 'Economy Umrah Package 2026'])
        ->set('name', 'Sara Ali')
        ->set('email', 'sara@example.com')
        ->set('phone', '+44 7700 900123')
        ->set('departure_city', 'Manchester')
        ->set('travel_date', '2026-12-28')
        ->set('return_date', '')
        ->set('adults', '2')
        ->set('children', '0')
        ->set('room_preference', 'Double')
        ->set('budget', '')
        ->set('message', '')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect(route('thank-you'));

    $lead = Lead::query()->first();

    expect($lead)->not->toBeNull()
        ->and($lead->data['return_date'])->toBeNull()
        ->and($lead->data['budget'])->toBeNull()
        ->and($lead->data['message'])->toBeNull();
});

test('xml sitemap lists active umrah packages and excludes inactive ones', function () {
    $active = UmrahPackage::factory()->create(['slug' => 'active-sitemap-pkg', 'is_active' => true]);
    $inactive = UmrahPackage::factory()->create(['slug' => 'inactive-sitemap-pkg', 'is_active' => false]);

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee(route('home'), false)
        ->assertSee(route('umrah.list'), false)
        ->assertSee(route('umrah.package', ['slug' => $active->slug]), false)
        ->assertDontSee($inactive->slug, false);
});
