<?php

namespace App\Support;

use App\Models\UmrahPackage;
use Illuminate\Support\Collection;

class UmrahSeo
{
    /**
     * @return array<int, array{question: string, answer: string}>
     */
    public static function defaultFaqs(): array
    {
        return [
            [
                'question' => 'What is included in an Umrah package?',
                'answer' => 'Package inclusions depend on the selected option. They may include flights, accommodation, transportation and visa-related assistance. Confirm all inclusions with our team before booking.',
            ],
            [
                'question' => 'How can I book an Umrah package?',
                'answer' => 'Contact Safwa with your preferred travel dates, number of travelers and package requirements. Our team can guide you through the enquiry process.',
            ],
            [
                'question' => 'Can I choose my hotel?',
                'answer' => 'Hotel preferences can be discussed during your enquiry. Available hotels, location, room types and prices depend on your selected package and availability.',
            ],
            [
                'question' => 'What documents are required for Umrah?',
                'answer' => 'Requirements may include a valid passport and other documents according to current Saudi regulations. Contact our team for up-to-date requirements before travelling.',
            ],
            [
                'question' => 'Can families travel together?',
                'answer' => 'Yes, you can enquire about family travel arrangements. Share the number of adults and children so that suitable options can be discussed.',
            ],
            [
                'question' => 'How can I get current package prices?',
                'answer' => 'Package prices vary according to dates, hotels, flights, duration and availability. Contact Safwa to request a current quotation.',
            ],
        ];
    }

    /**
     * @param  Collection<int, UmrahPackage>  $packages
     * @return array<string, mixed>
     */
    public static function homeGraph(Collection $packages): array
    {
        $organization = CompanySettings::structuredData();
        unset($organization['@context']);
        $organization['@id'] = url('/').'#organization';

        $graph = [
            $organization,
            [
                '@type' => 'WebSite',
                '@id' => url('/').'#website',
                'name' => CompanySettings::name(),
                'url' => route('home'),
                'publisher' => ['@id' => url('/').'#organization'],
            ],
        ];

        if ($packages->isNotEmpty()) {
            $graph[] = self::packageItemList($packages, route('home').'#featured-packages', 'Featured Umrah Packages');
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }

    /**
     * @param  Collection<int, UmrahPackage>  $packages
     * @return array<string, mixed>
     */
    public static function listGraph(Collection $packages): array
    {
        $listUrl = route('umrah.list');
        $organization = CompanySettings::structuredData();
        unset($organization['@context']);
        $organization['@id'] = url('/').'#organization';

        $graph = [
            $organization,
            [
                '@type' => 'BreadcrumbList',
                '@id' => $listUrl.'#breadcrumb',
                'itemListElement' => [
                    [
                        '@type' => 'ListItem',
                        'position' => 1,
                        'name' => 'Home',
                        'item' => route('home'),
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => 'Umrah Packages',
                        'item' => $listUrl,
                    ],
                ],
            ],
            [
                '@type' => 'CollectionPage',
                '@id' => $listUrl.'#webpage',
                'url' => $listUrl,
                'name' => 'Umrah Packages',
                'isPartOf' => ['@id' => url('/').'#website'],
                'about' => ['@id' => url('/').'#organization'],
            ],
        ];

        if ($packages->isNotEmpty()) {
            $graph[] = self::packageItemList($packages, $listUrl.'#itemlist', 'Umrah Packages');
        }

        $graph[] = [
            '@type' => 'FAQPage',
            '@id' => $listUrl.'#faq',
            'mainEntity' => array_map(
                static fn (array $faq): array => [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $faq['answer'],
                    ],
                ],
                self::defaultFaqs()
            ),
        ];

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }

    /**
     * @param  Collection<int, UmrahPackage>  $packages
     * @return array<string, mixed>
     */
    private static function packageItemList(Collection $packages, string $id, string $name): array
    {
        $items = [];

        foreach ($packages->values() as $index => $package) {
            $tripItem = [
                '@type' => ['TouristTrip', 'Product'],
                'name' => $package->title,
                'description' => $package->seoDescription(),
                'url' => $package->url(),
                'image' => $package->featuredImageUrl(),
            ];

            if ($package->price !== null && (float) $package->price > 0) {
                $tripItem['offers'] = [
                    '@type' => 'Offer',
                    'price' => number_format((float) $package->price, 2, '.', ''),
                    'priceCurrency' => strtoupper($package->currency ?: 'GBP'),
                    'availability' => 'https://schema.org/InStock',
                    'url' => $package->url(),
                ];
            }

            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'url' => $package->url(),
                'item' => $tripItem,
            ];
        }

        return [
            '@type' => 'ItemList',
            '@id' => $id,
            'name' => $name,
            'numberOfItems' => count($items),
            'itemListElement' => $items,
        ];
    }
}
