<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Menampilkan Halaman Profil & Riwayat Pesanan
    public function show()
    {
        $user = Auth::user();
        
        // Ambil semua pesanan user beserta item produknya, diurutkan dari terbaru
        $orders = Order::where('user_id', $user->id)
                    ->with('items.product')
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('profile.show', compact('user', 'orders'));
    }

    // Menampilkan Halaman Edit Profil
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    // Memproses Update Profil (SATU METHOD SAJA)
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'address' => 'nullable|string|min:5',
            'phone'   => 'nullable|string|min:10|max:15',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'phone'   => $request->phone,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui!');
    }   
}