<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PollResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'poll_id',
        'responsed_by',
        'user_phone',
        'response_date',
        'answered',        // JSON field for all question answers
        'score',           // Average score
        'purchase_date',
        'ip_address',
        'response_type',
        'completed_at',
        'company_id',
        'total_score',     // Sum of all scores
    ];

    protected $casts = [
        'answered' => 'array',        // Automatically encode/decode JSON
        'response_date' => 'datetime',
        'purchase_date' => 'date',
        'completed_at' => 'datetime',
        'score' => 'decimal:1',
        'total_score' => 'decimal:1',
    ];

    protected $attributes = [
        'response_type' => 'public',
    ];

    /**
     * Get the poll that this response belongs to
     */
    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class);
    }

    /**
     * Get the user who made this response
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsed_by');
    }

    /**
     * Legacy relationship for backward compatibility
     * Remove this if you don't need it anymore
     */
    public function answers()
    {
        // This is kept for backward compatibility with existing code
        // You should migrate to using the 'answered' JSON field instead
        return $this->hasMany(PollAnswer::class, 'poll_response_id');
    }

    /**
     * Add or update an answer for a specific question
     */
    public function addAnswer(int $questionId, float $score, ?string $comment = null): void
    {
        $answered = $this->answered ?? [];

        $answered[(string)$questionId] = [
            'score' => $score,
            'comment' => $comment,
            'answered_at' => now()->toISOString(),
        ];

        $this->answered = $answered;
        $this->updateScores();
        $this->save();
    }

    /**
     * Remove an answer for a specific question
     */
    public function removeAnswer(int $questionId): void
    {
        $answered = $this->answered ?? [];
        unset($answered[(string)$questionId]);

        $this->answered = $answered;
        $this->updateScores();
        $this->save();
    }

    /**
     * Get answer for a specific question
     */
    public function getAnswer(int $questionId): ?array
    {
        if (!$this->answered) {
            return null;
        }

        return $this->answered[(string)$questionId] ?? null;
    }

    /**
     * Update both average score and total score based on answered data
     */
    public function updateScores(): void
    {
        if (!$this->answered) {
            $this->score = null;
            $this->total_score = null;
            return;
        }

        $scores = collect($this->answered)
            ->pluck('score')
            ->filter(fn($score) => $score !== null)
            ->map(fn($score) => (float)$score);

        if ($scores->count() > 0) {
            $this->score = round($scores->avg(), 1);
            $this->total_score = round($scores->sum(), 1);
        } else {
            $this->score = null;
            $this->total_score = null;
        }
    }

    /**
     * Calculate the average score from answered questions
     */
    public function getAverageScoreAttribute(): ?float
    {
        if (!$this->answered) {
            return null;
        }

        $scores = collect($this->answered)
            ->pluck('score')
            ->filter(fn($score) => $score !== null)
            ->map(fn($score) => (float)$score);

        return $scores->count() > 0 ? round($scores->avg(), 1) : null;
    }

    /**
     * Get the number of answered questions
     */
    public function getAnsweredQuestionsCountAttribute(): int
    {
        if (!$this->answered) {
            return 0;
        }

        return collect($this->answered)
            ->filter(fn($answer) => isset($answer['score']) && $answer['score'] !== null)
            ->count();
    }

    /**
     * Get the total number of questions in the poll
     */
    public function getTotalQuestionsCountAttribute(): int
    {
        return $this->poll ? $this->poll->questions()->count() : 0;
    }

    /**
     * Check if the response is complete (all questions answered)
     */
    public function getIsCompleteAttribute(): bool
    {
        return $this->answered_questions_count === $this->total_questions_count;
    }

    /**
     * Get formatted answered data with question details
     */
    public function getFormattedAnswersAttribute(): array
    {
        if (!$this->answered || !$this->poll) {
            return [];
        }

        $questions = $this->poll->questions()->orderBy('order')->get()->keyBy('id');
        $formatted = [];

        foreach ($this->answered as $questionId => $answer) {
            $question = $questions->get($questionId);
            if ($question) {
                $formatted[] = [
                    'question_id' => $questionId,
                    'question_text' => $question->question_text,
                    'question_order' => $question->order,
                    'score' => $answer['score'] ?? null,
                    'comment' => $answer['comment'] ?? null,
                    'answered_at' => $answer['answered_at'] ?? null,
                ];
            }
        }

        // Sort by question order
        usort($formatted, fn($a, $b) => $a['question_order'] <=> $b['question_order']);

        return $formatted;
    }

    /**
     * Boot method to automatically update scores when answered changes
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if ($model->isDirty('answered')) {
                $model->updateScores();
            }
        });

        // Update company poll score when response is created or updated
        static::created(function ($pollResponse) {
            $pollResponse->updateCompanyPollScore();
        });

        static::updated(function ($pollResponse) {
            $pollResponse->updateCompanyPollScore();
        });

        // Update company poll score when response is deleted
        static::deleted(function ($pollResponse) {
            $pollResponse->updateCompanyPollScore();
        });
    }


    /**
     * Get the company that owns the response.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Calculate and update the company's poll score average
     */
    public function updateCompanyPollScore(): void
    {
        if (!$this->company_id) {
            return;
        }

        $company = $this->company;
        if (!$company) {
            return;
        }

        // Calculate average score from all completed poll responses for this company
        $averageScore = PollResponse::where('company_id', $this->company_id)
            ->whereNotNull('completed_at')
            ->whereNotNull('score')
            ->avg('score');

        // Update company's poll_score field
        $company->update([
            'poll_score' => $averageScore ? round($averageScore, 1) : null
        ]);
    }
    /**
     * Calculate the total score for this response.
     */
    public function calculateTotalScore(): float
    {
        if (!$this->answered || !is_array($this->answered)) {
            return 0;
        }

        $scores = array_column($this->answered, 'score');
        $validScores = array_filter($scores, function ($score) {
            return $score !== null && $score !== '';
        });

        return !empty($validScores) ? round(array_sum($validScores), 1) : 0;
    }

    /**
     * Calculate the average score for this response.
     */
    public function calculateAverageScore(): float
    {
        if (!$this->answered || !is_array($this->answered)) {
            return 0;
        }

        $scores = array_column($this->answered, 'score');
        $validScores = array_filter($scores, function ($score) {
            return $score !== null && $score !== '';
        });

        return !empty($validScores) ? round(array_sum($validScores) / count($validScores), 1) : 0;
    }
    /**
     * Mark the response as completed and update scores.
     */
    public function markAsCompleted(): void
    {
        if (!$this->completed_at) {
            $totalScore = $this->calculateTotalScore();
            $averageScore = $this->calculateAverageScore();

            $this->update([
                'completed_at' => now(),
                'total_score' => $totalScore,
                'score' => $averageScore,
            ]);
        }
    }
    /**
     * Check if the response is completed
     */
    public function isCompleted(): bool
    {
        return !is_null($this->completed_at);
    }

    /**
     * Get completion percentage
     */
    public function getCompletionPercentage(): int
    {
        if (!$this->poll_id || !$this->answered) {
            return 0;
        }

        $totalQuestions = $this->poll->questions()->count();
        if ($totalQuestions === 0) {
            return 0;
        }

        $answeredQuestions = count(array_filter($this->answered, function ($answer) {
            return isset($answer['score']) && $answer['score'] !== null && $answer['score'] !== '';
        }));

        return round(($answeredQuestions / $totalQuestions) * 100);
    }
}
