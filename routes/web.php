<?php

use App\Enums\PolicyType;
use App\Models\UmrahPackage;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

// MIAN PAGES
Route::livewire('/', 'pages::home')->name('home');
Route::livewire('/about-us', 'pages::about')->name('about');
Route::livewire('/contact-us', 'pages::contact')->name('contact');
Route::livewire('/thank-you', 'pages::thank-you')->name('thank-you');

// POLICIES ROUTES
Route::livewire('/policies', 'pages::policies.index')->name('policies.list');
Route::livewire('/policies/{slug}', 'pages::policies.show')->name('policies.show');

// UMRAH ROUTES
Route::livewire('/umrah/packages', 'pages::umrah.index')->name('umrah.list');
Route::livewire('/umrah/packages/{slug}', 'pages::umrah.show')->name('umrah.package');
Route::livewire('/umrah/terms-and-condition', 'pages::umrah.show')->name('umrah.show');

// SEO SITEMAP
Route::get('/sitemap.xml', function (): Response {
    $urls = [
        ['loc' => route('home'), 'changefreq' => 'daily', 'priority' => '1.0'],
        ['loc' => route('umrah.list'), 'changefreq' => 'daily', 'priority' => '0.9'],
        ['loc' => route('about'), 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['loc' => route('contact'), 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => route('policies.list'), 'changefreq' => 'monthly', 'priority' => '0.5'],
    ];

    foreach (PolicyType::cases() as $policy) {
        $urls[] = [
            'loc' => route('policies.show', ['slug' => $policy->slug()]),
            'changefreq' => 'monthly',
            'priority' => '0.4',
        ];
    }

    try {
        $packages = UmrahPackage::query()
            ->active()
            ->ordered()
            ->get(['slug', 'updated_at']);

        foreach ($packages as $package) {
            $urls[] = [
                'loc' => route('umrah.package', ['slug' => $package->slug]),
                'lastmod' => $package->updated_at?->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.85',
            ];
        }
    } catch (Throwable) {
        // Gracefully serve static routes if database is not yet migrated.
    }

    $xml = ['<?xml version="1.0" encoding="UTF-8"?>', '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'];

    foreach ($urls as $url) {
        $xml[] = '  <url>';
        $xml[] = '    <loc>'.e($url['loc']).'</loc>';

        if (! empty($url['lastmod'])) {
            $xml[] = '    <lastmod>'.e($url['lastmod']).'</lastmod>';
        }

        $xml[] = '    <changefreq>'.$url['changefreq'].'</changefreq>';
        $xml[] = '    <priority>'.$url['priority'].'</priority>';
        $xml[] = '  </url>';
    }

    $xml[] = '</urlset>';

    return response(implode("\n", $xml), 200, [
        'Content-Type' => 'application/xml; charset=UTF-8',
    ]);
})->name('sitemap');
