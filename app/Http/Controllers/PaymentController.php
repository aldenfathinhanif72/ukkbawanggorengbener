<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    // Membatalkan pesanan yang sudah melewati batas waktu (dipanggil oleh scheduler/cron)
    public function cancelExpiredOrders()
    {
    // Validasi akses
    if (Auth::id() !== $order->user_id && !Auth::user()->isAdmin()) {
        abort(403);
    }

    // Hanya bisa membatalkan jika masih menunggu pembayaran
    if ($order->status !== 'menunggu_pembayaran') {
        return redirect()->back()->with('error', 'Pesanan ini tidak bisa dibatalkan.');
    }

    // Kembalikan stok
    $this->restoreStock($order);

    // Ubah status menjadi 'dibatalkan'
    $order->update(['status' => 'dibatalkan']);

    return redirect()->route('profile.show')
                     ->with('success', 'Pesanan berhasil dibatalkan. Stok produk telah dikembalikan.');

        $expiredOrders = Order::where('status', 'menunggu_pembayaran')
                              ->where('created_at', '<=', now()->subMinutes(15))
                              ->get();

        foreach ($expiredOrders as $order) {
            $order->update(['status' => 'dibatalkan']);
        }

        return response()->json(['message' => count($expiredOrders) . ' pesanan dibatalkan']);
    }

    // Menampilkan halaman pembayaran
    public function show(Order $order)
    {
        // Pastikan hanya pemilik order yang bisa membayar
        if (Auth::id() !== $order->user_id) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        // Pastikan statusnya masih menunggu pembayaran
        if ($order->status !== 'menunggu_pembayaran') {
            return redirect()->route('profile.show')
                             ->with('info', 'Pesanan ini sudah diproses, dibatalkan, atau selesai.');
        }

        // Cek apakah sudah melewati deadline (15 menit)
        if ($order->created_at->addMinutes(15)->isPast()) {
            $order->update(['status' => 'dibatalkan']);
            return redirect()->route('profile.show')
                             ->with('error', 'Pesanan dibatalkan karena waktu pembayaran habis.');
        }

        // Hitung sisa waktu
        $deadline = $order->created_at->addMinutes(15);
        $remainingSeconds = max(0, (int) now()->diffInSeconds($deadline, false));

        return view('payment', compact('order', 'deadline', 'remainingSeconds'));
    }

    // Memproses tombol "Saya Sudah Bayar"
    public function confirm(Order $order)
    {
        // Pastikan hanya pemilik order yang bisa konfirmasi
        if (Auth::id() !== $order->user_id) {
            abort(403);
        }

        // Pastikan statusnya masih menunggu pembayaran
        if ($order->status !== 'menunggu_pembayaran') {
            return redirect()->route('profile.show')
                             ->with('error', 'Pesanan ini tidak dapat dikonfirmasi.');
        }

        // Cek apakah sudah melewati deadline (15 menit)
        if ($order->created_at->addMinutes(15)->isPast()) {
            $order->update(['status' => 'dibatalkan']);
            return redirect()->route('profile.show')
                             ->with('error', 'Pesanan dibatalkan karena waktu pembayaran habis.');
        }

        // Cek apakah bukti pembayaran sudah diupload
        if (!$order->payment_proof) {
            return redirect()->route('payment.show', $order)
                             ->with('error', 'Anda belum mengupload bukti pembayaran.');
        }

        // Update status pesanan menjadi 'diproses'
        $order->update(['status' => 'diproses']);

        return redirect()->route('profile.show')
                         ->with('success', 'Pembayaran berhasil dikonfirmasi! Pesanan sedang diproses.');
    }

private function restoreStock(Order $order)
{
    foreach ($order->items as $item) {
        $item->product->increment('stock', $item->quantity);
    }
}
    // Upload bukti pembayaran
    public function uploadProof(Request $request, Order $order)
    {
        // Pastikan hanya pemilik order yang bisa upload
        if (Auth::id() !== $order->user_id) {
            abort(403);
        }

        // Validasi file (hanya gambar, max 2MB)
        $request->validate([
            'proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Simpan file ke storage/app/public/proofs
        $path = $request->file('proof')->store('proofs', 'public');

        // Update order dengan path file dan waktu upload
        $order->update([
            'payment_proof' => $path,
            'payment_proof_uploaded_at' => now(),
        ]);

        // Redirect kembali dengan pesan sukses
        return redirect()->route('payment.show', $order)
                         ->with('success', 'Bukti pembayaran berhasil diupload! Tunggu verifikasi admin.');
    }

    // Batalkan pesanan (karena waktu habis atau alasan lain)
    public function cancel(Order $order)
    {
    // Validasi akses
    if (Auth::id() !== $order->user_id) {
        abort(403);
    }

    // Jika status bukan menunggu pembayaran
    if ($order->status !== 'menunggu_pembayaran') {
        return redirect()->route('profile.show')->with('info', 'Pesanan ini sudah diproses, dibatalkan, atau selesai.');
    }

    // Cek deadline (15 menit)
    if ($order->created_at->addMinutes(15)->isPast()) {
        // Kembalikan stok
        $this->restoreStock($order);

        // Batalkan pesanan
        $order->update(['status' => 'dibatalkan']);

        return redirect()->route('profile.show')
                         ->with('error', 'Pesanan dibatalkan karena waktu pembayaran habis. Stok telah dikembalikan.');
    }

    // Hitung sisa waktu
    $deadline = $order->created_at->addMinutes(15);
    $remainingSeconds = max(0, (int) now()->diffInSeconds($deadline, false));

    return view('payment', compact('order', 'deadline', 'remainingSeconds'));

            $expiredOrders = Order::where('status', 'menunggu_pembayaran')
                          ->where('created_at', '<=', now()->subMinutes(15))
                          ->get();

    foreach ($expiredOrders as $order) {
        // Kembalikan stok
        $this->restoreStock($order);

        // Ubah status
        $order->update(['status' => 'dibatalkan']);
    }
    if (Auth::id() !== $order->user_id) {
        abort(403);
    }

    if ($order->status !== 'menunggu_pembayaran') {
        return redirect()->route('profile.show')->with('error', 'Pesanan ini tidak bisa dibatalkan.');
    }

    // Kembalikan stok produk
    foreach ($order->items as $item) {
        $item->product->increment('stock', $item->quantity);
    }

    $order->update(['status' => 'dibatalkan']);

    return redirect()->route('profile.show')
                     ->with('success', 'Pesanan berhasil dibatalkan. Stok produk telah dikembalikan.');

    return response()->json(['message' => count($expiredOrders) . ' pesanan dibatalkan']);

        // Pastikan hanya pemilik order yang bisa membatalkan
        if (Auth::id() !== $order->user_id) {
            abort(403);
        }

        // Hanya bisa batalkan jika masih menunggu pembayaran
        if ($order->status !== 'menunggu_pembayaran') {
            return redirect()->route('profile.show')
                             ->with('error', 'Pesanan ini tidak bisa dibatalkan.');
        }

        // Ubah status menjadi 'dibatalkan'
        $order->update(['status' => 'dibatalkan']);

        return redirect()->route('profile.show')
                         ->with('error', 'Pembayaran dibatalkan. Silakan buat pesanan baru jika masih ingin membeli.');
    }
}