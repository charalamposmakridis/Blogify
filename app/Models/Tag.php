<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    // Prevented Mass Assignment Vulnerability
    protected $fillable=[
      'name','slug'
    ];

    // Relations

    // Many tags can have many articles
    public function articles(): BelongsToMany
    {
        // Related to Article model with pivot table article_tags
        // withTimestamps(): we want to update the timestamps created_at & updated_at
        return $this->belongsToMany(Article::class,'article_tags')->withTimestamps();
    }
}
