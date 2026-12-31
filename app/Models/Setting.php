<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'type', 'group'];

    /** @var array<string, mixed> In-request memory cache */
    protected static array $memoryCache = [];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        if (array_key_exists($key, self::$memoryCache)) {
            return self::$memoryCache[$key];
        }

        $sentinel = '__SETTING_MISSING__';
        $value = Cache::remember("hadeyati_setting:{$key}", 3600, function () use ($key, $sentinel) {
            $setting = static::query()->where('key', $key)->first();
            if (!$setting) {
                return $sentinel;
            }

            return match ($setting->type) {
                'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
                'integer' => (int) $setting->value,
                'float' => (float) $setting->value,
                'json' => json_decode((string) $setting->value, true),
                default => $setting->value,
            };
        });

        $resolved = ($value === $sentinel) ? $default : $value;
        self::$memoryCache[$key] = $resolved;

        return $resolved;
    }

    public static function setValue(string $key, mixed $value, string $type = 'string', string $group = 'general'): self
    {
        $stored = match ($type) {
            'boolean' => $value ? '1' : '0',
            'json' => json_encode($value),
            default => (string) $value,
        };

        $record = static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $stored, 'type' => $type, 'group' => $group]
        );

        Cache::forget("hadeyati_setting:{$key}");
        unset(self::$memoryCache[$key]);

        return $record;
    }
}
