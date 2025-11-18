<?php

namespace App\Policies;

use App\Models\Conference;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ConferencePolicy
{
    use HandlesAuthorization;

    public function view(User $user, Conference $conference): bool
    {
        // Allow superadmins to view all conferences
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Admins can view conferences in their state
        if ($user->isAdmin()) {
            return $user->state_id === $conference->state_id;
        }

        // Reviewers can view conferences they're assigned to
        if ($user->isReviewer()) {
            return $user->reviewingConferences->contains($conference);
        }

        // Regular users can only view conferences in their state
        return $user->state_id === $conference->state_id;
        // Regular users can only view conferences in their state
        return $user->state_id === $conference->state_id;
    }

    // Similar logic for other actions (viewAny, create, update, delete)
    public function viewAny(User $user): bool
    {
        // SuperAdmins can see all conferences
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Regular users can only see the list (but it will be filtered)
        return true;
    }

    public function create(User $user): bool
    {
        // Only admins and superadmins can create conferences
        return $user->isAdmin() || $user->isSuperAdmin();
    }

    public function update(User $user, Conference $conference): bool
    {
        // SuperAdmins can update any conference
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Admins can only update conferences in their state
        if ($user->isAdmin()) {
            return $user->state_id === $conference->state_id;
        }

        return false;
    }

    public function delete(User $user, Conference $conference): bool
    {
        // Similar logic to update
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isAdmin()) {
            return $user->state_id === $conference->state_id;
        }

        return false;
    }
}
