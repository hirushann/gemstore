<?php

namespace App\Models;

use App\Models\Concerns\HasAttributeDefaults;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BasicColor extends Model
{
    use HasFactory, HasAttributeDefaults;

    protected $fillable = ['name', 'slug', 'hex_code', 'sort_order', 'is_active'];

    /**
     * Trade colors that fall under this basic color.
     */
    public function tradeColors(): HasMany
    {
        return $this->hasMany(TradeColor::class)->orderBy('sort_order');
    }

    public function gemstones(): HasMany
    {
        return $this->hasMany(Gemstone::class);
    }
}
