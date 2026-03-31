<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'peminjam')
                     ->withCount([
                         'loans',
                         'loans as active_loans_count' => fn($q) =>
                             $q->whereIn('status', ['pending', 'approved', 'overdue'])
                     ]);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('member_code', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $members        = $query->latest()->paginate(15);
        $totalMembers   = User::where('role', 'peminjam')->count();
        $activeMembers  = User::where('role', 'peminjam')->where('is_active', true)->count();
        $inactiveMembers = User::where('role', 'peminjam')->where('is_active', false)->count();
        $newThisMonth   = User::where('role', 'peminjam')
                             ->whereMonth('created_at', now()->month)
                             ->whereYear('created_at', now()->year)
                             ->count();

        return view('admin.members.index', compact(
            'members', 'totalMembers', 'activeMembers', 'inactiveMembers', 'newThisMonth'
        ));
    }

    public function show(User $user)
    {
        $user->load(['loans.loanDetails.book', 'loans.fine']);
        return view('admin.members.show', compact('user'));
    }

    public function toggle(User $user)
    {
        // Cek apakah masih ada peminjaman aktif sebelum nonaktifkan
        if ($user->is_active) {
            $activeLoans = Loan::where('user_id', $user->id)
                              ->whereIn('status', ['pending', 'approved', 'overdue'])
                              ->count();

            if ($activeLoans > 0) {
                return back()->with('error', 'Tidak dapat menonaktifkan anggota yang masih memiliki peminjaman aktif.');
            }
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', 'Anggota ' . $user->name . ' berhasil ' . $status . '.');
    }

    public function destroy(User $user)
    {
        // Cek peminjaman aktif
        $activeLoans = Loan::where('user_id', $user->id)
                          ->whereIn('status', ['pending', 'approved', 'overdue'])
                          ->count();

        if ($activeLoans > 0) {
            return back()->with('error', 'Tidak dapat menghapus anggota yang masih memiliki peminjaman aktif.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', 'Anggota ' . $name . ' berhasil dihapus.');
    }
}
