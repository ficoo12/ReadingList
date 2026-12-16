<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['title', 'author', 'rating', 'notes', 'cover_url', 'isbn'];

     
}
