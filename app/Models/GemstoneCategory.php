<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class GemstoneCategory extends Model
{
    use HasFactory, SoftDeletes, HasSlug;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'image',
        'meta_title',
        'meta_description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active'  => 'boolean',
            'sort_order' => 'integer',
            'deleted_at' => 'datetime',
        ];
    }

    // ── Sluggable ──────────────────────────────────────────────────────────────

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug')
            ->slugsShouldBeNoLongerThan(100)
            ->doNotGenerateSlugsOnUpdate();  // Manual override allowed
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ── Scopes ─────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // ── Relationships ──────────────────────────────────────────────────────────

    /**
     * Parent category (self-referential).
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(GemstoneCategory::class, 'parent_id');
    }

    /**
     * Child categories (self-referential).
     */
    public function children(): HasMany
    {
        return $this->hasMany(GemstoneCategory::class, 'parent_id')->orderBy('sort_order');
    }

    /**
     * All gemstones in this category.
     */
    public function gemstones(): HasMany
    {
        return $this->hasMany(Gemstone::class, 'category_id');
    }

    // ── Helpers ─────────────────────────────────────────────────────────────────

    /**
     * Check if this category has a parent.
     */
    public function isRoot(): bool
    {
        return is_null($this->parent_id);
    }

    /**
     * Get the category image URL or a placeholder.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
