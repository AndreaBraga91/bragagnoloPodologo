<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getBool(string $key, bool $default = false): bool
    {
        try {
            $setting = static::where('key', $key)->first();
            if (!$setting) {
                return $default;
            }
            return $setting->value === '1' || $setting->value === 'true';
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function setBool(string $key, bool $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value ? '1' : '0']
        );
    }

    public static function blogEnabled(): bool
    {
        return static::getBool('blog_enabled', false);
    }
}
