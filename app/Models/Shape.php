<?php

namespace App\Models;

use App\Models\Concerns\HasAttributeDefaults;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Shape extends Model
{
    use HasFactory, HasAttributeDefaults, HasSlug;

    protected $fillable = ['name', 'slug', 'icon', 'sort_order', 'is_active'];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    public function gemstones(): HasMany
    {
        return $this->hasMany(Gemstone::class);
    }
}
