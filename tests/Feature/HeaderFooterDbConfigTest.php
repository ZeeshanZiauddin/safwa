<?php

use App\Filament\Pages\GeneralSettings;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Inerba\DbConfig\DbConfig;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Cache::flush();
});

test('header and footer render contact details from db_config', function () {
    DbConfig::set('general.company', [
        'name' => 'Safwa Global Travel',
        'footer_text' => 'Trusted guidance for Umrah and international travel.',
        'whatsapp' => '+92 311 2223334',
        'address' => 'Main Boulevard Gulberg, Lahore',
        'phones' => ['+92 311 2223334', '+92 322 4445556'],
        'emails' => ['support@safwatravel.pk', 'bookings@safwatravel.pk'],
        'social_links' => [
            'facebook' => 'https://facebook.com/safwatravel',
            'instagram' => 'https://instagram.com/safwatravel',
            'tiktok' => 'https://tiktok.com/@safwatravel',
            'x' => 'https://x.com/safwatravel',
            'linkedin' => 'https://linkedin.com/company/safwatravel',
        ],
    ]);

    Livewire::test('inc.header')
        ->assertOk()
        ->assertSee('+92 311 2223334')
        ->assertSee('tel:+923112223334', false)
        ->assertSee('support@safwatravel.pk')
        ->assertSee('mailto:support@safwatravel.pk', false)
        ->assertSee('Main Boulevard Gulberg, Lahore')
        ->assertSee('https://facebook.com/safwatravel', false)
        ->assertSee('https://instagram.com/safwatravel', false)
        ->assertSee('https://wa.me/923112223334', false)
        ->assertSee('https://tiktok.com/@safwatravel', false)
        ->assertSee('https://x.com/safwatravel', false)
        ->assertSee('https://linkedin.com/company/safwatravel', false)
        ->assertDontSee('href="#"', false);

    Livewire::test('inc.footer')
        ->assertOk()
        ->assertSee('Trusted guidance for Umrah and international travel.')
        ->assertSee('Safwa Global Travel')
        ->assertSee('Main Boulevard Gulberg, Lahore')
        ->assertSee('+92 311 2223334')
        ->assertSee('+92 322 4445556')
        ->assertSee('support@safwatravel.pk')
        ->assertSee('bookings@safwatravel.pk')
        ->assertSee('https://facebook.com/safwatravel', false)
        ->assertSee('https://instagram.com/safwatravel', false)
        ->assertSee('https://wa.me/923112223334', false)
        ->assertSee('https://tiktok.com/@safwatravel', false)
        ->assertSee('https://x.com/safwatravel', false)
        ->assertSee('https://linkedin.com/company/safwatravel', false)
        ->assertDontSee('href="#"', false);

    Livewire::test('sections.contact.get_in_touch')
        ->assertOk()
        ->assertSee('+92 311 2223334')
        ->assertSee('+92 322 4445556')
        ->assertSee('support@safwatravel.pk')
        ->assertSee('bookings@safwatravel.pk')
        ->assertSee('Main Boulevard Gulberg, Lahore')
        ->assertSee('https://facebook.com/safwatravel', false)
        ->assertSee('https://instagram.com/safwatravel', false)
        ->assertSee('https://wa.me/923112223334', false)
        ->assertSee('https://tiktok.com/@safwatravel', false)
        ->assertSee('https://x.com/safwatravel', false)
        ->assertSee('https://linkedin.com/company/safwatravel', false)
        ->assertDontSee('href="#"', false);
});

test('header, footer, and contact section hide unconfigured social links instead of rendering dead anchors', function () {
    DbConfig::set('general.company', [
        'whatsapp' => '+44 20 8187 3037',
        'social_links' => [
            'facebook' => 'https://www.facebook.com/safwatravels.co.uk/',
            'instagram' => null,
            'tiktok' => null,
            'x' => null,
            'linkedin' => null,
        ],
    ]);

    foreach (['inc.header', 'inc.footer', 'sections.contact.get_in_touch'] as $component) {
        Livewire::test($component)
            ->assertOk()
            ->assertSee('https://www.facebook.com/safwatravels.co.uk/', false)
            ->assertSee('https://wa.me/442081873037', false)
            ->assertDontSee('fa-instagram', false)
            ->assertDontSee('fa-tiktok', false)
            ->assertDontSee('fa-x-twitter', false)
            ->assertDontSee('fa-linkedin-in', false)
            ->assertDontSee('href="#"', false);
    }
});

test('header and footer fall back to default contact details when db_config is empty', function () {
    Livewire::test('inc.header')
        ->assertOk()
        ->assertSee('+92 300 1234567')
        ->assertSee('info@safwatravel.com')
        ->assertSee('Lahore, Pakistan');

    Livewire::test('inc.footer')
        ->assertOk()
        ->assertSee('Lahore, Pakistan')
        ->assertSee('+92 300 1234567')
        ->assertSee('info@safwatravel.com')
        ->assertSee('Safwa Travel');
});

test('navbar uses custom logo and company name from db_config when configured', function () {
    DbConfig::set('general.company', [
        'name' => 'Safwa Global Travel',
        'logo' => 'settings/custom-logo.png',
    ]);

    Livewire::test('inc.navbar')
        ->assertOk()
        ->assertSee('/storage/settings/custom-logo.png', false)
        ->assertSee('alt="Safwa Global Travel Logo"', false);
});

test('guest visiting admin panel is redirected to filament login route', function () {
    $this->get('/admin')
        ->assertRedirect('/admin/login');

    $this->get('/admin/login')
        ->assertOk();
});

test('authenticated admin can access general settings page and persist company details', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(GeneralSettings::class)
        ->assertOk()
        ->fillForm([
            'company' => [
                'name' => 'Safwa Tours',
                'footer_text' => 'Carefully crafted Umrah journeys.',
                'whatsapp' => '+92 300 8889990',
                'address' => 'DHA Phase 5, Lahore',
                'phones' => [
                    ['phone' => '+92 300 8889990'],
                ],
                'emails' => [
                    ['email' => 'hello@safwatours.com'],
                ],
            ],
            'mail' => [
                'host' => 'smtp.mailtrap.io',
                'port' => '2525',
                'encryption' => 'tls',
                'username' => 'mailer-user',
                'password' => 'mailer-pass',
                'from_address' => 'noreply@safwatours.com',
                'from_name' => 'Safwa Tours',
            ],
        ])
        ->callAction('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect(db_config('general.company.address'))->toBe('DHA Phase 5, Lahore');

    Livewire::test('inc.header')
        ->assertOk()
        ->assertSee('+92 300 8889990')
        ->assertSee('hello@safwatours.com')
        ->assertSee('DHA Phase 5, Lahore');

    Livewire::test('inc.footer')
        ->assertOk()
        ->assertSee('Safwa Tours')
        ->assertSee('Carefully crafted Umrah journeys.')
        ->assertSee('+92 300 8889990')
        ->assertSee('hello@safwatours.com')
        ->assertSee('DHA Phase 5, Lahore');
});

test('general settings optimizes and resizes uploaded logo and favicon to webp on public disk', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());

    $logo = UploadedFile::fake()->image('brand-logo.png', 1200, 400);
    $favicon = UploadedFile::fake()->image('brand-favicon.png', 512, 512);

    Livewire::test(GeneralSettings::class)
        ->fillForm([
            'company' => [
                'name' => 'Safwa Travel',
                'footer_text' => 'Trusted travel partner.',
                'logo' => $logo,
                'favicon' => $favicon,
                'phones' => [
                    ['phone' => '+92 300 1234567'],
                ],
                'emails' => [
                    ['email' => 'info@safwatravel.com'],
                ],
            ],
            'mail' => [
                'host' => 'smtp.mailtrap.io',
                'port' => '2525',
                'encryption' => 'tls',
                'username' => 'mailer-user',
                'password' => 'mailer-pass',
                'from_address' => 'noreply@safwatravel.com',
                'from_name' => 'Safwa Travel',
            ],
        ])
        ->callAction('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $storedLogo = db_config('general.company.logo');
    $storedFavicon = db_config('general.company.favicon');

    expect($storedLogo)->toBeString()->toEndWith('.webp')
        ->and($storedFavicon)->toBeString()->toEndWith('.webp');

    Storage::disk('public')->assertExists($storedLogo);
    Storage::disk('public')->assertExists($storedFavicon);

    $logoSize = getimagesize(Storage::disk('public')->path($storedLogo));
    $faviconSize = getimagesize(Storage::disk('public')->path($storedFavicon));

    expect($logoSize[0])->toBeLessThanOrEqual(600)
        ->and($faviconSize[0])->toBeLessThanOrEqual(180)
        ->and($faviconSize[1])->toBeLessThanOrEqual(180);
});
