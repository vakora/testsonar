<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PollQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'poll_id',
        'question_text',
        'order',
        'question_type',
        'is_required',
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];


    /**
     * Get the poll that owns the question.
     */
    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class);
    }

    /**
     * Get fixed options for this question (1-10 scale)
     */
    public function getFixedOptionsAttribute(): array
    {
        $options = [];
        for ($i = 1; $i <= 10; $i++) {
            $options[] = [
                'value' => $i,
                'label' => (string) $i,
                'score' => $i,
            ];
        }
        return $options;
    }

    /**
     * Get formatted options for different question types
     */
    public function getFormattedOptionsAttribute(): array
    {
        switch ($this->question_type) {
            case 'scale':
                return $this->fixed_options;

            case 'single':
            case 'multiple':
                // For single/multiple choice, you might want different labels
                return collect($this->fixed_options)->map(function ($option) {
                    return [
                        'value' => $option['value'],
                        'label' => __('polls.options.choice_' . $option['value'], ['number' => $option['value']]),
                        'score' => $option['score'],
                    ];
                })->toArray();

            default:
                return $this->fixed_options;
        }
    }

    /**
     * Get the answers for the question.
     */
    public function answers(): HasMany
    {
        return $this->hasMany(PollAnswer::class);
    }

    /**
     * Create default options for the question type.
     */
}
