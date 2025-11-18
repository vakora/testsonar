<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait GeneratesEnglishSlug
{
    /**
     * Transliterate Persian text to English and generate a slug
     *
     * @param string $text
     * @return string
     */
    public static function generateEnglishSlugFromPersian($text)
    {
        // Basic mapping for common Persian characters to English
        $persianToEnglish = [
            'آ' => 'a', 'ا' => 'a', 'ب' => 'b', 'پ' => 'p', 'ت' => 't', 'ث' => 's',
            'ج' => 'j', 'چ' => 'ch', 'ح' => 'h', 'خ' => 'kh', 'د' => 'd', 'ذ' => 'z',
            'ر' => 'r', 'ز' => 'z', 'ژ' => 'zh', 'س' => 's', 'ش' => 'sh', 'ص' => 's',
            'ض' => 'z', 'ط' => 't', 'ظ' => 'z', 'ع' => 'a', 'غ' => 'gh', 'ف' => 'f',
            'ق' => 'gh', 'ک' => 'k', 'گ' => 'g', 'ل' => 'l', 'م' => 'm', 'ن' => 'n',
            'و' => 'v', 'ه' => 'h', 'ی' => 'y', 'ي' => 'y', 'ة' => 'h'
        ];

        // Replace Persian characters with English equivalents
        $text = str_replace(array_keys($persianToEnglish), array_values($persianToEnglish), $text);

        // Convert to ASCII (for any characters not in our mapping)
        $text = Str::ascii($text);

        // Generate slug
        $slug = Str::slug($text);

        // Remove any non-alphabetic characters
        $slug = preg_replace('/[^a-zA-Z]/', '', $slug);

        // Fallback in case we end up with an empty string
        if (empty($slug)) {
            $slug = 'item' . rand(1000, 9999);
        }

        return $slug;
    }

    /**
     * Generate a unique slug for a model
     *
     * @param string $name The name to generate a slug from
     * @return string
     */
    public function generateUniqueSlug($name)
    {
        $model = get_class($this);

        // Generate a basic slug from Persian text
        $slug = self::generateEnglishSlugFromPersian($name);

        // Ensure uniqueness
        $count = $model::where('slug', $slug)
                        ->when($this->exists, function($query) {
                            return $query->where('id', '!=', $this->id);
                        })
                        ->count();

        $originalSlug = $slug;

        // If there are duplicates, add a letter suffix
        $i = 0;
        while ($count > 0) {
            $suffix = chr(97 + ($i % 26)); // 'a', 'b', 'c', etc.
            $slug = $originalSlug . $suffix;

            $count = $model::where('slug', $slug)
                            ->when($this->exists, function($query) {
                                return $query->where('id', '!=', $this->id);
                            })
                            ->count();
            $i++;
        }

        return $slug;
    }

    /**
     * Boot the trait when a model is being created or updated
     */
    public static function bootGeneratesEnglishSlug()
    {
        static::creating(function ($model) {
            // Only generate slug if not already set
            if (empty($model->slug)) {
                $model->slug = $model->generateUniqueSlug($model->name);
            }
        });

        static::updating(function ($model) {
            // If name changed but slug not manually set, regenerate slug
            if ($model->isDirty('name') && !$model->isDirty('slug')) {
                $model->slug = $model->generateUniqueSlug($model->name);
            }

            // Always make sure slug only contains English letters
            if ($model->isDirty('slug')) {
                $model->slug = preg_replace('/[^a-zA-Z]/', '', $model->slug);
            }
        });
    }
}