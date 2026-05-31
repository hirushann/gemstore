<?php namespace App\Models;
use App\Models\Concerns\HasAttributeDefaults;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Certificate extends Model
{
    use HasFactory, HasAttributeDefaults;
    protected $fillable = ['name', 'slug', 'full_name', 'website_url', 'logo', 'sort_order', 'is_active'];
    public function gemstones(): HasMany { return $this->hasMany(Gemstone::class); }
}
