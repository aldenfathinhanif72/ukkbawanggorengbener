<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // 1. Index dengan fitur Search & Pagination
    public function index(Request $request)
    {
        $query = Order::with('user', 'items.product')->orderBy('created_at', 'desc');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    // 2. Create
    public function create()
    {
        return view('admin.orders.create');
    }

    // 3. Store
    public function store(Request $request)
    {
        return redirect()->route('admin.orders.index');
    }

    // 4. Show
    public function show(Order $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    // 5. Edit (Halaman form untuk mengedit status & alamat)
    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    // 6. Update (SEKARANG BISA MENGUBAH STATUS DAN ALAMAT)
    public function update(Request $request, Order $order)
    {
        // Validasi input
        $request->validate([
            'status' => 'required|in:menunggu_pembayaran,diproses,dikirim,selesai',
            'shipping_address' => 'nullable|string|min:5', // Validasi alamat
        ]);

        // Update status dan alamat
        $order->update([
            'status' => $request->status,
            'shipping_address' => $request->shipping_address, // Simpan alamat baru
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Status & Alamat pesanan berhasil diperbarui!');
    }

    // 7. Destroy
    public function destroy(Order $order)
    {
        return redirect()->route('admin.orders.index');
    }
}