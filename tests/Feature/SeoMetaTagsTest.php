<?php

use App\Enums\PolicyType;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Inerba\DbConfig\DbConfig;

uses(RefreshDatabase::class);

beforeEach(function () {
    Cache::flush();
});

test('home page renders seo, open graph, twitter card, favicon, and json-ld from db_config', function () {
    DbConfig::set('general.company', [
        'name' => 'Safwa Global Travel',
        'logo' => 'settings/brand-logo.png',
        'favicon' => 'settings/brand-favicon.png',
        'address' => 'Hounslow, London',
        'phones' => ['+44 20 8187 3037'],
        'emails' => ['info@safwatravels.co.uk'],
        'social_links' => [
            'facebook' => 'https://www.facebook.com/safwatravels.co.uk/',
            'instagram' => 'https://www.instagram.com/safwatravelsuk/',
            'x' => 'https://x.com/safwatravelsuk',
        ],
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('<title>Home</title>', false)
        ->assertSee('<meta name="title" content="Safwa Global Travel | Umrah Packages &amp; Worldwide Flights">', false)
        ->assertSee('<meta name="author" content="Safwa Global Travel">', false)
        ->assertSee('<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">', false)
        ->assertSee('<link rel="canonical" href="'.route('home').'">', false)
        ->assertSee('<meta property="og:type" content="website">', false)
        ->assertSee('<meta property="og:site_name" content="Safwa Global Travel">', false)
        ->assertSee('<meta property="og:title" content="Safwa Global Travel | Umrah Packages &amp; Worldwide Flights">', false)
        ->assertSee('<meta property="og:url" content="'.route('home').'">', false)
        ->assertSee('/storage/settings/brand-logo.png', false)
        ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
        ->assertSee('<meta name="twitter:site" content="@safwatravelsuk">', false)
        ->assertSee('<link rel="icon" href="'.url('/storage/settings/brand-favicon.png').'">', false)
        ->assertSee('application/ld+json', false)
        ->assertSee('"@type":"TravelAgency"', false)
        ->assertSee('"telephone":"+44 20 8187 3037"', false)
        ->assertSee('"https://www.facebook.com/safwatravels.co.uk/"', false);
});

test('livewire pages render their own page-specific seo and social meta tags', function () {
    $this->get(route('about'))
        ->assertOk()
        ->assertSee('<title>About Us</title>', false)
        ->assertSee('<meta property="og:title" content="About Us | Safwa Travel">', false)
        ->assertSee('<link rel="canonical" href="'.route('about').'">', false);

    $this->get(route('umrah.list'))
        ->assertOk()
        ->assertSee('<title>Umrah Packages</title>', false)
        ->assertSee('<meta property="og:title" content="Umrah Packages | Safwa Travel">', false)
        ->assertSee('<link rel="canonical" href="'.route('umrah.list').'">', false);

    $this->get(route('umrah.show'))
        ->assertOk()
        ->assertSee('<title>Umrah Package Details</title>', false)
        ->assertSee('<meta property="og:type" content="article">', false)
        ->assertSee('<link rel="canonical" href="'.route('umrah.show').'">', false)
        ->assertSee('class="policy-hero policy-hero--compact"', false)
        ->assertSee('<h1>Umrah Package Details</h1>', false)
        ->assertSee('class="hero-breadcrumb"', false)
        ->assertSee(route('umrah.list'), false)
        ->assertDontSee('href="/umrah"', false);

    $policy = PolicyType::PrivacyPolicy;

    $this->get(route('policies.show', ['slug' => $policy->slug()]))
        ->assertOk()
        ->assertSee('<title>Privacy Policy</title>', false)
        ->assertSee('<meta property="og:type" content="article">', false)
        ->assertSee('<meta name="description" content="'.e($policy->description()).'">', false)
        ->assertSee('<meta property="og:description" content="'.e($policy->description()).'">', false)
        ->assertSee('<meta name="twitter:description" content="'.e($policy->description()).'">', false)
        ->assertSee('<link rel="canonical" href="'.route('policies.show', ['slug' => $policy->slug()]).'">', false);
});

test('thank you page sets noindex robots meta tags', function () {
    $lead = Lead::factory()->flights()->create();

    $this->withSession(['last_submitted_lead_id' => $lead->id])
        ->get(route('thank-you'))
        ->assertOk()
        ->assertSee('<title>Thank You</title>', false)
        ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
        ->assertSee('<meta name="googlebot" content="noindex, nofollow">', false);
});
