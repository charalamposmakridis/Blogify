<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Media extends Model
{
    // Prevented Mass Assignment Vulnerability
    protected $fillable=[
      'user_id','article_id','file_path','type'
    ];

    //Relations

    //One media belongs to a user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    //One media belongs to an article
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}
