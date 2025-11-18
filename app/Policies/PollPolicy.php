<?php

namespace App\Policies;

use App\Models\Poll;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PollPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any polls.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdminOrSuperAdmin();
    }

    /**
     * Determine whether the user can view the poll.
     */
    public function view(User $user, Poll $poll): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isAdmin()) {
            // Admin can only view polls they created or for conferences in their state
            if ($poll->created_by === $user->id) {
                return true;
            }

            if ($poll->isConferencePoll() && $poll->conference->state_id === $user->state_id) {
                return true;
            }
        }

        return false;
    }

    /**
     * Determine whether the user can create polls.
     */
    public function create(User $user): bool
    {
        return $user->isAdminOrSuperAdmin();
    }

    /**
     * Determine whether the user can update the poll.
     */
    public function update(User $user, Poll $poll): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isAdmin()) {
            // Admin can only update polls they created
            if ($poll->created_by === $user->id) {
                return true;
            }

            // Admin can update polls for conferences in their state
            if ($poll->isConferencePoll() && $poll->conference->state_id === $user->state_id) {
                return true;
            }
        }

        return false;
    }

    /**
     * Determine whether the user can delete the poll.
     */
    public function delete(User $user, Poll $poll): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isAdmin()) {
            // Admin can only delete polls they created
            if ($poll->created_by === $user->id) {
                return true;
            }
        }

        return false;
    }
}