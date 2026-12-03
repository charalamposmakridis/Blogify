<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        // Added to fillable the additional credentials we added in the migration
        'display_name',
        'short_bio',
        'web_links',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            // Store 'web_links' as JSON, we want to treat the data like array
            'web_links' => 'array'
        ];
    }

    // Relations

    // One user can post many articles
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    // One user can post many comments
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // One user can post many media
    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    // One user can like many articles
    public function articlesLiked(): BelongsToMany
    {
        // Related to Article model with pivot table article_likes
        // withTimestamps(): we want to update the timestamps created_at & updated_at
        return $this->belongsToMany(Article::class,'article_likes')->withTimestamps();
    }

    // One user can save many articles
    public function articlesSaved(): BelongsToMany
    {
        // Related to Article model with pivot table article_saves
        // withTimestamps(): we want to update the timestamps created_at & updated_at
        return $this->belongsToMany(Article::class,'article_saves')->withTimestamps();
    }

    // One user can repost many articles
    public function articlesReposted(): BelongsToMany
    {
        // Related to Article model with pivot table article_reposts
        // withTimestamps(): we want to update the timestamps created_at & updated_at
        return $this->belongsToMany(Article::class,'article_reposts')->withTimestamps();
    }

    // Who does this user follow
    public function following(): BelongsToMany
    {
        // Related to User model with pivot table follows
        // First id: foreign id of the current model
        // Second id: foreign id of the related model
        // withTimestamps(): we want to update the timestamps created_at & updated_at
        return $this->belongsToMany(User::class,'follows','follower_id','followed_id')->withTimestamps();
    }

    // Who follows the user
    public function followers(): BelongsToMany
    {
        // Related to User model with pivot table follows
        // First id: foreign id of the current model
        // Second id: foreign id of the related model
        // withTimestamps(): we want to update the timestamps created_at & updated_at
        return $this->belongsToMany(User::class,'follows','followed_id','follower_id')->withTimestamps();
    }


    // Helping method
    // Checks if a user is following other user.
    public function isFollowing(User $user): bool
    {
        return $this->following()->where('users.id', $user->id)->exists();
    }
}
