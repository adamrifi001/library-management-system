<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Http\Request;

class BorrowController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $readerId = $request->input('reader_id');
        $bookId = $request->input('book_id');
        $borrowFrom = $request->input('borrow_from');
        $borrowTo = $request->input('borrow_to');

        $borrows = Borrow::with(['user', 'book'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($readerId, fn ($q) => $q->where('user_id', $readerId))
            ->when($bookId, fn ($q) => $q->where('book_id', $bookId))
            ->when($borrowFrom && $borrowTo, fn ($q) => $q->whereBetween('borrow_date', [$borrowFrom, $borrowTo]))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $readers = User::where('role', 'reader')->orderBy('name')->get();
        $books = Book::orderBy('title')->get();

        return view('admin.borrows.index', compact('borrows', 'readers', 'books', 'status', 'readerId', 'bookId', 'borrowFrom', 'borrowTo'));
    }

    public function create()
    {
        $readers = User::where('role', 'reader')->orderBy('name')->get();
        $books = Book::where('quantity', '>', 0)->orderBy('title')->get();

        return view('admin.borrows.create', compact('readers', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'book_id' => ['required', 'exists:books,id'],
            'borrow_date' => ['nullable', 'date'],
        ]);

        $book = Book::findOrFail($validated['book_id']);
        if ($book->quantity < 1) {
            return back()->withErrors(['book_id' => 'No available copies for this book']);
        }

        $alreadyBorrowed = Borrow::where('user_id', $validated['user_id'])
            ->where('book_id', $validated['book_id'])
            ->where('status', 'borrowed')
            ->exists();
        if ($alreadyBorrowed) {
            return back()->withErrors(['book_id' => 'This reader already has an active borrow for this book']);
        }

        $borrow = Borrow::create([
            'user_id' => $validated['user_id'],
            'book_id' => $validated['book_id'],
            'borrow_date' => $validated['borrow_date'] ?? now()->toDateString(),
            'status' => 'borrowed',
        ]);

        $book->decrement('quantity');

        return redirect()->route('borrows.index')->with('status', 'Borrow created');
    }

    public function edit(Borrow $borrow)
    {
        return view('admin.borrows.edit', compact('borrow'));
    }

    public function update(Request $request, Borrow $borrow)
    {
        $action = $request->input('action');
        if ($action === 'return' && $borrow->status === 'borrowed') {
            $borrow->update([
                'status' => 'returned',
                'return_date' => now()->toDateString(),
            ]);
            $borrow->book()->increment('quantity');

            return redirect()->route('borrows.index')->with('status', 'Borrow marked as returned');
        }

        return back();
    }

    public function destroy(Borrow $borrow)
    {
        $borrow->delete();

        return redirect()->route('borrows.index')->with('status', 'Borrow deleted');
    }
}
