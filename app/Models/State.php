<?php

namespace App\Models;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'is_active',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($state) {
            $state->slug = $state->generateUniqueSlug($state->name);
        });

        static::updating(function ($state) {
            if ($state->isDirty('name')) {
                $state->slug = $state->generateUniqueSlug($state->name);
            }
        });
    }

    private function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $count = static::whereRaw("slug RLIKE '^{$slug}(-[0-9]+)?$'")->count();

        return $count ? "{$slug}-{$count}" : $slug;
    }


    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function conferences(): HasMany
    {
        return $this->hasMany(Conference::class);
    }

    //
}
