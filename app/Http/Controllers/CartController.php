<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    
    // 1. Menampilkan halaman keranjang (hanya untuk user login)
    public function index()
    {
        $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
        $subtotal = 0;

        foreach ($cartItems as $item) {
            $subtotal += $item->product->price * $item->quantity;
        }

        $shippingCost = 15000;
        $grandTotal = $subtotal + $shippingCost;

        return view('cart', compact('cartItems', 'subtotal', 'shippingCost', 'grandTotal'));
    }

    // 2. Menambahkan produk (hanya user login)
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

    // Cek stok
    if ($product->isOutOfStock()) {
        return redirect()->back()->with('error', 'Maaf, produk "' . $product->name . '" sedang habis.');
    }

    // Cek apakah stok mencukupi jika sudah ada di keranjang
    $existingCart = Cart::where('user_id', Auth::id())
                        ->where('product_id', $id)
                        ->first();
    $quantity = $request->quantity ?? 1;

    if ($existingCart) {
        $totalRequested = $existingCart->quantity + $quantity;
        if ($totalRequested > $product->stock) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi. Sisa stok: ' . $product->stock);
        }
        $existingCart->quantity = $totalRequested;
        $existingCart->save();
    } else {
        if ($quantity > $product->stock) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi. Sisa stok: ' . $product->stock);
        }
        Cart::create([
            'user_id' => Auth::id(),
            'product_id' => $id,
            'quantity' => $quantity,
        ]);
    }

    return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    // 3. Mengupdate jumlah barang (Logika + dan -)
    public function update(Request $request, $id)
    {
        $cartItem = Cart::where('user_id', Auth::id())->where('product_id', $id)->first();

        if ($cartItem) {
            $newQuantity = $request->quantity;

            // Jika quantity kurang dari 1, hapus item dari keranjang
            if ($newQuantity < 1) {
                $cartItem->delete();
                return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
            }

            $cartItem->quantity = $newQuantity;
            $cartItem->save();
        }

        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil diperbarui!');
    }

    // 4. Menghapus produk dari keranjang
    public function remove($id)
    {
        Cart::where('user_id', Auth::id())->where('product_id', $id)->delete();

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }

    // 5. Proses Checkout (hanya user login) – DENGAN FITUR NOMOR TELEPON
    public function checkout(Request $request)
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong.');
        }

        // Validasi alamat DAN nomor telepon
        $request->validate([
            'address' => 'required|string|min:10',
            'phone'   => 'required|string|min:10|max:15',
        ]);

        return DB::transaction(function () use ($cartItems, $request) {
            $user = Auth::user();
            $subtotal = 0;
            $orderItemsData = [];

            foreach ($cartItems as $item) {
                $product = $item->product;

                if ($product->stock < $item->quantity) {
                    throw new \Exception("Stok produk {$product->name} tidak mencukupi.");
                }

                $totalPrice = $product->price * $item->quantity;
                $subtotal += $totalPrice;

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $item->quantity,
                    'price' => $product->price,
                    'subtotal' => $totalPrice,
                ];
            }

            $shippingCost = 15000;
            $discount = 10000;
            $grandTotal = $subtotal + $shippingCost - $discount;

            // Buat Order dengan alamat DAN nomor telepon
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => '#BGP-' . date('Ymd') . '-' . Str::upper(Str::random(4)),
                'order_date' => now(),
                'total' => $grandTotal,
                'status' => 'menunggu_pembayaran',
                'shipping_address' => $request->address,
                'phone' => $request->phone, // Simpan nomor telepon
            ]);

            foreach ($orderItemsData as $itemData) {
                OrderItem::create(array_merge($itemData, ['order_id' => $order->id]));
                $product = Product::find($itemData['product_id']);
                $product->decrement('stock', $itemData['quantity']);
            }

            // Hapus semua cart user setelah checkout
            Cart::where('user_id', Auth::id())->delete();

            // Simpan alamat dan nomor telepon ke tabel user jika berbeda (opsional)
            if ($request->address != $user->address) {
                $user->update(['address' => $request->address]);
            }
            if ($request->phone != $user->phone) {
                $user->update(['phone' => $request->phone]);
            }

        return redirect()->route('payment.show', $order);
            if ($product->stock < $item->quantity) {
                throw new \Exception("Stok produk {$product->name} tidak mencukupi.");
            }
        });
    }
}