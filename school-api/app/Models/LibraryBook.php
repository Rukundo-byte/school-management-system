<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryBook extends Model
{
    protected $table = 'library_books';

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'publisher',
        'year',
        'category',
        'copies',
        'available_copies',
        'shelf',
        'status',
    ];
}
