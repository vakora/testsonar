<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'parent_id',
        'icon',
        'slug',
    ];

    // Generate a slug automatically when creating or updating
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($productGroup) {
            if (empty($productGroup->slug)) {
                $productGroup->slug = \Str::slug($productGroup->name);
            }
        });

        static::updating(function ($productGroup) {
            if ($productGroup->isDirty('name') && empty($productGroup->slug)) {
                $productGroup->slug = \Str::slug($productGroup->name);
            }
        });
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ProductGroup::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(ProductGroup::class, 'parent_id');
    }

    // Add relationship to companies (assuming you have a Company model)
    public function companies()
    {
        return $this->hasMany(Company::class, 'product_group_id');
    }

    // Get icon URL
    public function getIconUrlAttribute()
    {
        if ($this->icon && file_exists(public_path($this->icon))) {
            return asset($this->icon);
        }

        return asset('assets/images/icons/default-category.png');
    }


    // Relationship with users (reviewers)
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_product_groups');
    }

    public function getFullNameAttribute(): string
    {
        $names = collect();
        $current = $this;

        // Build the hierarchy from bottom to top
        while ($current) {
            $names->prepend($current->name);
            $current = $current->parent;
        }

        return $names->implode(' > ');
    }
}
