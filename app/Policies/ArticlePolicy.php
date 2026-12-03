<?php

namespace App\Policies;

use App\Models\Article;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ArticlePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    // We include (?) because it is optional for a user to be logged in.
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    // We include (?) because it is optional for a user to be logged in.
    public function view(?User $user, Article $article): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    // We return 'true' because we have laravel/breeze authentication and has
    // Laravel/Breeze comes with built-in middleware to protect our routes
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    // We check if the id of the user equals with the id of the user that posted the article
    public function update(User $user, Article $article): bool
    {
        return $user->id === $article->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    // We check if the id of the user equals with the id of the user that posted the article
    public function delete(User $user, Article $article): bool
    {
        return $user->id === $article->user_id;
    }

    // Check if the user has permission to like an article (if is logged in)
    // We have laravel/breeze so we return true
    public function like(User $user, Article $article): bool
    {
        return true;
    }

    // Check if the user has permission to save an article (if is logged in)
    // We have laravel/breeze so we return true
    public function save(User $user, Article $article): bool
    {
        return true;
    }

    // Check if the user has permission to save an article (if is logged in)
    // We have laravel/breeze so we return true
    public function repost(User $user, Article $article): bool
    {
        return true;
    }
}
