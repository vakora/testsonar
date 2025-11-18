<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Traits\HasPermissions;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasPermissions;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'user_title',
        'nationalID',
        'email',
        'password',
        'mobile',
        'otp',
        'otp_expires_at',
        'parent_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp', // Hide OTP for security
        'otp_expires_at', // Hide OTP expiry
    ];



    // ✅ اضافه کردن boot method
    protected static function boot()
    {
        parent::boot();

        // وقتی یک User جدید ساخته می‌شود
        static::creating(function ($user) {
            $user->name = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
        });

        // وقتی User به‌روزرسانی می‌شود
        static::updating(function ($user) {
            // فقط اگر first_name یا last_name تغییر کرده باشد
            if ($user->isDirty(['first_name', 'last_name'])) {
                $user->name = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
            }
        });
    }


    /**
     * Get the parent user (supervisor)
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_id');
    }



    /**
     * Get all child users (subordinates)
     */
    public function children(): HasMany
    {
        return $this->hasMany(User::class, 'parent_id');
    }
    /**
     * Get all child reviewers
     */
    public function childReviewers(): HasMany
    {
        return $this->children()->whereHas('roles', function ($query) {
            $query->where('slug', 'reviewer');
        });
    }

    /**
     * Get all reviewers that this user can supervise
     * (Only Super Admins can supervise reviewers)
     */
    public function getSuperviseableReviewers()
    {
        if (!$this->isSuperAdmin()) {
            return collect();
        }

        return $this->childReviewers;
    }

    /**
     * Check if this user can supervise the given user
     */
    public function canSupervise(User $user): bool
    {
        return $this->isSuperAdmin() && $user->isReviewer() && $user->parent_id === $this->id;
    }

    /**
     * Generate a new OTP for the user.
     *
     * @return string
     */
    public function generateOtp(): string
    {
        $otp = rand(100000, 999999); // Generate a 6-digit OTP
        $this->otp = $otp;
        $this->otp_expires_at = Carbon::now()->addMinutes(5); // OTP valid for 5 minutes
        $this->save();

        return $otp;
    }

    /**
     * Verify the given OTP against the stored OTP.
     *
     * @param string $otp
     * @return bool
     */
    public function verifyOtp(string $otp): bool
    {
        return $this->otp === $otp;
    }

    /**
     * Clear the stored OTP and its expiry time.
     */
    public function clearOtp(): void
    {
        $this->otp = null;
        $this->otp_expires_at = null;
        $this->save();
    }


    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'otp_expires_at' => 'datetime', // Cast OTP expiry to datetime
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function hasRole($role): bool
    {
        if (is_string($role)) {
            return $this->roles->where('slug', $role)->isNotEmpty();
        }
        return $this->roles->contains($role);
    }

    public function assignRole($role): void
    {
        if (is_string($role)) {
            $role = Role::where('slug', $role)->firstOrFail();
        }
        if (!$this->hasRole($role)) {
            $this->roles()->attach($role);
        }
    }

    // Check if user has any of the given roles
    public function hasAnyRole($roles): bool
    {
        if (is_string($roles)) {
            return $this->roles()->where('slug', $roles)->exists();
        }

        if (is_array($roles)) {
            return $this->roles()->whereIn('slug', $roles)->exists();
        }

        return false;
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }


    public function removeRole($role): void
    {
        if (is_string($role)) {
            $role = Role::where('slug', $role)->firstOrFail();
        }
        $this->roles()->detach($role);
    }

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }
    // If the user is an admin reviewing companies

    public function reviewedCompanies(): HasMany
    {
        return $this->hasMany(Company::class, 'supervisor_id');
    }

    public function canAccessPanel(Panel $panel): bool
    {
        try {
            if ($panel->getId() === 'admin') {
                // Log access attempt
                Log::info('Panel access attempt', [
                    'user_id' => $this->id,
                    'email' => $this->email,
                    'roles' => $this->roles->pluck('slug')->toArray()
                ]);

                // Check for admin/superadmin access
                if ($this->isAdminOrSuperAdmin()) {
                    return true;
                }

                // Check for broker access
                if ($this->isBrokerUser()) {
                    return true;
                }

                // Check for broker access
                if ($this->isReviewer()) {
                    return true;
                }

                // Handle regular users
                if ($this->isCompanyUser()) {
                    Notification::make()
                        ->title('دسترسی غیر مجاز')
                        ->body('شما مجوز دسترسی به پنل مدیریت را ندارید.')
                        ->danger()
                        ->send();

                    Auth::logout();
                    return false;
                }

                // Log unauthorized access attempt
                Log::warning('Unauthorized panel access attempt', [
                    'user_id' => $this->id,
                    'email' => $this->email,
                    'roles' => $this->roles->pluck('slug')->toArray()
                ]);

                return false;
            }

            if ($panel->getId() === 'company') {

                // Check for admin/superadmin access
                if ($this->isAdminOrSuperAdmin()) {
                    return false;
                }

                // Check for broker access
                if ($this->isBrokerUser()) {
                    return false;
                }

                // Check for broker access
                if ($this->isReviewer()) {
                    return false;
                }

                // Handle regular users
                if ($this->isCompanyUser()) {
                    return true;
                }

                // Log unauthorized access attempt
                Log::warning('Unauthorized panel access attempt', [
                    'user_id' => $this->id,
                    'email' => $this->email,
                    'roles' => $this->roles->pluck('slug')->toArray()
                ]);

                return false;
            }


            return false;
        } catch (\Exception $e) {
            Log::error('Error in canAccessPanel', [
                'user_id' => $this->id,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }

    public function isSuperAdmin(): bool
    {
        return $this->roles->contains('slug', 'superadmin');
    }

    public function isReviewer(): bool
    {
        return $this->roles->contains('slug', 'review');
    }

    public function isAdmin(): bool
    {
        return $this->roles->contains('slug', 'admin');
    }
    public function isCompanyUser(): bool
    {
        return $this->roles->contains('slug', 'user');
    }
    public function isBrokerUser(): bool
    {
        return $this->roles->contains('slug', 'broker');
    }
    public function isAdminOrSuperAdmin(): bool
    {
        return $this->isAdmin() || $this->isSuperAdmin();
    }


    // restric user to access his own confrence
    public function canAccessConference(Conference $conference): bool
    {
        // User can access conference if they belong to the same state
        return $this->state_id === $conference->state_id;
    }

    public function reviewingConferences(): BelongsToMany
    {
        return $this->belongsToMany(Conference::class, 'conference_reviewer')
            ->withTimestamps();
    }

    // Helper method to check if user is a reviewer for a specific conference
    public function isReviewerFor(Conference $conference): bool
    {
        return $this->isReviewer() && $this->reviewingConferences->contains($conference);
    }

    public function assignToConference(Conference $conference): void
    {
        if ($this->isReviewer() && !$this->reviewingConferences->contains($conference)) {
            $this->reviewingConferences()->attach($conference);
        }
    }

    public function removeFromConference(Conference $conference): void
    {
        $this->reviewingConferences()->detach($conference);
    }

    public function getReviewerConferencesInState(int $stateId): \Illuminate\Database\Eloquent\Collection
    {
        return $this->reviewingConferences()->where('state_id', $stateId)->get();
    }

    /**
     * Get the polls created by the user.
     */
    public function polls(): HasMany
    {
        return $this->hasMany(Poll::class, 'created_by');
    }

    /**
     * Get the poll responses by the user.
     */
    public function pollResponses(): HasMany
    {
        return $this->hasMany(PollResponse::class);
    }

    //relation to post have been created
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
    //relation to page have been created
    public function pages()
    {
        return $this->hasMany(Page::class);
    }



    /**
     * Example helper method to check user's role.
     * YOU MUST IMPLEMENT THIS ACCORDING TO YOUR ROLE SYSTEM.
     *
     * @param string $roleSlug The slug or identifier of the role to check.
     * @return bool
     */
    public function checkUserRole(string $roleSlug): bool
    {

        if (isset($this->role)) {
            return $this->role === $roleSlug;
        }
        return false; // Default to false if role attribute doesn't exist or no logic is implemented
    }


    // Product Groups relationship for categorization
    public function productGroups(): BelongsToMany
    {
        return $this->belongsToMany(ProductGroup::class, 'user_product_groups');
    }

    // Get reviewers by product group
    public function getReviewersByProductGroup(ProductGroup $productGroup)
    {
        if (!$this->isSuperAdmin()) {
            return collect();
        }

        return User::whereHas('roles', function ($query) {
            $query->where('slug', 'review');
        })->whereHas('productGroups', function ($query) use ($productGroup) {
            $query->where('product_group_id', $productGroup->id);
        })->get();
    }

    // Check if user is assigned to a specific product group
    public function hasProductGroup(ProductGroup $productGroup): bool
    {
        return $this->productGroups()->where('product_group_id', $productGroup->id)->exists();
    }

    // Get all product group names as a string
    public function getProductGroupNamesAttribute(): string
    {
        return $this->productGroups->pluck('name')->join(', ');
    }
}
