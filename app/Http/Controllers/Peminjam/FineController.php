<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Fine;
use Illuminate\Support\Facades\Auth;

class FineController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $fines = Fine::where('user_id', $userId)
                    ->with(['loan.loanDetails.book', 'loan'])
                    ->latest()
                    ->get();

        $totalUnpaid = Fine::where('user_id', $userId)
                    ->where('status', 'unpaid')
                    ->sum('total_amount');

        $totalPaid   = Fine::where('user_id', $userId)
                    ->where('status', 'paid')
                    ->sum('total_amount');

        $totalFines  = $fines->count();
        $unpaidFines = $fines->where('status', 'unpaid')->count();

        return view('peminjam.fines.index', compact(
            'fines', 'totalUnpaid', 'totalPaid', 'totalFines', 'unpaidFines'
        ));
    }
}
