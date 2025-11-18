<?php

namespace App\Policies;

use App\Models\PollResponse;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PollResponsePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any poll responses.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdminOrSuperAdmin();
    }

    /**
     * Determine whether the user can view the poll response.
     */
    public function view(User $user, PollResponse $pollResponse): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isAdmin()) {
            // Admin can only view responses for polls they have access to
            return $user->can('view', $pollResponse->poll);
        }

        // Regular users can only view their own responses
        return $user->id === $pollResponse->user_id;
    }

    /**
     * Determine whether the user can create poll responses.
     */
    public function create(User $user): bool
    {
        // Anyone can respond to a poll
        return true;
    }

    /**
     * Determine whether the user can delete the poll response.
     */
    public function delete(User $user, PollResponse $pollResponse): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isAdmin()) {
            // Admin can delete responses for polls they created
            return $pollResponse->poll->created_by === $user->id;
        }

        return false;
    }
}