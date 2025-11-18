<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'group', 'type', 'display_name', 'options'];

    protected $casts = [
        'options' => 'array',
    ];

    /**
     * Get the specified setting value with proper JSON handling
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();

        if (!$setting) {
            return $default;
        }

        // Handle JSON data - check if it's a known array field
        if (in_array($key, ['social_links', 'home_sliders'])) {
            if (empty($setting->value)) {
                return [];
            }

            try {
                $decoded = json_decode($setting->value, true);
                return is_array($decoded) ? $decoded : [];
            } catch (\Exception $e) {
                return [];
            }
        }

        // Handle other potential JSON data
        if (
            is_string($setting->value) &&
            (str_starts_with(trim($setting->value), '[') || str_starts_with(trim($setting->value), '{'))
        ) {
            try {
                return json_decode($setting->value, true) ?: $setting->value;
            } catch (\Exception $e) {
                return $setting->value;
            }
        }

        return $setting->value;
    }

    /**
     * Set a setting value with proper JSON handling
     *
     * @param string $key
     * @param mixed $value
     * @return Setting
     */
    public static function set($key, $value)
    {
        // Known array fields should always be stored as JSON
        if (in_array($key, ['social_links', 'home_sliders']) || is_array($value)) {
            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        $setting = self::where('key', $key)->first();

        if ($setting) {
            $setting->value = $value;
            $setting->save();
            return $setting;
        }

        return self::create(['key' => $key, 'value' => $value]);
    }

    /**
     * Get all settings as an array
     *
     * @return array
     */
    public static function getAllSettings()
    {
        $settings = self::all();
        $result = [];

        foreach ($settings as $setting) {
            $key = $setting->key;
            $value = $setting->value;

            // Handle known array fields
            if (in_array($key, ['social_links', 'home_sliders'])) {
                if (empty($value)) {
                    $result[$key] = [];
                    continue;
                }

                try {
                    $decoded = json_decode($value, true);
                    $result[$key] = is_array($decoded) ? $decoded : [];
                } catch (\Exception $e) {
                    $result[$key] = [];
                }
                continue;
            }

            // Handle other potential JSON values
            if (
                is_string($value) &&
                (str_starts_with(trim($value), '[') || str_starts_with(trim($value), '{'))
            ) {
                try {
                    $decoded = json_decode($value, true);
                    $result[$key] = $decoded !== null ? $decoded : $value;
                } catch (\Exception $e) {
                    $result[$key] = $value;
                }
            } else {
                $result[$key] = $value;
            }
        }

        return $result;
    }
}
