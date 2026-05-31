<?php

namespace App\Models\Concerns;

/**
 * Shared behaviour for simple gemstone attribute lookup models.
 * Applied to: Shape, BasicColor, TradeColor, Origin, Location,
 *             Treatment, Certificate, Clarity, CutGrade, SelectionType
 */
trait HasAttributeDefaults
{
    protected function casts(): array
    {
        return [
            'is_active'  => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Gemstones using this attribute.
     */
    public function gemstones()
    {
        return $this->hasMany(Gemstone::class, $this->getForeignKey());
    }
}
