<?php

namespace App\Policies;

use App\Models\Favorite;
use App\Models\User;

class FavoritePolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Favorite $favorite): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_MEMBER, User::ROLE_MANAGER], true);
    }

    public function update(User $user, Favorite $favorite): bool
    {
        return $favorite->user_id === $user->id;
    }

    public function delete(User $user, Favorite $favorite): bool
    {
        return $this->update($user, $favorite);
    }

    public function restore(User $user, Favorite $favorite): bool
    {
        return false;
    }

    public function forceDelete(User $user, Favorite $favorite): bool
    {
        return false;
    }
}
