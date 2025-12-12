<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

public function register(Request $request)
{
    // Validasi input
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:6|confirmed',
        'role' => 'required|in:mitra,customer',
        'phone' => 'required|min:11',
        'address' => 'nullable|string|max:255',
        'business_name' => 'nullable|string|max:255',
    ]);

    // Tentukan status awal
    $status = $request->role === 'mitra' ? 'pending' : 'active';

    // Simpan user baru
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
        'phone' => $request->phone,
        'address' => $request->address,
        'business_name' => $request->business_name,
        'status' => $status,
    ]);

    // Jika pelanggan → langsung login
    if ($user->role === 'customer') {
        Auth::login($user);
        return redirect()
            ->route('customer.dashboard')
            ->with('success', 'Selamat datang di Cleanify!');
    }

    // Jika mitra → jangan login, arahkan ke login
    return redirect()
        ->route('login')
        ->with('success', 'Akun anda sedang diverifikasi oleh tim.');
}

}
