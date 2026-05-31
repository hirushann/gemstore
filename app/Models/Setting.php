<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'type', 'group', 'label'];

    // ── Cache helpers ─────────────────────────────────────────────────────────

    private const CACHE_KEY = 'app_settings';
    private const CACHE_TTL = 3600; // 1 hour

    /**
     * Get a setting value by key, with optional default.
     *
     * Usage: Setting::get('site_name', 'My Site')
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = static::allCached();

        if (! isset($settings[$key])) {
            return $default;
        }

        $setting = $settings[$key];

        return match ($setting['type']) {
            'boolean' => (bool) $setting['value'],
            'json'    => json_decode($setting['value'], true),
            'number'  => is_numeric($setting['value']) ? (float) $setting['value'] : $default,
            default   => $setting['value'],
        };
    }

    /**
     * Set / upsert a setting value. Clears cache.
     */
    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => is_array($value) ? json_encode($value) : (string) $value]
        );

        Cache::forget(static::CACHE_KEY);
    }

    /**
     * Get all settings as a key-indexed array (cached).
     */
    public static function allCached(): array
    {
        return Cache::remember(static::CACHE_KEY, static::CACHE_TTL, function () {
            return static::all()->keyBy('key')->map(fn ($s) => [
                'value' => $s->value,
                'type'  => $s->type,
            ])->toArray();
        });
    }

    /**
     * Clear the settings cache. Call after bulk saves.
     */
    public static function clearCache(): void
    {
        Cache::forget(static::CACHE_KEY);
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeGroup($query, string $group)
    {
        return $query->where('group', $group);
    }
}
