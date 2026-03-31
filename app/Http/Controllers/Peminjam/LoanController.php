<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Loan;
use App\Models\LoanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::where('user_id', Auth::id())
                    ->with(['loanDetails.book', 'loanDetails.bookCopy'])
                    ->latest()
                    ->paginate(10);

        return view('peminjam.loans.index', compact('loans'));
    }

    public function create(Request $request)
    {
        // Cek profil lengkap
        $user = Auth::user();
        if (empty($user->phone) || empty($user->address)) {
            return redirect()->route('peminjam.profile')
                ->with('error', 'Harap lengkapi data diri terlebih dahulu sebelum meminjam buku.');
        }

        // Cek apakah ada peminjaman aktif yang belum dikembalikan (max 3)
        $activeLoans = Loan::where('user_id', Auth::id())
                          ->whereIn('status', ['pending', 'approved', 'overdue'])
                          ->count();

        if ($activeLoans >= 3) {
            return redirect()->route('peminjam.books.index')
                ->with('error', 'Kamu sudah memiliki ' . $activeLoans . ' peminjaman aktif. Kembalikan buku terlebih dahulu.');
        }

        $book = Book::with(['copies' => function ($q) {
            $q->where('status', 'available')
              ->where('condition', '!=', 'lost')
              ->orderBy('copy_code');
        }, 'category'])->findOrFail($request->book_id);

        if ($book->available_stock <= 0 || $book->status === 'unavailable') {
            return redirect()->route('peminjam.books.index')
                ->with('error', 'Maaf, buku ini sedang tidak tersedia.');
        }

        return view('peminjam.loans.create', compact('book'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id'    => 'required|exists:books,id',
            'copy_ids'   => 'required|array|min:1|max:1', // ← ubah max:3 jadi max:1
            'copy_ids.*' => 'exists:book_copies,id',
            'notes'      => 'nullable|string|max:500',
        ], [
            'copy_ids.required' => 'Pilih 1 eksemplar buku.',
            'copy_ids.max'      => 'Hanya boleh memilih 1 eksemplar per peminjaman.',
        ]);

        // Cek profil lengkap
        $user = Auth::user();
        if (empty($user->phone) || empty($user->address)) {
            return redirect()->route('peminjam.profile')
                ->with('error', 'Harap lengkapi data diri terlebih dahulu.');
        }

        // Cek max peminjaman aktif
        $activeLoans = Loan::where('user_id', Auth::id())
                        ->whereIn('status', ['pending', 'approved', 'overdue'])
                        ->count();

        if ($activeLoans >= 3) {
            return back()->with('error', 'Maksimal 3 peminjaman aktif.');
        }

        // Cek apakah buku yang dipilih sudah pernah dipinjam dan belum dikembalikan
        $alreadyBorrowedBookIds = LoanDetail::whereHas('loan', function ($q) {
                $q->where('user_id', Auth::id())
                ->whereIn('status', ['pending', 'approved', 'overdue']);
            })
            ->pluck('book_id')
            ->toArray();

        if (in_array($request->book_id, $alreadyBorrowedBookIds)) {
            return back()->with('error', 'Kamu sudah meminjam buku ini dan belum dikembalikan. Kembalikan dulu sebelum meminjam lagi.');
        }

        // Validasi semua copy masih available
        $copies = BookCopy::whereIn('id', $request->copy_ids)
                        ->where('book_id', $request->book_id)
                        ->where('status', 'available')
                        ->get();

        if ($copies->count() !== count($request->copy_ids)) {
            return back()->with('error', 'Beberapa eksemplar yang dipilih sudah tidak tersedia. Silakan pilih ulang.');
        }

        DB::transaction(function () use ($request, $copies, $user) {
            $loanDate = Carbon::today();
            $dueDate  = Carbon::today()->addDays(7);

            // Generate loan code unik
            $loanCode = 'LN-' . strtoupper(substr($user->name, 0, 3))
                        . '-' . $loanDate->format('dmY')
                        . '-' . str_pad(Loan::count() + 1, 4, '0', STR_PAD_LEFT);

            // Buat loan
            $loan = Loan::create([
                'user_id'   => $user->id,
                'loan_code' => $loanCode,
                'loan_date' => $loanDate,
                'due_date'  => $dueDate,
                'status'    => 'pending',
                'notes'     => $request->notes,
            ]);

            // Buat loan details & update status copy
            foreach ($copies as $copy) {
                LoanDetail::create([
                    'loan_id'      => $loan->id,
                    'book_id'      => $copy->book_id,
                    'book_copy_id' => $copy->id,
                    'quantity'     => 1,
                ]);

                // Tandai eksemplar sebagai reserved
                $copy->update(['status' => 'reserved']);

                // Kurangi available_stock buku
                $copy->Book()->decrement('available_stock');
            }

            // Update status buku jika stok habis
            $book = Book::find($request->book_id);
            if ($book->available_stock <= 0) {
                $book->update(['status' => 'unavailable']);
            }
        });

        return redirect()->route('peminjam.dashboard')
            ->with('success', 'Permintaan peminjaman berhasil diajukan! Tunggu konfirmasi dari admin.');
    }

    public function show(Loan $loan)
    {
        // Pastikan hanya pemilik yang bisa lihat
        if ($loan->user_id !== Auth::id()) {
            abort(403);
        }

        $loan->load(['loanDetails.book.category', 'loanDetails.bookCopy', 'fine']);

        return view('peminjam.loans.show', compact('loan'));
    }
}
