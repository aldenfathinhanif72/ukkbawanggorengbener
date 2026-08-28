@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if(Auth::check() && isset($pendingOrder) && $pendingOrder)
    <div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded mb-6 flex justify-between items-center">
        <span>
            <strong>Pembayaran Belum Selesai!</strong> Anda memiliki pesanan {{ $pendingOrder->order_number }} dengan total Rp {{ number_format($pendingOrder->total, 0, ',', '.') }}.
        </span>
        <div class="flex gap-2">
            <a href="{{ route('payment.show', $pendingOrder) }}" class="bg-purple-700 text-white px-4 py-1.5 rounded text-sm">Bayar Sekarang</a>
            <form action="{{ route('payment.cancel', $pendingOrder) }}" method="POST">
                @csrf
                <button type="submit" class="text-red-600 text-sm hover:underline">Batalkan</button>
            </form>
        </div>
    </div>
@endif
    <!-- HERO SECTION (Teks Kiri - Gambar Kanan) -->
    <div class="bg-gray-50 rounded-3xl p-6 md:p-10 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
        
        <!-- KOLOM KIRI: Teks & Tombol -->
        <div class="space-y-6">
            
            <!-- Judul -->
            <h1 class="text-4xl md:text-5xl font-bold leading-tight text-gray-900">
                <span class="text-purple-700">Bawang Goreng Premium</span><br>Renyah Setiap Saat
            </h1>
            
            <!-- Deskripsi -->
            <p class="text-gray-600 text-base md:text-lg max-w-lg">
                Dibuat dari bawang merah pilihan berkualitas tinggi, digoreng dengan suhu yang tepat untuk menghasilkan tekstur renyah sempurna dan aroma yang menggugah selera. Pelengkap wajib untuk setiap hidangan istimewa Anda.
            </p>
            
            <!-- Tombol Aksi -->
            <div class="flex flex-wrap gap-4 pt-2">
                <a href="{{ route('catalog') }}" class="bg-purple-700 hover:bg-purple-800 text-white font-semibold py-3 px-6 rounded-lg flex items-center gap-2 transition">
                    Beli Sekarang
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <a href="{{ route('catalog') }}" class="bg-white border border-purple-700 text-purple-700 font-semibold py-3 px-6 rounded-lg hover:bg-purple-50 transition">
                    Lihat Katalog
                </a>
            </div>
        </div>

        <!-- KOLOM KANAN: Gambar -->
        <div class="relative flex justify-center md:justify-end">
            <img src="{{ asset('images/foto1.jpg') }}" 
                 alt="Bawang Goreng Premium" 
                 class="w-full max-w-md md:max-w-full h-auto rounded-2xl object-cover shadow-sm">
        </div>
    </div>

    <!-- PILIHAN TERBAIK KAMI (List Produk) -->
    <div class="mt-16">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Pilihan Terbaik Kami</h2>
            <p class="text-gray-600 text-sm md:text-base">
                Berbagai ukuran kemasan untuk memenuhi kebutuhan dapur Anda. Selalu renyah, selalu nikmat.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($products as $product)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:shadow-lg transition">
                <div class="bg-gray-50 rounded-lg h-48 flex items-center justify-center mb-4 overflow-hidden">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                    @else
                        <span class="text-gray-400">Gambar</span>
                    @endif
                </div>
                <div class="p-2">
                    <h3 class="font-bold text-gray-800 text-lg">{{ $product->name }}</h3>
                    <p class="text-gray-500 text-sm mt-1">Stok: {{ $product->stock }}</p>
                    <div class="mt-3 flex justify-between items-center">
                        <p class="text-purple-700 font-bold text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <a href="{{ route('catalog') }}" class="bg-purple-100 text-purple-700 rounded-full p-2 hover:bg-purple-200 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection