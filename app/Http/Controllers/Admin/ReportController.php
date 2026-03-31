<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Default filter bulan ini
        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::now()->endOfMonth();

        // Stats periode
        $totalLoans    = Loan::whereBetween('created_at', [$startDate, $endDate])->count();
        $approvedLoans = Loan::whereBetween('created_at', [$startDate, $endDate])
                            ->whereIn('status', ['approved', 'returned', 'overdue'])->count();
        $returnedLoans = Loan::whereBetween('created_at', [$startDate, $endDate])
                            ->where('status', 'returned')->count();
        $overdueLoans  = Loan::whereBetween('created_at', [$startDate, $endDate])
                            ->whereIn('status', ['overdue'])->count();

        $totalFineAmount = Fine::whereBetween('created_at', [$startDate, $endDate])
                              ->sum('total_amount');
        $paidFineAmount  = Fine::whereBetween('created_at', [$startDate, $endDate])
                              ->where('status', 'paid')->sum('total_amount');
        $newMembers      = User::where('role', 'peminjam')
                              ->whereBetween('created_at', [$startDate, $endDate])->count();

        // Peminjaman terbaru di periode
        $recentLoans = Loan::with(['user', 'loanDetails.book'])
                          ->whereBetween('created_at', [$startDate, $endDate])
                          ->latest()->take(10)->get();

        // Buku paling banyak dipinjam
        $popularBooks = Book::withCount(['loanDetails as borrow_count' => function ($q) use ($startDate, $endDate) {
                            $q->whereHas('loan', fn($l) => $l->whereBetween('created_at', [$startDate, $endDate]));
                        }])
                        ->orderByDesc('borrow_count')
                        ->take(5)->get();

        // Anggota paling aktif
        $activeMembers = User::where('role', 'peminjam')
                            ->withCount(['loans as loan_count' => function ($q) use ($startDate, $endDate) {
                                $q->whereBetween('created_at', [$startDate, $endDate]);
                            }])
                            ->orderByDesc('loan_count')
                            ->take(5)->get();

        // Denda per bulan (6 bulan terakhir untuk chart)
        $fineMonthly = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $fineMonthly[] = [
                'label'  => $month->translatedFormat('M Y'),
                'amount' => Fine::whereYear('created_at', $month->year)
                               ->whereMonth('created_at', $month->month)
                               ->sum('total_amount'),
            ];
        }

        // Peminjaman per bulan (6 bulan terakhir)
        $loanMonthly = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $loanMonthly[] = [
                'label' => $month->translatedFormat('M Y'),
                'count' => Loan::whereYear('created_at', $month->year)
                              ->whereMonth('created_at', $month->month)
                              ->count(),
            ];
        }

        return view('admin.reports.index', compact(
            'startDate', 'endDate',
            'totalLoans', 'approvedLoans', 'returnedLoans', 'overdueLoans',
            'totalFineAmount', 'paidFineAmount', 'newMembers',
            'recentLoans', 'popularBooks', 'activeMembers',
            'fineMonthly', 'loanMonthly'
        ));
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::now()->endOfMonth();

        $loans = Loan::with(['user', 'loanDetails.book', 'fine'])
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->latest()->get();

        $fines = Fine::with(['user', 'loan'])
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->get();

        $stats = [
            'total_loans'    => $loans->count(),
            'returned'       => $loans->where('status', 'returned')->count(),
            'overdue'        => $loans->whereIn('status', ['overdue'])->count(),
            'pending'        => $loans->where('status', 'pending')->count(),
            'total_fines'    => $fines->sum('total_amount'),
            'paid_fines'     => $fines->where('status', 'paid')->sum('total_amount'),
            'unpaid_fines'   => $fines->where('status', 'unpaid')->sum('total_amount'),
            'new_members'    => User::where('role', 'peminjam')
                                    ->whereBetween('created_at', [$startDate, $endDate])->count(),
        ];

        $popularBooks = Book::withCount(['loanDetails as borrow_count' => function ($q) use ($startDate, $endDate) {
                            $q->whereHas('loan', fn($l) => $l->whereBetween('created_at', [$startDate, $endDate]));
                        }])
                        ->orderByDesc('borrow_count')
                        ->take(10)->get();

        $pdf = Pdf::loadView('admin.reports.pdf', compact(
            'startDate', 'endDate', 'loans', 'fines', 'stats', 'popularBooks'
        ))->setPaper('a4', 'portrait');

        $filename = 'Laporan-LokaBuku-' . $startDate->format('d-m-Y') . '-sd-' . $endDate->format('d-m-Y') . '.pdf';

        return $pdf->download($filename);
    }
}
