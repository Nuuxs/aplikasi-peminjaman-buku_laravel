<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('peminjam.profile', compact('user'));
    }

    public function update(Request $request)
{
    $user = Auth::user();

    if ($request->form_type === 'password') {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        $user->save();

        return redirect()->route('peminjam.profile')
            ->with('success', 'Password berhasil diperbarui!');
    }

    $request->validate([
        'name'    => 'required|string|max:255',
        'phone'   => 'required|string|max:20',
        'address' => 'required|string|max:500',
    ]);

    $user->name    = $request->name;
    $user->phone   = $request->phone;
    $user->address = $request->address;
    $user->save();

    return redirect()->route('peminjam.profile')
        ->with('success', 'Data diri berhasil diperbarui!');
}
}
