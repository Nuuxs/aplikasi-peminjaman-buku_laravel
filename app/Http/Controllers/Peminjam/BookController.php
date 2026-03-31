<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $books         = $query->latest()->paginate(9);
        $categories    = Category::orderBy('name')->get();
        $totalBooks    = Book::count();
        $availableBooks = Book::where('status', 'available')->count();

        return view('peminjam.books.index', compact(
            'books', 'categories', 'totalBooks', 'availableBooks'
        ));
    }

    public function show(Book $book)
{
    $book->load('category');

    // Cek apakah user sudah meminjam buku INI dan belum dikembalikan
    $alreadyBorrowed = \App\Models\LoanDetail::whereHas('loan', function ($q) {
            $q->where('user_id', auth()->id())
              ->whereIn('status', ['pending', 'approved', 'overdue']);
        })
        ->where('book_id', $book->id)
        ->exists();

    $relatedBooks = Book::where('category_id', $book->category_id)
                       ->where('id', '!=', $book->id)
                       ->limit(4)->get();

    return view('peminjam.books.show', compact('book', 'alreadyBorrowed', 'relatedBooks'));
}
}
