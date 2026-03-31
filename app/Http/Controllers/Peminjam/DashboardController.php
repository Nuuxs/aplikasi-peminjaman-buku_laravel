<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $activeLoans   = Loan::where('user_id', $userId)
                            ->whereIn('status', ['approved', 'overdue'])
                            ->count();

        $returnedLoans = Loan::where('user_id', $userId)
                            ->where('status', 'returned')
                            ->count();

        $loans = Loan::where('user_id', Auth::id())
            ->with([
                'loanDetails.book.category',
                'loanDetails.bookCopy',  // ← pastikan ini ada
            ])
            ->latest()
            ->get();

        return view('peminjam.dashboard', compact(
            'activeLoans',
            'returnedLoans',
            'loans'
        ));
    }
}
