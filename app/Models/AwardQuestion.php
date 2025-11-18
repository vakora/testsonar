<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AwardQuestion extends Model
{
    use HasFactory;

    protected $fillable = ['award_indicator_id', 'question_text', 'order', 'weight'];

    public function awardIndicator(): BelongsTo
    {
        return $this->belongsTo(AwardIndicator::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(AwardQuestionOption::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(AwardAnswer::class);
    }
}
