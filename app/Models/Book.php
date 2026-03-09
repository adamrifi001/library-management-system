<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'quantity',
        'author_id',
        'category_id',
    ];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrows()
    {
        return $this->hasMany(Borrow::class);
    }

    public function usersWhoLiked()
    {
        return $this->belongsToMany(User::class, 'book_likes')->withTimestamps();
    }

    public function usersWhoSaved()
    {
        return $this->belongsToMany(User::class, 'book_saves')->withTimestamps();
    }

    public function usersWhoRated()
    {
        return $this->belongsToMany(User::class, 'book_ratings')->withPivot('rating')->withTimestamps();
    }

    public function ratings()
    {
        return $this->hasMany(BookRating::class);
    }

    public function usersWithInReadingList()
    {
        return $this->belongsToMany(User::class, 'reading_lists')->withTimestamps();
    }
}
