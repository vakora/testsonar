<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CertificateQuestionOption extends Model
{
    use HasFactory;

    protected $fillable = ['certificate_question_id', 'option_text', 'score', 'order'];

    public function question(): BelongsTo
    {
        return $this->belongsTo(CertificateQuestion::class, 'certificate_question_id');
    }
}
