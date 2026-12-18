<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Book extends Model
{
    protected $fillable = ['title', 'author', 'status', 'rating', 'notes', 'cover_url', 'isbn'];

    public function categories():BelongsToMany {
        return $this->belongsToMany(Category::class)->withTimestamps();
    }
     
}
