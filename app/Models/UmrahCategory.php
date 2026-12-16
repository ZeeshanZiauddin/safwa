<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\UmrahCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $tagline
 * @property string|null $description
 * @property bool $is_featured
 * @property bool $is_active
 * @property int $sort_order
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable([
    'name',
    'slug',
    'tagline',
    'description',
    'is_featured',
    'is_active',
    'sort_order',
])]
class UmrahCategory extends Model
{
    /** @use HasFactory<UmrahCategoryFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return HasMany<UmrahPackage, $this>
     */
    public function packages(): HasMany
    {
        return $this->hasMany(UmrahPackage::class);
    }

    /**
     * @param  Builder<UmrahCategory>  $query
     * @return Builder<UmrahCategory>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<UmrahCategory>  $query
     * @return Builder<UmrahCategory>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
