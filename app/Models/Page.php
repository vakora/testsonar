<?php

namespace App\Models;

use Biostate\FilamentMenuBuilder\Traits\Menuable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Page extends Model
{
    use HasFactory, Menuable;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'user_id',
    ];

    public function getMenuLinkAttribute(): string
    {
        return route('page.show', $this->slug);
    }
    public function getMenuNameAttribute(): ?string
    {
        // Log the Page model data to understand what's happening
        Log::info('Page model in getMenuNameAttribute', [
            'id' => $this->id,
            'title' => $this->title,
            'attributes' => $this->getAttributes(),
        ]);

        return $this->title ?? 'Untitled Page';
    }

    // Adding a key name method that the Menuable trait might be looking for
    public function menuable()
    {
        return [
            'name' => $this->title ?? 'Untitled Page',
            'url' => route('page.show', $this),
        ];
    }



    // This method is sometimes used by Filament for displaying model labels
    public function __toString(): string
    {
        return $this->title ?? '';
    }


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($page) {
            if (! $page->slug) {
                $page->slug = Str::slug($page->title);
            }
        });
        static::updating(function ($page) {
            if ($page->isDirty('title') && ! $page->isDirty('slug')) {
                $page->slug = Str::slug($page->title);
            }
        });
    }
}
