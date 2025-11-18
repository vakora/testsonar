<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AwardIndicator extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Get the questions for this indicator
     */
    public function questions(): HasMany
    {
        return $this->hasMany(AwardQuestion::class);
    }

    /**
     * Get the product groups associated with this indicator
     */
    public function productGroups(): BelongsToMany
    {
        return $this->belongsToMany(ProductGroup::class, 'award_indicator_product_group');
    }

    /**
     * Get the companies that have this indicator
     */
    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_award_indicator')
            ->withPivot(['total_score', 'question_answers', 'notes'])
            ->withTimestamps();
    }
}
