<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\AwardQuestionOption;

class AwardAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'award_question_id',
        'award_question_option_id',
        'score',
        'answered_by'
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(AwardQuestion::class, 'award_question_id');
    }

    public function option(): BelongsTo
    {
        return $this->belongsTo(AwardQuestionOption::class, 'award_question_option_id');
    }

    public function answeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'answered_by');
    }
}
