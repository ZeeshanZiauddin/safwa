<?php

namespace App\Models;

use App\Support\CompanySettings;
use Carbon\CarbonImmutable;
use Database\Factories\UmrahPackageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int|null $umrah_category_id
 * @property string $title
 * @property string $slug
 * @property string|null $badge_text
 * @property string $status_label
 * @property string|null $short_description
 * @property string|null $price
 * @property string $currency
 * @property string|null $price_label
 * @property string|null $price_note
 * @property string|null $duration
 * @property string|null $dates_label
 * @property string|null $location_label
 * @property string|null $accommodation_summary
 * @property string|null $departure_cities
 * @property string|null $travelers_label
 * @property string|null $overview
 * @property string|null $note_title
 * @property string|null $note_body
 * @property array<int, string|array{feature?: string}>|null $features
 * @property string|null $makkah_hotel_name
 * @property int|null $makkah_hotel_rating
 * @property int|null $makkah_nights
 * @property string|null $makkah_distance
 * @property string|null $makkah_hotel_description
 * @property string|null $makkah_hotel_image
 * @property string|null $madinah_hotel_name
 * @property int|null $madinah_hotel_rating
 * @property int|null $madinah_nights
 * @property string|null $madinah_distance
 * @property string|null $madinah_hotel_description
 * @property string|null $madinah_hotel_image
 * @property string|null $featured_image
 * @property array<int, string>|null $gallery
 * @property string|null $meta_title
 * @property string|null $meta_description
 * @property string|null $meta_keywords
 * @property bool $is_featured
 * @property bool $is_active
 * @property int $sort_order
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property-read UmrahCategory|null $category
 */
#[Fillable([
    'umrah_category_id',
    'title',
    'slug',
    'badge_text',
    'status_label',
    'short_description',
    'price',
    'currency',
    'price_label',
    'price_note',
    'duration',
    'dates_label',
    'location_label',
    'accommodation_summary',
    'departure_cities',
    'travelers_label',
    'overview',
    'note_title',
    'note_body',
    'features',
    'makkah_hotel_name',
    'makkah_hotel_rating',
    'makkah_nights',
    'makkah_distance',
    'makkah_hotel_description',
    'makkah_hotel_image',
    'madinah_hotel_name',
    'madinah_hotel_rating',
    'madinah_nights',
    'madinah_distance',
    'madinah_hotel_description',
    'madinah_hotel_image',
    'featured_image',
    'gallery',
    'meta_title',
    'meta_description',
    'meta_keywords',
    'is_featured',
    'is_active',
    'sort_order',
])]
class UmrahPackage extends Model
{
    /** @use HasFactory<UmrahPackageFactory> */
    use HasFactory;

    public const DEFAULT_FEATURED_IMAGE = 'https://images.unsplash.com/photo-1564769625905-50e93615e769?auto=format&fit=crop&w=1200&q=85';

    public const DEFAULT_MAKKAH_IMAGE = 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=800&q=85';

    public const DEFAULT_MADINAH_IMAGE = 'https://images.unsplash.com/photo-1519817650390-64a93db51149?auto=format&fit=crop&w=800&q=85';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'features' => 'array',
            'gallery' => 'array',
            'makkah_hotel_rating' => 'integer',
            'makkah_nights' => 'integer',
            'madinah_hotel_rating' => 'integer',
            'madinah_nights' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<UmrahCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(UmrahCategory::class, 'umrah_category_id');
    }

    /**
     * @param  Builder<UmrahPackage>  $query
     * @return Builder<UmrahPackage>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<UmrahPackage>  $query
     * @return Builder<UmrahPackage>
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * @param  Builder<UmrahPackage>  $query
     * @return Builder<UmrahPackage>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }

    public function url(): string
    {
        return route('umrah.package', ['slug' => $this->slug]);
    }

    public function featuredImageUrl(): string
    {
        return self::resolveImageUrl($this->featured_image, self::DEFAULT_FEATURED_IMAGE);
    }

    public function makkahHotelImageUrl(): string
    {
        return self::resolveImageUrl($this->makkah_hotel_image, self::DEFAULT_MAKKAH_IMAGE);
    }

    public function madinahHotelImageUrl(): string
    {
        return self::resolveImageUrl($this->madinah_hotel_image, self::DEFAULT_MADINAH_IMAGE);
    }

    /**
     * @return array<int, string>
     */
    public function galleryUrls(): array
    {
        $urls = [];

        if (filled($this->featured_image)) {
            $urls[] = $this->featuredImageUrl();
        }

        foreach ($this->gallery ?? [] as $image) {
            if (filled($image)) {
                $resolved = self::resolveImageUrl($image, '');
                if ($resolved !== '' && ! in_array($resolved, $urls, true)) {
                    $urls[] = $resolved;
                }
            }
        }

        if ($urls === []) {
            return [
                self::DEFAULT_FEATURED_IMAGE,
                'https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?auto=format&fit=crop&w=1400&q=85',
                self::DEFAULT_MADINAH_IMAGE,
                self::DEFAULT_MAKKAH_IMAGE,
            ];
        }

        return $urls;
    }

    /**
     * @return array<int, string>
     */
    public function featureList(): array
    {
        $items = [];

        foreach ($this->features ?? [] as $feature) {
            if (is_array($feature)) {
                $text = trim((string) ($feature['feature'] ?? ''));
            } else {
                $text = trim((string) $feature);
            }

            if ($text !== '') {
                $items[] = $text;
            }
        }

        return $items;
    }

    public function formattedPrice(): string
    {
        if ($this->price === null || (float) $this->price <= 0) {
            return filled($this->price_label) ? $this->price_label : 'Request a Quote';
        }

        $symbol = match (strtoupper($this->currency ?: 'GBP')) {
            'GBP' => '£',
            'USD' => '$',
            'EUR' => '€',
            'PKR' => 'PKR ',
            'SAR' => 'SAR ',
            default => strtoupper($this->currency).' ',
        };

        $amount = (float) $this->price;
        $formatted = fmod($amount, 1.0) === 0.0
            ? number_format($amount, 0)
            : number_format($amount, 2);

        return $symbol.$formatted;
    }

    public function seoTitle(): string
    {
        return filled($this->meta_title) ? (string) $this->meta_title : $this->title;
    }

    public function seoDescription(): string
    {
        if (filled($this->meta_description)) {
            return (string) $this->meta_description;
        }

        if (filled($this->short_description)) {
            return (string) $this->short_description;
        }

        $plainOverview = trim(preg_replace('/\s+/', ' ', strip_tags((string) $this->overview)) ?? '');

        if ($plainOverview !== '') {
            return str($plainOverview)->limit(160)->toString();
        }

        $siteName = CompanySettings::name();

        return "Book {$this->title} with {$siteName}. Includes curated Makkah and Madinah hotels, visa support, and tailored travel arrangements.";
    }

    public function seoKeywords(): string
    {
        if (filled($this->meta_keywords)) {
            return (string) $this->meta_keywords;
        }

        $parts = array_filter([
            $this->title,
            $this->category?->name ? "{$this->category->name} Umrah package" : null,
            $this->duration ? "{$this->duration} Umrah package" : null,
            $this->makkah_hotel_name,
            $this->madinah_hotel_name,
            'Umrah packages',
            CompanySettings::name(),
        ]);

        return implode(', ', $parts);
    }

    /**
     * Build a complete JSON-LD @graph combining BreadcrumbList, TravelAgency, and dual-typed TouristTrip + Product.
     *
     * @return array<string, mixed>
     */
    public function schemaGraph(): array
    {
        $url = $this->url();
        $siteName = CompanySettings::name();
        $provider = CompanySettings::structuredData();
        unset($provider['@context']);
        $provider['@id'] = url('/').'#organization';

        $itineraryItems = [];
        $position = 1;

        if (filled($this->makkah_hotel_name) || filled($this->makkah_hotel_description)) {
            $makkahDesc = array_filter([
                $this->makkah_nights ? "{$this->makkah_nights} nights in Makkah" : null,
                $this->makkah_hotel_rating ? "{$this->makkah_hotel_rating}-star accommodation" : null,
                $this->makkah_distance,
                $this->makkah_hotel_description,
            ]);

            $itineraryItems[] = [
                '@type' => 'ListItem',
                'position' => $position++,
                'item' => [
                    '@type' => 'TouristAttraction',
                    'name' => $this->makkah_hotel_name ? "Makkah Stay — {$this->makkah_hotel_name}" : 'Makkah Al-Mukarramah',
                    'description' => implode('. ', $makkahDesc) ?: 'Sacred Umrah stay in Makkah Al-Mukarramah.',
                ],
            ];
        }

        if (filled($this->madinah_hotel_name) || filled($this->madinah_hotel_description)) {
            $madinahDesc = array_filter([
                $this->madinah_nights ? "{$this->madinah_nights} nights in Madinah" : null,
                $this->madinah_hotel_rating ? "{$this->madinah_hotel_rating}-star accommodation" : null,
                $this->madinah_distance,
                $this->madinah_hotel_description,
            ]);

            $itineraryItems[] = [
                '@type' => 'ListItem',
                'position' => $position++,
                'item' => [
                    '@type' => 'TouristAttraction',
                    'name' => $this->madinah_hotel_name ? "Madinah Stay — {$this->madinah_hotel_name}" : 'Madinah Al-Munawwarah',
                    'description' => implode('. ', $madinahDesc) ?: 'Peaceful stay in Madinah Al-Munawwarah.',
                ],
            ];
        }

        $touristTypes = ['Umrah Pilgrims'];

        if (filled($this->travelers_label)) {
            $touristTypes[] = $this->travelers_label;
        }

        $tripNode = [
            '@type' => ['TouristTrip', 'Product'],
            '@id' => $url.'#touristtrip',
            'name' => $this->title,
            'description' => $this->seoDescription(),
            'url' => $url,
            'image' => $this->galleryUrls(),
            'category' => $this->category->name ?? 'Umrah Packages',
            'touristType' => $touristTypes,
            'brand' => [
                '@type' => 'Brand',
                'name' => $siteName,
            ],
            'provider' => [
                '@id' => url('/').'#organization',
            ],
        ];

        if ($itineraryItems !== []) {
            $tripNode['itinerary'] = [
                '@type' => 'ItemList',
                'itemListElement' => $itineraryItems,
            ];
        }

        $offer = [
            '@type' => 'Offer',
            '@id' => $url.'#offer',
            'url' => $url.'#book',
            'availability' => 'https://schema.org/InStock',
            'seller' => [
                '@id' => url('/').'#organization',
            ],
        ];

        if ($this->price !== null && (float) $this->price > 0) {
            $offer['price'] = number_format((float) $this->price, 2, '.', '');
            $offer['priceCurrency'] = strtoupper($this->currency ?: 'GBP');
        }

        $tripNode['offers'] = $offer;

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                $provider,
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $url.'#breadcrumb',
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
                            'item' => route('umrah.list'),
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 3,
                            'name' => $this->title,
                            'item' => $url,
                        ],
                    ],
                ],
                $tripNode,
            ],
        ];
    }

    private static function resolveImageUrl(?string $path, string $fallback): string
    {
        if (blank($path)) {
            return $fallback;
        }

        $path = trim($path);

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}
