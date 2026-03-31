<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $books          = $query->latest()->paginate(12);
        $categories     = Category::orderBy('name')->get();
        $totalBooks     = Book::count();
        $availableBooks = Book::where('status', 'available')->count();
        $borrowedBooks  = Book::whereColumn('available_stock', '<', 'total_stock')->count();

        return view('admin.books.index', compact(
            'books', 'categories', 'totalBooks', 'availableBooks', 'borrowedBooks'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:150',
            'publisher'      => 'nullable|string|max:150',
            'category_id'    => 'required|exists:categories,id',
            'isbn'           => 'nullable|string|max:20|unique:books,isbn',
            'published_year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'total_stock'    => 'required|integer|min:1',
            'status'         => 'required|in:available,unavailable',
            'description'    => 'nullable|string',
            'cover_image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'rack_code'      => 'nullable|string|max:20',
            'rack_position'  => 'nullable|string|max:20',
        ]);

        $validated['available_stock'] = $validated['total_stock'];

        if ($request->hasFile('cover_image')) {
            $file      = $request->file('cover_image');
            $filename  = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('covers'), $filename);
            $validated['cover_image'] = 'covers/' . $filename;
        }

        DB::transaction(function () use ($validated, $request) {
            $book = Book::create($validated);

            // Generate prefix dari judul buku
            $prefix = $this->generatePrefix($book->title, $book->id);

            // Generate eksemplar buku otomatis
            for ($i = 1; $i <= $book->total_stock; $i++) {
                $copyCode = $prefix . '-' . str_pad($i, 3, '0', STR_PAD_LEFT);

                BookCopy::create([
                    'book_id'       => $book->id,
                    'copy_code'     => $copyCode,
                    'rack_code'     => $request->rack_code ?? null,
                    'rack_position' => $request->rack_position
                        ? $request->rack_position . '-' . str_pad($i, 2, '0', STR_PAD_LEFT)
                        : null,
                    'condition' => 'good',
                    'status'    => 'available',
                ]);
            }
        });

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku "' . $validated['title'] . '" berhasil ditambahkan dengan ' . $validated['total_stock'] . ' eksemplar!');
    }

    public function show(Book $book)
    {
        $book->load('category', 'copies', 'loanDetails.loan.user');
        return view('admin.books.show', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:150',
            'publisher'      => 'nullable|string|max:150',
            'category_id'    => 'required|exists:categories,id',
            'isbn'           => 'nullable|string|max:20|unique:books,isbn,' . $book->id,
            'published_year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'total_stock'    => 'required|integer|min:1',
            'status'         => 'required|in:available,unavailable',
            'description'    => 'nullable|string',
            'cover_image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'rack_code'      => 'nullable|string|max:20',
            'rack_position'  => 'nullable|string|max:20',
        ]);

        DB::transaction(function () use ($validated, $request, $book) {
            $oldStock = $book->total_stock;
            $newStock = $validated['total_stock'];

            $diff = $newStock - $oldStock;
            $validated['available_stock'] = max(0, $book->available_stock + $diff);

            if ($request->hasFile('cover_image')) {
                // Hapus cover lama jika ada
                if ($book->cover_image && file_exists(public_path($book->cover_image))) {
                    unlink(public_path($book->cover_image));
                }
                $file      = $request->file('cover_image');
                $filename  = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('covers'), $filename);
                $validated['cover_image'] = 'covers/' . $filename;
            }

            $book->update($validated);

            // Update rack_code eksemplar yang available
            if ($request->filled('rack_code')) {
                $book->copies()->where('status', 'available')->update([
                    'rack_code' => $request->rack_code,
                ]);
            }

            // Jika stok bertambah, tambah eksemplar baru
            if ($newStock > $oldStock) {
                $prefix   = $this->generatePrefix($book->title, $book->id);
                $existing = $book->copies()->count();

                for ($i = $existing + 1; $i <= $newStock; $i++) {
                    $copyCode = $prefix . '-' . str_pad($i, 3, '0', STR_PAD_LEFT);

                    BookCopy::create([
                        'book_id'       => $book->id,
                        'copy_code'     => $copyCode,
                        'rack_code'     => $request->rack_code ?? null,
                        'rack_position' => $request->rack_position
                            ? $request->rack_position . '-' . str_pad($i, 2, '0', STR_PAD_LEFT)
                            : null,
                        'condition' => 'good',
                        'status'    => 'available',
                    ]);
                }
            }
        });

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku "' . $book->title . '" berhasil diperbarui!');
    }

    public function destroy(Book $book)
    {
        $activeLoans = $book->loanDetails()
            ->whereHas('loan', fn($q) => $q->whereIn('status', ['pending', 'approved']))
            ->count();

        if ($activeLoans > 0) {
            return redirect()->route('admin.books.index')
                ->with('error', 'Buku tidak dapat dihapus karena masih ada peminjaman aktif.');
        }

        if ($book->cover_image && file_exists(public_path($book->cover_image))) {
            unlink(public_path($book->cover_image));
        }

        $title = $book->title;
        $book->copies()->delete();
        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku "' . $title . '" berhasil dihapus.');
    }

    // ── Generate prefix unik dari judul buku ──
    private function generatePrefix(string $title, int $bookId): string
    {
        $words  = explode(' ', strtoupper(preg_replace('/[^a-zA-Z\s]/', '', $title)));
        $prefix = '';

        foreach ($words as $word) {
            if (strlen($prefix) >= 3) break;
            if (!empty($word)) $prefix .= $word[0];
        }

        if (strlen($prefix) < 2) {
            $clean  = preg_replace('/[^a-zA-Z]/', '', strtoupper($title));
            $prefix = substr($clean, 0, 3);
        }

        // Cek duplikasi prefix dengan buku lain
        $exists = BookCopy::where('copy_code', 'like', $prefix . '-%')
                          ->where('book_id', '!=', $bookId)
                          ->exists();

        if ($exists) {
            $prefix = $prefix . $bookId;
        }

        return $prefix;
    }
}
