<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class GemstoneMedia extends Model
{
    protected $table = 'gemstone_media';

    protected $fillable = [
        'gemstone_id',
        'type',
        'path',
        'disk',
        'alt_text',
        'is_primary',
        'sort_order',
        'file_size',
        'mime_type',
    ];

    protected function casts(): array
    {
        return [
            'is_primary'  => 'boolean',
            'sort_order'  => 'integer',
            'file_size'   => 'integer',
        ];
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function gemstone(): BelongsTo
    {
        return $this->belongsTo(Gemstone::class);
    }

    // ── Accessors ─────────────────────────────────────────────────────────────

    /**
     * Get the public URL for this media item.
     * Handles both local storage and S3 transparently.
     */
    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk ?? 'public')->url($this->path);
    }

    /**
     * Human-readable file size.
     */
    public function getHumanFileSizeAttribute(): string
    {
        if (! $this->file_size) {
            return '—';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $size  = $this->file_size;
        $unit  = 0;

        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }

        return round($size, 1) . ' ' . $units[$unit];
    }

    /**
     * Whether this is an image type.
     */
    public function isImage(): bool
    {
        return $this->type === 'image';
    }

    /**
     * Whether this is a video type.
     */
    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeImages($query)
    {
        return $query->where('type', 'image');
    }

    public function scopeVideos($query)
    {
        return $query->where('type', 'video');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
