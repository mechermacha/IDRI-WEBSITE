<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use Translatable;

    protected $fillable = [
        'slug', 'name_en', 'name_sw', 'description_en', 'description_sw',
        'services_en', 'services_sw', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'services_en' => 'array',
            'services_sw' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }
}
