<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PostPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    public function view(User $user, Post $post): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    public function update(User $user, Post $post): bool
    {
        return $user->isSuperAdmin() || ($user->isAdmin() && $post->user_id === $user->id);
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->isSuperAdmin() || ($user->isAdmin() && $post->user_id === $user->id);
    }
}
