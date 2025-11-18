<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PollAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'poll_response_id',
        'poll_question_id',
        'poll_question_option_id',
        'custom_answer',
        'score',
    ];

    /**
     * Get the response that owns the answer.
     */
    public function response(): BelongsTo
    {
        return $this->belongsTo(PollResponse::class, 'poll_response_id');
    }

    /**
     * Get the question that owns the answer.
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(PollQuestion::class, 'poll_question_id');
    }

    /**
     * Get the option that the answer selected.
     */
    public function option(): BelongsTo
    {
        return $this->belongsTo(PollQuestionOption::class, 'poll_question_option_id');
    }
}