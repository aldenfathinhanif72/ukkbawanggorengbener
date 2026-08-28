@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 bg-gray-50 min-h-screen">
    
    <!-- Header Halaman -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-purple-700">Keranjang Belanja</h1>
        <p class="text-gray-500 mt-1">Periksa kembali pesanan Anda sebelum melanjutkan ke pembayaran.</p>
    </div>

    @if($cartItems->isEmpty() && !isset($showLoginModal))
        <!-- Keranjang Kosong (User Login) -->
        <div class="text-center py-12 bg-white rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-xl text-gray-500">Keranjang Anda masih kosong.</h3>
            <a href="{{ route('catalog') }}" class="mt-4 inline-block bg-purple-700 text-white px-6 py-2 rounded-lg hover:bg-purple-800">Mulai Belanja</a>
        </div>
    @elseif(!isset($showLoginModal))
        <!-- Keranjang Berisi -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- KIRI: Daftar Item & Tombol Tambah Produk -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($cartItems as $item)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex gap-4 items-center relative">
                    <!-- Gambar -->
                    <img src="{{ asset('storage/' . $item->product->image) ?? 'https://via.placeholder.com/100' }}" alt="{{ $item->product->name }}" class="w-24 h-24 rounded-lg object-cover bg-gray-100">
                    
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-semibold text-gray-800">{{ $item->product->name }}</h3>
                                <p class="text-sm text-gray-500">Varian: {{ $item->product->variant ?? '-' }}</p>
                            </div>
                            <!-- Tombol Hapus -->
                            <form action="{{ route('cart.remove', $item->product_id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-500 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>

                        <div class="mt-2 flex justify-between items-end">
                            <!-- Form Update Quantity (+ dan -) -->
                            <form action="{{ route('cart.update', $item->product_id) }}" method="POST" class="flex items-center">
                                @csrf @method('PATCH')
                                <div class="flex items-center border border-gray-200 rounded-lg px-2 py-1">
                                    <!-- Tombol Minus -->
                                    <button type="button" onclick="this.parentNode.querySelector('input[type=number]').stepDown(); this.closest('form').submit();" class="text-gray-500 px-2 hover:text-purple-700 font-bold">-</button>
                                    
                                    <!-- Input Angka -->
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="w-10 text-center font-medium text-sm focus:outline-none bg-transparent" onchange="this.closest('form').submit();">
                                    
                                    <!-- Tombol Plus (Menambah produk) -->
                                    <button type="button" onclick="this.parentNode.querySelector('input[type=number]').stepUp(); this.closest('form').submit();" class="text-gray-500 px-2 hover:text-purple-700 font-bold">+</button>
                                </div>
                            </form>
                            
                            <div class="text-right">
                                <p class="text-lg font-bold text-purple-700">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

                <!-- Tombol untuk Menambah Produk Baru ke Keranjang -->
                <div class="mt-4 border-t pt-4 flex justify-center">
                    <a href="{{ route('catalog') }}" class="flex items-center gap-2 text-purple-700 hover:text-purple-900 font-medium transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Produk Lainnya
                    </a>
                </div>
            </div>

            <!-- KANAN: Ringkasan Belanja -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-6">
                    <h3 class="text-lg font-bold text-gray-800 border-b pb-4">Ringkasan Belanja</h3>
                    
                    <div class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Total Harga ({{ $cartItems->count() }} Barang)</span>
                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Biaya Pengiriman</span>
                            <span>Rp {{ number_format($shippingCost, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="border-t mt-4 pt-4 flex justify-between items-center text-lg font-bold">
                        <span>Total</span>
                        <span class="text-purple-700 text-2xl">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                    </div>

                    <!-- FORM CHECKOUT (DENGAN INPUT ALAMAT & TELEPON) -->
                    <form action="{{ route('checkout') }}" method="POST">
                        @csrf

                        <!-- Input Alamat -->
                        <div class="mt-4">
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Pengiriman</label>
                            <textarea name="address" id="address" rows="3" 
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500 outline-none"
                                      placeholder="Masukkan alamat lengkap rumah Anda" required>{{ old('address', Auth::user()->address ?? '') }}</textarea>
                            @error('address')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- TAMBAHAN: Input Nomor Telepon -->
                        <div class="mt-4">
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                            <input type="text" name="phone" id="phone" 
                                   value="{{ old('phone', Auth::user()->phone ?? '') }}"
                                   placeholder="Contoh: 081234567890"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500 outline-none" required>
                            @error('phone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tombol Lanjutkan -->
                        <button type="submit" class="w-full mt-6 bg-purple-700 hover:bg-purple-800 text-white font-semibold py-3 rounded-lg transition flex justify-center items-center gap-2">
                            Lanjutkan ke Pembayaran
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Modal Notifikasi untuk Guest (Belum Login) -->
@if(isset($showLoginModal) && $showLoginModal)
<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full relative">
        <div class="flex justify-center mb-4">
            <div class="bg-purple-100 p-4 rounded-full">
                <svg class="w-12 h-12 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
        </div>
        <h2 class="text-2xl font-bold text-center text-gray-900">Belum Login</h2>
        <p class="text-gray-500 text-center mt-2 mb-6">Silakan masuk terlebih dahulu untuk melihat dan mengelola keranjang belanja Anda.</p>
        <div class="flex flex-col gap-3">
            <a href="{{ route('login') }}" class="block w-full bg-purple-700 hover:bg-purple-800 text-white text-center font-semibold py-3 rounded-lg">Masuk Sekarang</a>
            <a href="{{ route('register') }}" class="block w-full bg-white border border-gray-300 text-gray-700 text-center font-medium py-3 rounded-lg hover:bg-gray-50">Daftar Akun</a>
            <a href="{{ route('catalog') }}" class="block w-full text-center text-sm text-purple-600 hover:text-purple-800 mt-2">&#8592; Kembali Berbelanja</a>
        </div>
    </div>
</div>
@endif

@endsection 