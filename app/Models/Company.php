<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str; // Add this import

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'ceo_name',
        'national_code',
        'slug',
        'ceo_tel',
        'ceo_fax',
        'postal_code',
        'logo',
        'goods_name',
        'brand_name',
        'product_group_id',
        'state_id',
        'address_factory',
        'address_office',
        'tel_factory',
        'tel_office',
        'fax',
        'website',
        'licensing_authority',
        'operating_license_number',
        'hygiene_license_number',
        'registration_location',
        'registration_date',
        'staff_member',
        'stock_private',
        'stock_cooperative',
        'stock_gov',
        'stock_other',
        'join_ngo',
        'join_ngo_name',
        'stock_exchange',
        'production_1402_rate',
        'nominal_production_capacity',
        'export_volume',
        'export_value',
        'income_forecast_year',
        'income_realization_rate',
        'financial_loss',
        'distribution_type',
        'distribution_type_others_names',
        'distribution_area',
        'distribution_area_name',
        'after_sales',
        'after_sales_units',
        'after_sales_units_names',
        'warranty_own',
        'warranty_type_other',
        'customer_feedback_type',
        'customer_feedback_validator',
        'price_changes',
        'feedback_other_name',
        'price_changes_1402_rate',
        'price_changes_1403_rate',
        'standard_certificate_number',
        'standard_certificate_date',
        'is_own_iso',
        'required_license',
        'quality_certificate',
        'environmental_certificate',
        'others_certificate',
        'invoice_sales_type',
        'interaction_customers_type',
        'interaction_customers_year',
        'refer_type',
        'refer_type_other',
        'interaction_customers_info',
        'customer_complaints',
        'customer_complaints_other',
        'user_id',
        'supervisor_id',
        'conference_id',
        'status',
        'bio',
        'poll_score',
    ];

    protected $casts = [
        //'warranty_own' => 'boolean',
        //'price_changes_1402' => 'boolean',
    ];
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($company) {
            if (Filament::auth()->check() && !isset($company->user_id)) {
                $company->user_id = Filament::auth()->id();
            }

            if ($company->company_name && !$company->slug) {
                $company->slug = $company->generateSlug($company->company_name);
            }

            // Generate unique code if not provided
            if (empty($company->code)) {
                $company->code = self::generateUniqueCode();
            }

            if (empty($company->slug) && !empty($company->name)) {
                $company->slug = \makePersianSlug($company->name);
            }
        });
    }

    /**
     * Generate Persian-friendly slug
     */
    public static function makePersianSlug(string $string): string
    {
        // Persian to English character mapping
        $persianToEnglish = [
            'ا' => 'a',
            'آ' => 'a',
            'ب' => 'b',
            'پ' => 'p',
            'ت' => 't',
            'ث' => 's',
            'ج' => 'j',
            'چ' => 'ch',
            'ح' => 'h',
            'خ' => 'kh',
            'د' => 'd',
            'ذ' => 'z',
            'ر' => 'r',
            'ز' => 'z',
            'ژ' => 'zh',
            'س' => 's',
            'ش' => 'sh',
            'ص' => 's',
            'ض' => 'z',
            'ط' => 't',
            'ظ' => 'z',
            'ع' => 'a',
            'غ' => 'gh',
            'ف' => 'f',
            'ق' => 'gh',
            'ک' => 'k',
            'گ' => 'g',
            'ل' => 'l',
            'م' => 'm',
            'ن' => 'n',
            'و' => 'v',
            'ه' => 'h',
            'ی' => 'y',
            'ئ' => 'y',
            'ء' => ''
        ];

        // Convert Persian characters to English
        $string = str_replace(array_keys($persianToEnglish), array_values($persianToEnglish), $string);

        // Convert to lowercase and create slug
        $slug = Str::slug($string, '-');

        return $slug ?: Str::slug(Str::random(8));
    }

    /**
     * Generate unique slug
     */
    public function generateSlug(string $title): string
    {
        $baseSlug = self::makePersianSlug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (self::where('slug', $slug)->where('id', '!=', $this->id ?? null)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Generate a unique company code (HRM followed by random alphanumeric)
     */
    protected static function generateUniqueCode()
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $prefix = 'HRM';
        $length = 6; // Length of random part
        $isUnique = false;
        $code = '';

        while (!$isUnique) {
            $randomPart = '';

            for ($i = 0; $i < $length; $i++) {
                $randomPart .= $characters[rand(0, strlen($characters) - 1)];
            }

            $code = $prefix . $randomPart;

            // Check if the code already exists
            if (!self::where('code', $code)->exists()) {
                $isUnique = true;
            }
        }

        return $code;
    }
    /**
     * Get poll responses for this company
     */
    public function pollResponses(): HasMany
    {
        return $this->hasMany(PollResponse::class);
    }
    /**
     * Get completed poll responses for this company
     */
    public function completedPollResponses(): HasMany
    {
        return $this->hasMany(PollResponse::class)->whereNotNull('completed_at');
    }

    /**
     * Get the user who created this company
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    /**
     * Calculate and update the poll score for this company
     */
    public function updatePollScore(): void
    {
        $averageScore = $this->completedPollResponses()
            ->whereNotNull('score')
            ->avg('score');

        $this->update([
            'poll_score' => $averageScore ? round($averageScore, 1) : null
        ]);
    }

    /**
     * Get poll score with formatted display
     */
    public function getFormattedPollScoreAttribute(): string
    {
        if ($this->poll_score === null) {
            return 'No responses yet';
        }

        return $this->poll_score . '/10';
    }

    /**
     * Get poll score color based on value
     */
    public function getPollScoreColorAttribute(): string
    {
        if ($this->poll_score === null) {
            return 'gray';
        }

        if ($this->poll_score >= 8) {
            return 'success'; // Green
        } elseif ($this->poll_score >= 6) {
            return 'warning'; // Yellow
        } else {
            return 'danger'; // Red
        }
    }


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function transferHistories(): HasMany
    {
        return $this->hasMany(CompanyTransferHistory::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function productGroup(): BelongsTo
    {
        return $this->belongsTo(ProductGroup::class);
    }

    // Add the sliders relationship
    public function sliders(): HasMany
    {
        return $this->hasMany(CompanySlider::class);
    }

    public function reviewLogs(): HasMany
    {
        return $this->hasMany(CompanyReviewLog::class);
    }

    // Helper method to add review logs
    public function addReviewLog(string $actionType, string $notes, ?string $oldValue = null, ?string $newValue = null, ?int $relatedUserId = null): void
    {
        $this->reviewLogs()->create([
            'user_id' => Filament::auth()->id(),
            'action_type' => $actionType,
            'related_user_id' => $relatedUserId,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'notes' => $notes,
        ]);
    }

    public function conference(): BelongsTo
    {
        return $this->belongsTo(Conference::class);
    }

    // Add these new relationships
    public function certificateIndicators()
    {
        return $this->belongsToMany(CertificateIndicator::class, 'company_certificate_indicators')
            ->withPivot(['total_score', 'question_answers', 'notes'])
            ->withTimestamps();
    }


    public function awardIndicators()
    {
        return $this->belongsToMany(AwardIndicator::class, 'company_award_indicator')
            ->withPivot(['total_score', 'question_answers', 'notes'])
            ->withTimestamps();
    }

    public function certificateAnswers(): HasMany
    {
        return $this->hasMany(CertificateAnswer::class);
    }

    public function awardAnswers(): HasMany
    {
        return $this->hasMany(AwardAnswer::class);
    }
    // Add this relationship method to your Company model

    public function documents()
    {
        return $this->hasMany(CompanyDocument::class);
    }


    public function evaluationResponses()
    {
        return $this->hasMany(CompanyEvaluationResponse::class);
    }

    // If you want to get responses for a specific user
    public function evaluationResponsesForUser($userId = null)
    {
        $userId = $userId ?: auth()->id();
        return $this->evaluationResponses()->where('user_id', $userId);
    }
}
