<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class CompanySettings
{
    public const DEFAULT_NAME = 'Safwa Travel';

    public const DEFAULT_FOOTER_TEXT = 'Making your sacred journey meaningful through thoughtful planning, dedicated assistance and comfortable travel arrangements.';

    public const DEFAULT_ADDRESS = 'Lahore, Pakistan';

    public const DEFAULT_PHONE = '+92 300 1234567';

    public const DEFAULT_EMAIL = 'info@safwatravel.com';

    public static function get(string $key, mixed $default = null): mixed
    {
        try {
            $value = db_config($key, $default);

            return filled($value) ? $value : $default;
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function name(): string
    {
        return (string) self::get('general.company.name', self::DEFAULT_NAME);
    }

    public static function footerText(): string
    {
        return (string) self::get('general.company.footer_text', self::DEFAULT_FOOTER_TEXT);
    }

    public static function logoUrl(): string
    {
        $logo = self::get('general.company.logo');

        return is_string($logo) && filled($logo)
            ? Storage::disk('public')->url($logo)
            : asset('logo.png');
    }

    public static function faviconUrl(): ?string
    {
        $favicon = self::get('general.company.favicon');

        return is_string($favicon) && filled($favicon)
            ? Storage::disk('public')->url($favicon)
            : null;
    }

    public static function twitterHandle(): ?string
    {
        $xUrl = self::normalizeUrl(self::get('general.company.social_links.x'));

        if ($xUrl === null) {
            return null;
        }

        $path = trim((string) parse_url($xUrl, PHP_URL_PATH), '/');
        $handle = ltrim(explode('/', $path)[0], '@');

        return $handle !== '' ? '@'.$handle : null;
    }

    /**
     * @return array<string, mixed>
     */
    public static function structuredData(): array
    {
        $phones = self::phones();
        $emails = self::emails();
        $sameAs = array_values(array_filter(
            array_map(
                static fn (array $social): ?string => $social['key'] !== 'whatsapp' ? $social['url'] : null,
                self::socialLinks(),
            ),
        ));

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'TravelAgency',
            'name' => self::name(),
            'url' => url('/'),
            'logo' => self::logoUrl(),
            'telephone' => $phones[0],
            'email' => $emails[0],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => self::address(),
            ],
        ];

        if ($sameAs !== []) {
            $schema['sameAs'] = $sameAs;
        }

        return $schema;
    }

    public static function address(): string
    {
        return (string) self::get('general.company.address', self::DEFAULT_ADDRESS);
    }

    /**
     * @return array<int, string>
     */
    public static function phones(): array
    {
        return self::getList('general.company.phones', [self::DEFAULT_PHONE], 'phone');
    }

    /**
     * @return array<int, string>
     */
    public static function emails(): array
    {
        return self::getList('general.company.emails', [self::DEFAULT_EMAIL], 'email');
    }

    public static function phoneHref(string $phone): string
    {
        return (string) preg_replace('/[^\d+]/', '', $phone);
    }

    public static function whatsappUrl(): ?string
    {
        $whatsapp = self::get('general.company.whatsapp');

        if (! is_string($whatsapp) || blank($whatsapp)) {
            return null;
        }

        $whatsapp = trim($whatsapp);

        if (str_starts_with($whatsapp, 'http://') || str_starts_with($whatsapp, 'https://')) {
            return $whatsapp;
        }

        $digits = preg_replace('/\D+/', '', $whatsapp);

        return filled($digits) ? 'https://wa.me/'.$digits : null;
    }

    /**
     * @return array<int, array{key: string, label: string, url: string, icon: string}>
     */
    public static function socialLinks(): array
    {
        $candidates = [
            [
                'key' => 'facebook',
                'label' => 'Facebook',
                'url' => self::normalizeUrl(self::get('general.company.social_links.facebook')),
                'icon' => 'fa-brands fa-facebook-f',
            ],
            [
                'key' => 'instagram',
                'label' => 'Instagram',
                'url' => self::normalizeUrl(self::get('general.company.social_links.instagram')),
                'icon' => 'fa-brands fa-instagram',
            ],
            [
                'key' => 'whatsapp',
                'label' => 'WhatsApp',
                'url' => self::whatsappUrl(),
                'icon' => 'fa-brands fa-whatsapp',
            ],
            [
                'key' => 'tiktok',
                'label' => 'TikTok',
                'url' => self::normalizeUrl(self::get('general.company.social_links.tiktok')),
                'icon' => 'fa-brands fa-tiktok',
            ],
            [
                'key' => 'x',
                'label' => 'X',
                'url' => self::normalizeUrl(self::get('general.company.social_links.x')),
                'icon' => 'fa-brands fa-x-twitter',
            ],
            [
                'key' => 'linkedin',
                'label' => 'LinkedIn',
                'url' => self::normalizeUrl(self::get('general.company.social_links.linkedin')),
                'icon' => 'fa-brands fa-linkedin-in',
            ],
        ];

        return array_values(array_filter(
            $candidates,
            static fn (array $item): bool => filled($item['url']),
        ));
    }

    /**
     * @param  array<int, string>  $fallback
     * @return array<int, string>
     */
    private static function getList(string $key, array $fallback, string $nestedKey): array
    {
        $items = self::get($key, $fallback);

        if (! is_array($items)) {
            $items = filled($items) ? [(string) $items] : [];
        }

        $normalized = array_values(array_filter(array_map(
            static function (mixed $item) use ($nestedKey): string {
                if (is_array($item)) {
                    return trim((string) ($item[$nestedKey] ?? ''));
                }

                return trim((string) $item);
            },
            $items
        ), static fn (string $value): bool => $value !== ''));

        return $normalized !== [] ? $normalized : $fallback;
    }

    private static function normalizeUrl(mixed $url): ?string
    {
        if (! is_string($url) || blank($url)) {
            return null;
        }

        $url = trim($url);

        if (! str_starts_with($url, 'http://') && ! str_starts_with($url, 'https://')) {
            return null;
        }

        return $url;
    }
}
