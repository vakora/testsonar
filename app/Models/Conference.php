<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Conference extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'date',
        'type',
        'state_id',
        'is_active',
        'is_public',
        // other fields you might need
    ];


    protected $casts = [
        'date' => 'datetime',
        'is_active' => 'boolean', // Added this cast
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($conference) {
            $conference->slug = $conference->generateUniqueSlug($conference->name);
        });

        static::updating(function ($conference) {
            if ($conference->isDirty('name')) {
                $conference->slug = $conference->generateUniqueSlug($conference->name);
            }
        });
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function reviewers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'conference_reviewer')
            ->withTimestamps();
    }

    // Helper method to assign a reviewer to this conference
    public function assignReviewer(User $user): void
    {
        if ($user->isReviewer() && !$this->reviewers->contains($user)) {
            $this->reviewers()->attach($user);
        }
    }

    // Helper method to remove a reviewer from this conference
    public function removeReviewer(User $user): void
    {
        $this->reviewers()->detach($user);
    }

    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    private function generateUniqueSlug($name)
    {
        $slug = Str::slug($name);
        $count = static::whereRaw("slug RLIKE '^{$slug}(-[0-9]+)?$'")->count();

        return $count ? "{$slug}-{$count}" : $slug;
    }
}
