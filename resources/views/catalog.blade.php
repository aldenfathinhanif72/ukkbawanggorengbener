@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Katalog Produk</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($products as $product)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
            <div class="h-56 bg-gray-200 relative">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                @else
                    <div class="flex items-center justify-center h-full text-gray-400">No Image</div>
                @endif
                @if($product->sold > 500)
                    <span class="absolute top-2 right-2 bg-purple-700 text-white text-xs px-2 py-1 rounded">Terlaris</span>
                @endif
            </div>
            <div class="p-4">
                <h3 class="font-semibold text-lg">{{ $product->name }}</h3>
                <p class="text-gray-600 mt-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <p class="text-sm text-gray-500 mt-1">Stok: {{ $product->stock }}</p>
                
                <!-- PERBAIKAN: FORM TAMBAH KE KERANJANG -->
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <!-- Anda bisa menambahkan input jumlah (quantity) jika ingin dinamis, default 1 -->
                    <input type="hidden" name="quantity" value="1">
                    
                    <button type="submit" class="mt-3 w-full bg-purple-700 text-white py-2 rounded hover:bg-purple-800 transition duration-200">
                        Tambah ke Keranjang
                    </button>
                </form>
                <!-- END PERBAIKAN -->
                
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection