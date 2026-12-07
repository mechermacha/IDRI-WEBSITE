<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    use Translatable;

    public const STATUSES = ['draft', 'published', 'archived'];

    protected $fillable = [
        'department_id', 'created_by', 'title_en', 'title_sw', 'body_en', 'body_sw',
        'status', 'is_pinned', 'published_at', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Announcements visitors can see right now: published, already started,
     * not expired. Pinned first, then newest.
     */
    public function scopeLive(Builder $query): Builder
    {
        return $query
            ->where('status', 'published')
            ->where(fn (Builder $w) => $w->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->where(fn (Builder $w) => $w->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
