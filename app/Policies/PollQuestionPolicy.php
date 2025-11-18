<?php

namespace App\Policies;

use App\Models\PollQuestion;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PollQuestionPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any poll questions.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdminOrSuperAdmin();
    }

    /**
     * Determine whether the user can view the poll question.
     */
    public function view(User $user, PollQuestion $pollQuestion): bool
    {
        // Defer to the poll policy for access control
        return $user->can('view', $pollQuestion->poll);
    }

    /**
     * Determine whether the user can create poll questions.
     */
    public function create(User $user): bool
    {
        return $user->isAdminOrSuperAdmin();
    }

    /**
     * Determine whether the user can update the poll question.
     */
    public function update(User $user, PollQuestion $pollQuestion): bool
    {
        // Defer to the poll policy for access control
        return $user->can('update', $pollQuestion->poll);
    }

    /**
     * Determine whether the user can delete the poll question.
     */
    public function delete(User $user, PollQuestion $pollQuestion): bool
    {
        // Defer to the poll policy for access control
        return $user->can('update', $pollQuestion->poll);
    }
}