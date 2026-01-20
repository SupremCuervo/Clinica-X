<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClinicSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'setting_key',
        'setting_value',
        'setting_type',
    ];

    /**
     * Obtener el valor de una configuración
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        $setting = self::where('setting_key', $key)->first();

        return $setting ? $setting->setting_value : $default;
    }

    /**
     * Establecer el valor de una configuración
     */
    public static function set(string $key, ?string $value, string $type = 'text'): void
    {
        self::updateOrCreate(
            ['setting_key' => $key],
            [
                'setting_value' => $value,
                'setting_type' => $type,
            ]
        );
    }

    /**
     * Obtener un color (con # si no lo tiene)
     */
    public static function getColor(string $key, string $default = '#3E5C76'): string
    {
        $color = self::get($key, $default);
        if ($color && ! str_starts_with($color, '#')) {
            $color = '#'.$color;
        }

        return $color ?: $default;
    }

    /**
     * Obtener la URL de una imagen
     */
    public static function getImage(string $key, ?string $default = null): ?string
    {
        $path = self::get($key, $default);
        if ($path) {
            return asset('storage/'.$path);
        }

        return $default;
    }
}
