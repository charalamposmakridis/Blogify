<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    // Prevented Mass Assignment Vulnerability. User is allowed to fill a form with only this data.
    protected $fillable=[
        'user_id','category_id','title','slug','body','thumbnail','minutes_to_read'
    ];

    // Relations

    // An article belongs to one User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // An article belongs to one Category
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // An article can have many comments
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // An article can have many media
    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    // Many articles can liked by many users
    public function likedByUsers(): BelongsToMany
    {
        // Related to User model with pivot table article_likes
        // withTimestamps(): we want to update the timestamps created_at & updated_at
        return $this->belongsToMany(User::class,'article_likes')->withTimestamps();
    }

    // Many articles can saved by many users
    public function savedByUsers(): BelongsToMany
    {
        // Related to User model with pivot table article_saves
        // withTimestamps(): we want to update the timestamps created_at & updated_at
        return $this->belongsToMany(User::class,'article_saves')->withTimestamps();
    }

    // Many articles can reposted by many users
    public function repostedByUsers(): BelongsToMany
    {
        // Related to User model with pivot table article_reposts
        // withTimestamps(): we want to update the timestamps created_at & updated_at
        return $this->belongsToMany(User::class,'article_reposts')->withTimestamps();
    }

    // Many articles can have many tags
    public function tags(): BelongsToMany
    {
        // Related to Tag model with pivot table article_tags
        // withTimestamps(): we want to update the timestamps created_at & updated_at
        return $this->belongsToMany(Tag::class,'article_tags')->withTimestamps();
    }
}
