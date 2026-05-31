<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

class Order extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'customer_id',
        'order_number',
        'status',
        'payment_status',
        'currency_code',
        'subtotal',
        'discount_amount',
        'total',
        'tracking_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'customer_notes',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'subtotal'        => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total'           => 'decimal:2',
            'deleted_at'      => 'datetime',
        ];
    }

    // ── Activity Log ──────────────────────────────────────────────────────────

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'payment_status', 'admin_notes', 'tracking_number'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn (string $e) => "Order #{$this->order_number} was {$e}");
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending_review');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    /**
     * Generate a unique order number like GEM-2024-00001.
     */
    public static function generateOrderNumber(): string
    {
        $year  = now()->year;
        $last  = static::whereYear('created_at', $year)->max('id') ?? 0;
        $seq   = str_pad($last + 1, 5, '0', STR_PAD_LEFT);

        return "GEM-{$year}-{$seq}";
    }

    /**
     * Human-readable status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending_review'   => 'Pending Review',
            'confirmed'        => 'Confirmed',
            'awaiting_payment' => 'Awaiting Payment',
            'paid'             => 'Paid',
            'processing'       => 'Processing',
            'shipped'          => 'Shipped',
            'completed'        => 'Completed',
            'cancelled'        => 'Cancelled',
            'refunded'         => 'Refunded',
            default            => ucfirst($this->status),
        };
    }

    /**
     * Tailwind CSS colour class for the status badge.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending_review'   => 'yellow',
            'confirmed'        => 'blue',
            'awaiting_payment' => 'orange',
            'paid'             => 'green',
            'processing'       => 'indigo',
            'shipped'          => 'purple',
            'completed'        => 'emerald',
            'cancelled'        => 'red',
            'refunded'         => 'gray',
            default            => 'gray',
        };
    }
}
