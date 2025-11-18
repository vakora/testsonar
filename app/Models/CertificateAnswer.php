<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CertificateAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'certificate_question_id',
        'certificate_question_option_id',
        'score',
        'answered_by'
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(CertificateQuestion::class, 'certificate_question_id');
    }

    public function option(): BelongsTo
    {
        return $this->belongsTo(CertificateQuestionOption::class, 'certificate_question_option_id');
    }

    public function answeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'answered_by');
    }
}
