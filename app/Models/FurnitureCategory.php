<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FurnitureCategory extends Model
{
    use Translatable;

    protected $fillable = ['slug', 'name_en', 'name_sw', 'sort_order'];

    public function products(): HasMany
    {
        return $this->hasMany(FurnitureProduct::class);
    }
}
