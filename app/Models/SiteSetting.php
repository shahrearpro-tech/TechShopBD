<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $guarded = [];

    public static function get($key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        if ($setting) {
            // Try to decode JSON if it looks like JSON
            $value = $setting->value;
            $decoded = json_decode($value, true);
            return (json_last_error() == JSON_ERROR_NONE) ? $decoded : $value;
        }
        return $default;
    }

    public static function set($key, $value)
    {
        $value = is_array($value) ? json_encode($value) : $value;
        return static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
