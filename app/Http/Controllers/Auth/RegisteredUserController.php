<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Generate kode anggota otomatis
        $lastMember = User::where('role', 'peminjam')
                        ->whereNotNull('member_code')
                        ->orderByDesc('id')
                        ->first();

        $nextNumber = 1;
        if ($lastMember && $lastMember->member_code) {
            // Ambil angka dari kode terakhir misal MBR001 → 1
            $lastNumber = (int) filter_var($lastMember->member_code, FILTER_SANITIZE_NUMBER_INT);
            $nextNumber = $lastNumber + 1;
        }

        $memberCode = 'MBR' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $user = User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'role'        => 'peminjam',
            'member_code' => $memberCode,
            'is_active'   => true,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('peminjam.dashboard', absolute: false));
    }
}
