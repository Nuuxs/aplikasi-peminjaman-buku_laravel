<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fine;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FineController extends Controller
{
    public function index(Request $request)
    {
        // Auto generate & update denda overdue
        $this->autoGenerateFines();

        $query = Fine::with(['user', 'loan.loanDetails.book']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('loan', fn($l) => $l->where('loan_code', 'like', "%{$search}%"));
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $fines = $query->latest()->paginate(15);

        // Stats
        $totalFines  = Fine::count();
        $unpaidFines = Fine::where('status', 'unpaid')->count();
        $paidFines   = Fine::where('status', 'paid')->count();
        $totalUnpaid = Fine::where('status', 'unpaid')->sum('total_amount');
        $totalPaid   = Fine::where('status', 'paid')->sum('total_amount');

        return view('admin.fines.index', compact(
            'fines', 'totalFines', 'unpaidFines', 'paidFines', 'totalUnpaid', 'totalPaid'
        ));
    }

    public function markAsPaid(Fine $fine)
    {
        if ($fine->status === 'paid') {
            return back()->with('error', 'Denda ini sudah dibayar.');
        }

        $fine->update([
            'status'    => 'paid',
            'paid_date' => now()->toDateString(),
        ]);

        return back()->with('success', 'Denda anggota ' . $fine->user->name . ' sebesar Rp ' . number_format($fine->total_amount, 0, ',', '.') . ' berhasil ditandai lunas!');
    }

    private function autoGenerateFines(): void
    {
        $today = Carbon::today();

        // 1. Buat denda baru untuk overdue yang belum punya denda
        $overdueLoans = Loan::whereIn('status', ['approved', 'overdue'])
            ->where('due_date', '<', $today)
            ->whereDoesntHave('fine')
            ->with('loanDetails')
            ->get();

        foreach ($overdueLoans as $loan) {
            $overdueDays  = Carbon::parse($loan->due_date)->diffInDays($today);
            $amountPerDay = 1000;

            Fine::create([
                'loan_id'        => $loan->id,
                'user_id'        => $loan->user_id,
                'overdue_days'   => $overdueDays,
                'amount_per_day' => $amountPerDay,
                'total_amount'   => $overdueDays * $amountPerDay * $loan->loanDetails->count(),
                'status'         => 'unpaid',
            ]);

            // Update status loan jadi overdue
            $loan->update(['status' => 'overdue']);
        }

        // 2. Update denda yang sudah ada tapi belum lunas (hari makin bertambah)
        $existingFines = Fine::where('status', 'unpaid')
            ->whereHas('loan', fn($q) => $q
                ->whereIn('status', ['approved', 'overdue'])
                ->where('due_date', '<', $today))
            ->with('loan.loanDetails')
            ->get();

        foreach ($existingFines as $fine) {
            $overdueDays = Carbon::parse($fine->loan->due_date)->diffInDays($today);
            $fine->update([
                'overdue_days' => $overdueDays,
                'total_amount' => $overdueDays * $fine->amount_per_day * $fine->loan->loanDetails->count(),
            ]);
        }
    }
}
