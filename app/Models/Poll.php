<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Poll extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'start_at',
        'end_at',
        'is_active',
        'conference_id',
        'product_group_id',
        'created_by',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    protected static function booted()
    {
        static::saving(function ($poll) {
            if ($poll->conference_id === null && $poll->product_category_id === null) {
                throw new \Exception('A poll must belong to either a conference or a product category');
            }
        });
    }


    /**
     * Get the conference that the poll belongs to.
     */
    public function conference(): BelongsTo
    {
        return $this->belongsTo(Conference::class);
    }

    /**
     * Get the product category that the poll belongs to.
     */
    public function productGroup(): BelongsTo
    {
        return $this->belongsTo(ProductGroup::class);
    }

    /**
     * Get the user who created the poll.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the questions for the poll.
     */
    public function questions(): HasMany
    {
        return $this->hasMany(PollQuestion::class);
    }

    /**
     * Get the responses for the poll.
     */
    public function responses(): HasMany
    {
        return $this->hasMany(PollResponse::class);
    }

    /**
     * Determine if the poll is a conference poll.
     */
    public function isConferencePoll(): bool
    {
        return $this->conference_id !== null;
    }

    /**
     * Determine if the poll is a product category poll.
     */
    public function isProductCategoryPoll(): bool
    {
        return $this->product_category_id !== null;
    }

    /**
     * Determine if the poll is currently active.
     */
    public function isActive(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();

        if ($this->start_at && $now->lt($this->start_at)) {
            return false;
        }

        if ($this->end_at && $now->gt($this->end_at)) {
            return false;
        }

        return true;
    }
}
