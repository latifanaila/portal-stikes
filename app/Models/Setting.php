<?php

namespace App\Models;

use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    public static function allValues(): array
    {
        $values = static::query()->pluck('value', 'key')->all();

        if (isset($values['missions'])) {
            $decoded = json_decode((string) $values['missions'], true);
            $values['missions'] = is_array($decoded)
                ? array_values(array_filter($decoded, fn ($item) => is_string($item) && trim($item) !== ''))
                : [];
        }

        return $values;
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $value = static::query()->where('key', $key)->value('value');

        return $value ?? $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
