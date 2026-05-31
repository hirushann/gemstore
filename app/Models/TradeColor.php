<?php

namespace App\Models;

use App\Models\Concerns\HasAttributeDefaults;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TradeColor extends Model
{
    use HasFactory, HasAttributeDefaults;

    protected $fillable = ['name', 'slug', 'basic_color_id', 'sort_order', 'is_active'];

    public function basicColor(): BelongsTo
    {
        return $this->belongsTo(BasicColor::class);
    }

    public function gemstones(): HasMany
    {
        return $this->hasMany(Gemstone::class);
    }
}
