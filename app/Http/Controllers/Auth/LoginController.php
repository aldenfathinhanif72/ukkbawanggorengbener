<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Order; // Tambahkan import ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Coba login menggunakan email dan password
        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();

            // CEK APAKAH ADA PESANAN YANG BELUM DIBAYAR (FITUR LANJUTKAN PEMBAYARAN)
            $pendingOrder = Order::where('user_id', Auth::id())
                                 ->where('status', 'menunggu_pembayaran')
                                 ->where('created_at', '>', now()->subMinutes(15)) // Masih dalam batas 15 menit
                                 ->latest()
                                 ->first();

            if ($pendingOrder) {
                return redirect()->route('payment.show', $pendingOrder);
            }

            // Jika tidak ada pesanan pending, redirect berdasarkan role
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended(route('home'));
        }

        // Jika gagal
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}