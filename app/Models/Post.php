<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Morilog\Jalali\Jalalian;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Post extends Model
{
    use HasFactory, HasSlug, HasSEO;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'feature_image',
        'post_category_id',
        'user_id',
    ];

    protected $wordsPerMinute = 200;

    // Calculate estimated read time based on description length
    public function getReadTimeAttribute(): string
    {
        // Count words in description
        $wordCount = str_word_count(strip_tags($this->description));

        // Calculate minutes
        $minutes = max(1, ceil($wordCount / $this->wordsPerMinute));

        // Return formatted read time
        return $minutes . ' دقیقه مطالعه';
    }
    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::creating(function (Post $post) {
            // Generate slug from title if not provided
            if (empty($post->slug) && !empty($post->title)) {
                $post->slug = self::makePersianSlug($post->title);
            } elseif (!empty($post->slug)) {
                // Format the slug if it was manually entered
                $post->slug = self::makePersianSlug($post->slug);
            }
        });

        static::updating(function (Post $post) {
            // If slug is being updated manually, format it
            if ($post->isDirty('slug') && !empty($post->slug)) {
                $post->slug = self::makePersianSlug($post->slug);
            }
            // If title is updated but slug isn't, update slug from title
            elseif ($post->isDirty('title') && !$post->isDirty('slug')) {
                $post->slug = self::makePersianSlug($post->title);
            }
        });
    }
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate()
            ->slugsShouldBeNoLongerThan(100)
            ->usingSeparator('-');
    }

    /**
     * Generate a slug from a given string, preserving Persian characters.
     */
    public static function makePersianSlug(?string $string): string
    {
        if (empty($string)) {
            return '';
        }

        // Make sure we're working with UTF-8 encoding
        $string = mb_convert_encoding($string, 'UTF-8', 'UTF-8');
        // Replace spaces with dashes
        $string = str_replace(' ', '-', $string);


        // Replace Persian/Arabic specific punctuation with dashes
        $string = str_replace(['،', '؛', '.', ',', ';', ':', '!', '?', '؟'], '-', $string);

        // Replace multiple dashes with a single dash
        while (strpos($string, '--') !== false) {
            $string = str_replace('--', '-', $string);
        }

        // Remove dashes from beginning and end
        $string = trim($string, '-');

        // Truncate if too long (optional)
        if (mb_strlen($string) > 100) {
            $string = mb_substr($string, 0, 100, 'UTF-8');
            // Ensure we don't cut in the middle of a character
            $string = trim($string, '-');
        }

        return $string;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PostCategory::class, 'post_category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    /**
     * Get the post's published date in Jalali format.
     */
    public function getJalaliCreatedAtAttribute()
    {
        if ($this->created_at) {
            return Jalalian::fromCarbon($this->created_at)->format('d F Y');
        }
        return '';
    }

    /**
     * Get the feature image URL.
     */
    public function getFeatureImageUrlAttribute()
    {
        if (empty($this->feature_image)) {
            return null;
        }

        // Handle different storage formats
        if (is_numeric($this->feature_image)) {
            // If it's just the ID
            $media = \Awcodes\Curator\Models\Media::find($this->feature_image);
            return $media ? $media->url : null;
        }

        if (is_string($this->feature_image) && \Illuminate\Support\Str::isJson($this->feature_image)) {
            // If it's JSON data
            $mediaData = json_decode($this->feature_image, true);
            $mediaId = $mediaData['id'] ?? null;
            if ($mediaId) {
                $media = \Awcodes\Curator\Models\Media::find($mediaId);
                return $media ? $media->url : null;
            }
        }

        // Fallback in case feature_image is already a URL
        return $this->feature_image;
    }
}
