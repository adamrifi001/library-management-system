<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isDirector()) {
            return redirect()->route('director.dashboard');
        } elseif ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('reader.home');
        }
    }

    public function director()
    {
        $totalBooks = Book::count();
        $totalAuthors = Author::count();
        $totalCategories = DB::table('categories')->count();
        $totalReaders = User::where('role', 'reader')->count();
        $totalAdmins = User::where('role', 'admin')->count();

        $activeBorrows = Borrow::where('status', 'borrowed')->count();
        $returnedBorrows = Borrow::where('status', 'returned')->count();

        $topLiked = DB::table('book_likes')
            ->select('book_id', DB::raw('COUNT(*) as likes'))
            ->groupBy('book_id')
            ->orderByDesc('likes')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                $book = Book::find($row->book_id);

                return ['book' => $book, 'likes' => $row->likes];
            });

        $topSaved = DB::table('book_saves')
            ->select('book_id', DB::raw('COUNT(*) as saves'))
            ->groupBy('book_id')
            ->orderByDesc('saves')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                $book = Book::find($row->book_id);

                return ['book' => $book, 'saves' => $row->saves];
            });

        $topRated = DB::table('book_ratings')
            ->select('book_id', DB::raw('AVG(rating) as avg_rating'), DB::raw('COUNT(*) as votes'))
            ->groupBy('book_id')
            ->having('votes', '>=', 1)
            ->orderByDesc('avg_rating')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                $book = Book::find($row->book_id);

                return ['book' => $book, 'avg_rating' => round($row->avg_rating, 2), 'votes' => $row->votes];
            });

        $recentBorrows = Borrow::with(['user', 'book'])->orderByDesc('created_at')->limit(5)->get();

        return view('director.dashboard', compact(
            'totalBooks',
            'totalAuthors',
            'totalCategories',
            'totalReaders',
            'totalAdmins',
            'activeBorrows',
            'returnedBorrows',
            'topLiked',
            'topSaved',
            'topRated',
            'recentBorrows'
        ));
    }

    public function admin()
    {
        $totalBooks = Book::count();
        $totalAuthors = Author::count();
        $totalCategories = DB::table('categories')->count();
        $totalReaders = User::where('role', 'reader')->count();
        $activeBorrows = Borrow::where('status', 'borrowed')->count();

        $topLiked = DB::table('book_likes')
            ->select('book_id', DB::raw('COUNT(*) as likes'))
            ->groupBy('book_id')
            ->orderByDesc('likes')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                $book = Book::find($row->book_id);

                return ['book' => $book, 'likes' => $row->likes];
            });

        $topSaved = DB::table('book_saves')
            ->select('book_id', DB::raw('COUNT(*) as saves'))
            ->groupBy('book_id')
            ->orderByDesc('saves')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                $book = Book::find($row->book_id);

                return ['book' => $book, 'saves' => $row->saves];
            });

        $topRated = DB::table('book_ratings')
            ->select('book_id', DB::raw('AVG(rating) as avg_rating'), DB::raw('COUNT(*) as votes'))
            ->groupBy('book_id')
            ->having('votes', '>=', 1)
            ->orderByDesc('avg_rating')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                $book = Book::find($row->book_id);

                return ['book' => $book, 'avg_rating' => round($row->avg_rating, 2), 'votes' => $row->votes];
            });

        $recentBorrows = Borrow::with(['user', 'book'])->orderByDesc('created_at')->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalAuthors',
            'totalCategories',
            'totalReaders',
            'activeBorrows',
            'topLiked',
            'topSaved',
            'topRated',
            'recentBorrows'
        ));
    }

    public function reader()
    {
        return redirect()->route('catalog.index');
    }
}
