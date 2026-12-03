<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // Prevented Mass Assignment Vulnerability
    protected $fillable=[
      'name','slug'
    ];

    // Relations

    // One category has many articles
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
