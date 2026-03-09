<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Borrow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $categoryId = $request->input('category_id');

        $books = Book::with(['author', 'category'])
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('title', 'like', "%{$q}%")
                        ->orWhereHas('author', function ($a) use ($q) {
                            $a->where('name', 'like', "%{$q}%");
                        });
                });
            })
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('reader.catalog', compact('books', 'categories', 'q', 'categoryId'));
    }

    public function readingList(Request $request)
    {
        $user = auth()->user();
        $books = $user->readingList()->with(['author', 'category'])->orderBy('title')->paginate(12);
        return view('reader.reading-list', compact('books'));
    }

    public function savedList(Request $request)
    {
        $user = auth()->user();
        $books = $user->savedBooks()->with(['author', 'category'])->orderBy('title')->paginate(12);
        return view('reader.saved-list', compact('books'));
    }

    public function myBorrows(Request $request)
    {
        $user = auth()->user();
        $status = $request->input('status', 'borrowed');
        $borrows = Borrow::with(['book.author', 'book.category'])
            ->where('user_id', $user->id)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();
        return view('reader.my-borrows', compact('borrows', 'status'));
    }

    public function show(Book $book)
    {
        $book->load(['author', 'category']);
        $user = auth()->user();
        $liked = false;
        $saved = false;
        $inReadingList = false;
        $rating = null;
        $likesCount = DB::table('book_likes')->where('book_id', $book->id)->count();
        $savesCount = DB::table('book_saves')->where('book_id', $book->id)->count();
        $avgRating = DB::table('book_ratings')->where('book_id', $book->id)->avg('rating');
        $avgRating = $avgRating ? round($avgRating, 2) : null;
        $ratingVotes = DB::table('book_ratings')->where('book_id', $book->id)->count();
        if ($user) {
            $liked = $user->likedBooks()->where('book_id', $book->id)->exists();
            $saved = $user->savedBooks()->where('book_id', $book->id)->exists();
            $inReadingList = $user->readingList()->where('book_id', $book->id)->exists();
            $rating = $user->ratedBooks()->where('book_id', $book->id)->value('rating');
        }

        return view('reader.book', compact('book', 'liked', 'saved', 'inReadingList', 'rating', 'likesCount', 'savesCount', 'avgRating', 'ratingVotes'));
    }
}
