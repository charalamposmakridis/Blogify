<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Determine whether the user can update the model.
     */

    // One user can edit their profile if the id of the current user equals with the id of the user that updates the profile
    public function update(User $user, User $profileUser): bool
    {
        return $user->id === $profileUser->id;
    }

    // This functions checks if the user is authorized to check the other tabs on a user's profile
    public function viewPrivate(User $user, User $profileUser): bool
    {
        return $user->id === $profileUser->id;
    }

    // This function checks if the user has permission to follow other users.
    public function follow(User $user, User $profileUser): bool
    {
        return $user->id !== $profileUser->id;
    }
}
