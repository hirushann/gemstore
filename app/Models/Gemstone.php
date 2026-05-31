<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Gemstone extends Model
{
    use HasFactory, SoftDeletes, HasSlug, LogsActivity;

    protected $fillable = [
        'category_id',
        'shape_id',
        'basic_color_id',
        'trade_color_id',
        'origin_id',
        'location_id',
        'treatment_id',
        'certificate_id',
        'clarity_id',
        'cut_grade_id',
        'selection_type_id',
        'title',
        'slug',
        'sku',
        'short_description',
        'description',
        'gemologist_notes',
        'status',
        'availability',
        'is_featured',
        'is_new_arrival',
        'is_investment_stone',
        'price',
        'carat_weight',
        'price_per_carat',
        'dimensions',
        'certificate_number',
        'meta_title',
        'meta_description',
        'canonical_url',
        'og_image',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured'         => 'boolean',
            'is_new_arrival'      => 'boolean',
            'is_investment_stone' => 'boolean',
            'price'               => 'decimal:2',
            'carat_weight'        => 'decimal:3',
            'price_per_carat'     => 'decimal:2',
            'sort_order'          => 'integer',
            'deleted_at'          => 'datetime',
        ];
    }

    // ── Sluggable ──────────────────────────────────────────────────────────────

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->slugsShouldBeNoLongerThan(200)
            ->doNotGenerateSlugsOnUpdate();  // Allow manual override
    }

    public function getRouteKeyName(): string
    {
        return 'id'; // Use ID in admin URLs; slug for public frontend later
    }

    // ── Activity Log ──────────────────────────────────────────────────────────

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn (string $eventName) => "Gemstone was {$eventName}");
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeAvailable($query)
    {
        return $query->where('availability', 'available');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeNewArrivals($query)
    {
        return $query->where('is_new_arrival', true);
    }

    public function scopeMissingImages($query)
    {
        return $query->doesntHave('media');
    }

    public function scopeMissingSeo($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('meta_title')->orWhereNull('meta_description');
        });
    }

    // ── Model Events ──────────────────────────────────────────────────────────

    protected static function booted(): void
    {
        // Auto-calculate price per carat whenever price or weight changes
        static::saving(function (Gemstone $gemstone) {
            if ($gemstone->price && $gemstone->carat_weight && $gemstone->carat_weight > 0) {
                $gemstone->price_per_carat = round($gemstone->price / $gemstone->carat_weight, 2);
            }
        });
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(GemstoneCategory::class, 'category_id');
    }

    public function shape(): BelongsTo
    {
        return $this->belongsTo(Shape::class);
    }

    public function basicColor(): BelongsTo
    {
        return $this->belongsTo(BasicColor::class);
    }

    public function tradeColor(): BelongsTo
    {
        return $this->belongsTo(TradeColor::class);
    }

    public function origin(): BelongsTo
    {
        return $this->belongsTo(Origin::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function treatment(): BelongsTo
    {
        return $this->belongsTo(Treatment::class);
    }

    public function certificate(): BelongsTo
    {
        return $this->belongsTo(Certificate::class);
    }

    public function clarity(): BelongsTo
    {
        return $this->belongsTo(Clarity::class);
    }

    public function cutGrade(): BelongsTo
    {
        return $this->belongsTo(CutGrade::class);
    }

    public function selectionType(): BelongsTo
    {
        return $this->belongsTo(SelectionType::class);
    }

    /**
     * All media files (images + videos), ordered.
     */
    public function media(): HasMany
    {
        return $this->hasMany(GemstoneMedia::class)->orderBy('sort_order');
    }

    /**
     * Only image media.
     */
    public function images(): HasMany
    {
        return $this->hasMany(GemstoneMedia::class)->where('type', 'image')->orderBy('sort_order');
    }

    /**
     * The primary/hero image.
     */
    public function primaryImage(): HasOne
    {
        return $this->hasOne(GemstoneMedia::class)->where('is_primary', true)->where('type', 'image');
    }

    /**
     * Recommended gemstones (many-to-many self-referential via pivot table).
     */
    public function recommendations(): BelongsToMany
    {
        return $this->belongsToMany(
            Gemstone::class,
            'gemstone_recommendations',
            'gemstone_id',
            'recommended_gemstone_id'
        )->withPivot('sort_order')->orderByPivot('sort_order');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    /**
     * Get the primary image URL or null.
     */
    public function getPrimaryImageUrlAttribute(): ?string
    {
        return $this->primaryImage?->url;
    }

    /**
     * Get a thumbnail URL (first image, fallback).
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->primaryImage?->url ?? $this->images->first()?->url;
    }

    /**
     * Whether this gemstone is fully published and available.
     */
    public function isListed(): bool
    {
        return $this->status === 'published' && $this->availability === 'available';
    }

    /**
     * Formatted price with currency symbol.
     */
    public function getFormattedPriceAttribute(): string
    {
        return $this->price ? '$' . number_format($this->price, 2) : '—';
    }
}
