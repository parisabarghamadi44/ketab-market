<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * دریافت مقدار یک تنظیم
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $value = static::where('key', $key)->value('value');

        return ($value === null || $value === '') ? $default : $value;
    }

    /**
     * ذخیره مقدار یک تنظیم
     */
    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * دریافت همه تنظیمات به صورت آرایه
     */
    public static function toArrayOfValues(): array
    {
        return static::pluck('value', 'key')->all();
    }
}
