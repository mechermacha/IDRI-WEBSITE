<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    use Translatable;

    public const STATUSES = ['planned', 'ongoing', 'on_hold', 'completed', 'closed'];

    protected $fillable = [
        'department_id', 'title_en', 'title_sw', 'description_en', 'description_sw',
        'location', 'status', 'is_published', 'started_on', 'completed_on',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'started_on' => 'date',
            'completed_on' => 'date',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
