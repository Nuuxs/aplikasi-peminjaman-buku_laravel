<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fine;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['user', 'loanDetails.book', 'loanDetails.bookCopy']);

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by nama anggota atau kode pinjam
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('loan_code', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        // Auto update status overdue
        Loan::where('status', 'approved')
            ->where('due_date', '<', Carbon::today())
            ->update(['status' => 'overdue']);

        $loans = $query->latest()->paginate(15);

        // Stats
        $stats = [
            'pending'  => Loan::where('status', 'pending')->count(),
            'approved' => Loan::where('status', 'approved')->count(),
            'overdue'  => Loan::where('status', 'overdue')->count(),
            'returned' => Loan::where('status', 'returned')->count(),
        ];

        return view('admin.loans.index', compact('loans', 'stats'));
    }

    public function show(Loan $loan)
    {
        $loan->load(['user', 'loanDetails.book.category', 'loanDetails.bookCopy', 'fine', 'approvedBy']);
        return view('admin.loans.show', compact('loan'));
    }

    public function approve(Request $request, Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Peminjaman ini tidak dapat disetujui.');
        }

        DB::transaction(function () use ($loan) {
            $loan->update([
                'status'      => 'approved',
                'approved_by' => auth()->id(),
            ]);

            // Update status copy dari reserved ke borrowed
            foreach ($loan->loanDetails as $detail) {
                if ($detail->bookCopy) {
                    $detail->bookCopy->update(['status' => 'borrowed']);
                }
            }
        });

        return back()->with('success', 'Peminjaman #' . $loan->loan_code . ' berhasil disetujui!');
    }

    public function reject(Request $request, Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Peminjaman ini tidak dapat ditolak.');
        }

        $request->validate([
            'reject_reason' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($loan, $request) {
            $loan->update([
                'status' => 'rejected',
                'notes'  => $request->reject_reason
                    ? 'Ditolak: ' . $request->reject_reason
                    : 'Ditolak oleh admin.',
            ]);

            // Kembalikan status copy ke available
            foreach ($loan->loanDetails as $detail) {
                if ($detail->bookCopy) {
                    $detail->bookCopy->update(['status' => 'available']);
                }
                // Kembalikan stok buku
                $detail->book()->increment('available_stock');
                // Update status buku jika stok sudah ada
                if ($detail->book->available_stock > 0) {
                    $detail->book->update(['status' => 'available']);
                }
            }
        });

        return back()->with('success', 'Peminjaman #' . $loan->loan_code . ' berhasil ditolak.');
    }

    public function return(Request $request, Loan $loan)
    {
        if (!in_array($loan->status, ['approved', 'overdue'])) {
            return back()->with('error', 'Peminjaman ini tidak dapat dikembalikan.');
        }

        DB::transaction(function () use ($loan) {
            $returnDate = Carbon::today();
            $dueDate    = Carbon::parse($loan->due_date);
            $overdueDays = $returnDate->gt($dueDate)
                ? $dueDate->diffInDays($returnDate)
                : 0;

            $loan->update([
                'status'      => 'returned',
                'return_date' => $returnDate,
            ]);

            // Kembalikan stok & update copy
            foreach ($loan->loanDetails as $detail) {
                if ($detail->bookCopy) {
                    $detail->bookCopy->update(['status' => 'available']);
                }
                $detail->book()->increment('available_stock');
                if ($detail->book->available_stock > 0) {
                    $detail->book->update(['status' => 'available']);
                }
            }

            // Buat denda jika terlambat
            if ($overdueDays > 0) {
                $amountPerDay = 1000;
                $totalAmount  = $overdueDays * $amountPerDay * $loan->loanDetails->count();

                Fine::create([
                    'loan_id'        => $loan->id,
                    'user_id'        => $loan->user_id,
                    'overdue_days'   => $overdueDays,
                    'amount_per_day' => $amountPerDay,
                    'total_amount'   => $totalAmount,
                    'status'         => 'unpaid',
                ]);
            }
        });

        $msg = 'Buku berhasil dikembalikan!';
        $overdueCheck = Carbon::today()->gt(Carbon::parse($loan->due_date));
        if ($overdueCheck) {
            $days = Carbon::parse($loan->due_date)->diffInDays(Carbon::today());
            $msg .= ' Denda keterlambatan ' . $days . ' hari telah dicatat.';
        }

        return back()->with('success', $msg);
    }
}
