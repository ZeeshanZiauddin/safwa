<?php

namespace App\Models;

use App\LeadFormType;
use Carbon\CarbonImmutable;
use Database\Factories\LeadFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property LeadFormType $form_type
 * @property CarbonImmutable $submitted_at
 * @property string|null $page_url
 * @property array<string, mixed> $data
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable(['form_type', 'submitted_at', 'page_url', 'data'])]
class Lead extends Model
{
    /** @use HasFactory<LeadFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'form_type' => LeadFormType::class,
            'submitted_at' => 'datetime',
            'data' => 'array',
        ];
    }
}
