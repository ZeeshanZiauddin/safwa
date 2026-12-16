@php
    $siteName = \App\Support\CompanySettings::name();
    $pageTitle = filled($title ?? null) ? $title : $siteName;
    $seoTitle = filled($ogTitle ?? null)
        ? $ogTitle
        : ($pageTitle === $siteName ? $siteName : "{$pageTitle} | {$siteName}");
    $seoDescription = filled($description ?? null)
        ? $description
        : "Explore trusted Umrah packages, worldwide flight deals, and tailored travel arrangements with {$siteName}.";
    $seoKeywords = filled($keywords ?? null)
        ? $keywords
        : 'Umrah packages, cheap flights, flight deals, travel agency, Islamic travel, worldwide flights, Safwa Travel';
    $seoAuthor = filled($author ?? null) ? $author : $siteName;
    $isNoindex = (bool) ($noindex ?? false);
    $robotsContent = $isNoindex
        ? 'noindex, nofollow'
        : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    $canonicalUrl = filled($canonical ?? null) ? $canonical : url()->current();
    $resolvedOgType = filled($ogType ?? null) ? $ogType : 'website';
    $resolvedOgDescription = filled($ogDescription ?? null) ? $ogDescription : $seoDescription;
    $socialImage = filled($ogImage ?? null) ? $ogImage : \App\Support\CompanySettings::logoUrl();
    $socialImageAlt = filled($ogImageAlt ?? null) ? $ogImageAlt : $seoTitle;
    $resolvedTwitterCard = filled($twitterCard ?? null) ? $twitterCard : 'summary_large_image';
    $resolvedTwitterTitle = filled($twitterTitle ?? null) ? $twitterTitle : $seoTitle;
    $resolvedTwitterDescription = filled($twitterDescription ?? null) ? $twitterDescription : $resolvedOgDescription;
    $twitterSite = filled($twitterHandle ?? null) ? $twitterHandle : \App\Support\CompanySettings::twitterHandle();
    $customFavicon = \App\Support\CompanySettings::faviconUrl();
    $structuredData = $schema ?? \App\Support\CompanySettings::structuredData();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- SEO Title --}}
    <title>{{ $pageTitle }}</title>
    <meta name="title" content="{{ $seoTitle }}">

    {{-- Basic SEO --}}
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="author" content="{{ $seoAuthor }}">
    <meta name="robots" content="{{ $robotsContent }}">
    <meta name="googlebot" content="{{ $robotsContent }}">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <meta name="theme-color" content="{{ $themeColor ?? '#111111' }}">
    <meta name="format-detection" content="telephone=no">

    {{-- Canonical URL --}}
    <link rel="canonical" href="{{ $canonicalUrl }}">

    {{-- Open Graph / Facebook / WhatsApp / LinkedIn --}}
    <meta property="og:type" content="{{ $resolvedOgType }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $resolvedOgDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $socialImage }}">
    <meta property="og:image:alt" content="{{ $socialImageAlt }}">
    <meta property="og:locale" content="{{ str_replace('-', '_', app()->getLocale()) }}">

    {{-- Twitter / X Cards --}}
    <meta name="twitter:card" content="{{ $resolvedTwitterCard }}">
    <meta name="twitter:url" content="{{ $canonicalUrl }}">
    <meta name="twitter:title" content="{{ $resolvedTwitterTitle }}">
    <meta name="twitter:description" content="{{ $resolvedTwitterDescription }}">
    <meta name="twitter:image" content="{{ $socialImage }}">
    <meta name="twitter:image:alt" content="{{ $socialImageAlt }}">
    @if ($twitterSite)
        <meta name="twitter:site" content="{{ $twitterSite }}">
    @endif

    {{-- Favicons & App Icons --}}
    @if ($customFavicon)
        <link rel="icon" href="{{ $customFavicon }}">
        <link rel="apple-touch-icon" href="{{ $customFavicon }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    @endif

    {{-- Structured Data (JSON-LD) --}}
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

    {{-- Optional Page-Specific Head Slot --}}
    {{ $head ?? '' }}

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body>
    @persist('header')
    <livewire:inc.header />
    @endpersist


    <div class="topbar-spacer"></div>
    <livewire:inc.navbar />

    {{ $slot }}


    @persist('footer')
    <livewire:inc.footer />
    @endpersist

    @livewireScripts
</body>

</html>