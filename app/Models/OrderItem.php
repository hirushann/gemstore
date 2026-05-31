<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'gemstone_id',
        'gemstone_title',
        'gemstone_sku',
        'price_snapshot',
        'carat_weight',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'price_snapshot' => 'decimal:2',
            'carat_weight'   => 'decimal:3',
            'quantity'       => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * The live gemstone record — may be null if gem was soft-deleted.
     */
    public function gemstone(): BelongsTo
    {
        return $this->belongsTo(Gemstone::class)->withTrashed();
    }

    /**
     * Line total for this item.
     */
    public function getLineTotalAttribute(): float
    {
        return $this->price_snapshot * $this->quantity;
    }
}
