<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CertificateQuestion extends Model
{
    use HasFactory;

    protected $fillable = ['certificate_indicator_id', 'question_text', 'order', 'weight'];

    public function certificateIndicator(): BelongsTo
    {
        return $this->belongsTo(CertificateIndicator::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(CertificateQuestionOption::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(CertificateAnswer::class);
    }
}
