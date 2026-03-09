<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function borrows()
    {
        return $this->hasMany(Borrow::class);
    }

    public function likedBooks()
    {
        return $this->belongsToMany(Book::class, 'book_likes')->withTimestamps();
    }

    public function savedBooks()
    {
        return $this->belongsToMany(Book::class, 'book_saves')->withTimestamps();
    }

    public function ratedBooks()
    {
        return $this->belongsToMany(Book::class, 'book_ratings')->withPivot('rating')->withTimestamps();
    }

    public function readingList()
    {
        return $this->belongsToMany(Book::class, 'reading_lists')->withTimestamps();
    }

    // Helper methods for roles
    public function isDirector()
    {
        return $this->role === 'director';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isReader()
    {
        return $this->role === 'reader';
    }
}
