<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'symbol',
        'exchange_rate',
        'is_default',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'exchange_rate' => 'decimal:6',
            'is_default'    => 'boolean',
            'is_active'     => 'boolean',
        ];
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    /**
     * Get the default currency or fall back to USD.
     */
    public static function getDefault(): static
    {
        return static::where('is_default', true)->first()
            ?? static::where('code', 'USD')->first()
            ?? static::first()
            ?? new static([
                'code' => 'USD',
                'name' => 'US Dollar',
                'symbol' => '$',
                'exchange_rate' => 1.0,
                'is_default' => true,
                'is_active' => true,
            ]);
    }

    /**
     * Convert an amount from USD to this currency.
     */
    public function convertFromUsd(float $usdAmount): float
    {
        return round($usdAmount * $this->exchange_rate, 2);
    }

    /**
     * Format an amount with this currency's symbol.
     */
    public function format(float $amount): string
    {
        return $this->symbol . number_format($amount, 2);
    }
}
