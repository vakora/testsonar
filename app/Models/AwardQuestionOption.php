<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AwardQuestionOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'award_question_id',
        'option_text',  // Changed from 'title' to match the migration
        'score',
        'order',
        // 'description' is removed as it's not in your migration
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'order' => 'integer',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(AwardQuestion::class, 'award_question_id');
    }
}
