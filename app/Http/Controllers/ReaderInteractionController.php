<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReaderInteractionController extends Controller
{
    public function like(Book $book)
    {
        $user = Auth::user();
        $exists = $user->likedBooks()->where('book_id', $book->id)->exists();
        if ($exists) {
            $user->likedBooks()->detach($book->id);
        } else {
            $user->likedBooks()->attach($book->id);
        }

        return back();
    }

    public function save(Book $book)
    {
        $user = Auth::user();
        $exists = $user->savedBooks()->where('book_id', $book->id)->exists();
        if ($exists) {
            $user->savedBooks()->detach($book->id);
        } else {
            $user->savedBooks()->attach($book->id);
        }

        return back();
    }

    public function rate(Request $request, Book $book)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $user = Auth::user();
        $user->ratedBooks()->syncWithoutDetaching([
            $book->id => ['rating' => $validated['rating']],
        ]);

        return back();
    }

    public function addToReadingList(Book $book)
    {
        $user = Auth::user();
        $exists = $user->readingList()->where('book_id', $book->id)->exists();
        if (! $exists) {
            $user->readingList()->attach($book->id);
        }

        return back();
    }

    public function removeFromReadingList(Book $book)
    {
        $user = Auth::user();
        $user->readingList()->detach($book->id);

        return back();
    }
}
