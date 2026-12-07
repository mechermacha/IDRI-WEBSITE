<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FurnitureProduct extends Model
{
    use Translatable;

    protected $fillable = [
        'furniture_category_id', 'name_en', 'name_sw', 'description_en', 'description_sw',
        'width_mm', 'depth_mm', 'height_mm', 'materials_en', 'materials_sw',
        'availability', 'indicative_price', 'quotation_only', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'quotation_only' => 'boolean',
            'is_published' => 'boolean',
            'indicative_price' => 'decimal:2',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(FurnitureCategory::class, 'furniture_category_id');
    }

    /** "1800 × 900 × 750 mm", or null when no size is stored. */
    public function getDimensionsAttribute(): ?string
    {
        if (! $this->width_mm || ! $this->depth_mm || ! $this->height_mm) {
            return null;
        }

        return $this->width_mm . ' × ' . $this->depth_mm . ' × ' . $this->height_mm . ' mm';
    }
}
