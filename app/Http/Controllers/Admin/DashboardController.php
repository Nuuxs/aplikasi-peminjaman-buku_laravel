<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks     = Book::count();
        $availableStock = Book::sum('available_stock');
        $activeLoans    = Loan::whereIn('status', ['approved'])->count();
        $loansThisWeek  = Loan::where('created_at', '>=', now()->startOfWeek())->count();
        $totalMembers   = User::where('role', 'peminjam')->count();
        $newMembers     = User::where('role', 'peminjam')
                             ->where('created_at', '>=', now()->startOfMonth())
                             ->count();

        $recentLoans = Loan::with(['user', 'loanDetails.book'])
                          ->latest()
                          ->take(5)
                          ->get();

        return view('admin.dashboard', compact(
            'totalBooks',
            'availableStock',
            'activeLoans',
            'loansThisWeek',
            'totalMembers',
            'newMembers',
            'recentLoans'
        ));
    }
}
