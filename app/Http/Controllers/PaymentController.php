<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // Tambahkan ini

class PaymentController extends Controller
{
    // Menampilkan halaman pembayaran
    public function show(Order $order)
    {
        // 1. Pastikan hanya pemilik order yang bisa membayar
        if (Auth::id() !== $order->user_id) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        // 2. Pastikan statusnya masih 'menunggu_pembayaran'
        if ($order->status !== 'menunggu_pembayaran') {
            return redirect()->route('profile.show')->with('info', 'Pesanan ini sudah diproses atau selesai.');
        }

        return view('payment', compact('order'));
    }

    // Memproses tombol "Saya Sudah Bayar" (Simulasi konfirmasi)
    public function confirm(Order $order)
    {
        // Validasi akses
        if (Auth::id() !== $order->user_id) {
            abort(403);
        }

        // Update status pesanan menjadi 'diproses' (atau 'selesai' jika langsung selesai)
        $order->update([
            'status' => 'diproses' // Bisa diubah menjadi 'selesai' jika mau langsung
        ]);

        return redirect()->route('profile.show')->with('success', 'Pembayaran berhasil dikonfirmasi! Pesanan sedang diproses.');
    }

    // ======================================================
    // TAMBAHAN: UPLOAD BUKTI PEMBAYARAN
    // ======================================================
    public function uploadProof(Request $request, Order $order)
    {
        // 1. Pastikan user memiliki akses ke order ini
        if (Auth::id() !== $order->user_id) {
            abort(403);
        }

        // 2. Validasi file (hanya gambar, max 2MB)
        $request->validate([
            'proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 3. Simpan file ke storage/app/public/proofs
        $path = $request->file('proof')->store('proofs', 'public');

        // 4. Update order dengan path file dan waktu upload
        $order->update([
            'payment_proof' => $path,
            'payment_proof_uploaded_at' => now(),
        ]);

        // 5. Redirect kembali dengan pesan sukses
        return redirect()->route('payment.show', $order)
                         ->with('success', 'Bukti pembayaran berhasil diupload! Tunggu verifikasi admin.');
    }
}