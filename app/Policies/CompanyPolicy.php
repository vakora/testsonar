<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CompanyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin()
            || $user->isAdmin()
            || $user->isReviewer();
    }

    public function view(User $user, Company $company): bool
    {
        // SuperAdmin can view all companies
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Admin can view companies in their state's conferences
        if ($user->isAdmin()) {
            return $company->conference->state_id === $user->state_id;
        }

        // Reviewer can only view companies in their assigned conferences
        if ($user->isReviewer()) {
            return $user->reviewingConferences()
                ->where('conferences.id', $company->conference_id)
                ->exists();
        }

        return false;
    }

    public function transferReview(User $user, Company $company)
    {
        return $user->hasRole('admin');
    }
}
