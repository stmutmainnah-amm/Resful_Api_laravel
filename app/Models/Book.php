<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    /**
     * Mass-assignable columns for books.
     */
    protected $fillable = [
        'isbn',
        'title',
        'author',
        'published_year',
        'stock',
    ];
}
