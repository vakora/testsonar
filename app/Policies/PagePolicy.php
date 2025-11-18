<?php

namespace App\Policies;

use App\Models\Page;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PagePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    public function view(User $user, Page $page): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    public function update(User $user, Page $page): bool
    {
        return $user->isSuperAdmin() || ($user->isAdmin() && $page->user_id === $user->id);
    }

    public function delete(User $user, Page $page): bool
    {
        return $user->isSuperAdmin() || ($user->isAdmin() && $page->user_id === $user->id);
    }
}
