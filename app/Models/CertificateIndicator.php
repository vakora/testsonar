<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CertificateIndicator extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'status'];

    public function questions(): HasMany
    {
        return $this->hasMany(CertificateQuestion::class);
    }

    public function productGroups(): BelongsToMany
    {
        return $this->belongsToMany(ProductGroup::class, 'certificate_indicator_product_group');
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_certificate_indicator')
            ->withPivot(['total_score', 'notes'])  // Remove 'completed_at'
            ->withTimestamps();
    }
}
