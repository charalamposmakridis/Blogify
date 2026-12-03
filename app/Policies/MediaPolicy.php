<?php

namespace App\Policies;

use App\Models\Media;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MediaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    // It is optional for a user to be logged in
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    // It is optional for a user to be logged in
    public function view(?User $user, Media $media): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */

    // One media can be published only if a user is logged in.
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */

    // One user can update a media if the id equals with the id of the user who published the media
    public function update(User $user, Media $media): bool
    {
        return $user->id === $media->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    // One user can delete a media if the id equals with the id of the user who published the media
    public function delete(User $user, Media $media): bool
    {
        return $user->id === $media->user_id;
    }
}
