@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Header & Search Form -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Pesanan</h1>

        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
            <input type="text" name="search" placeholder="Cari ID atau nama pelanggan..." 
                   value="{{ request('search') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500 outline-none w-full sm:w-64">
            <button type="submit" class="bg-purple-700 hover:bg-purple-800 text-white px-4 py-2 rounded-lg transition">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('admin.orders.index') }}" class="text-purple-700 hover:underline text-sm whitespace-nowrap">Reset</a>
            @endif
        </form>
    </div>

    <!-- Notifikasi Sukses -->
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabel Pesanan -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Pesanan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bukti Pembayaran</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat Pengiriman</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($orders as $order)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $order->order_number }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        {{ $order->user->name }}<br>
                        <span class="text-xs text-gray-500">{{ $order->user->email }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900 font-medium">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    
                    <!-- Dropdown Status -->
                    <td class="px-6 py-4 text-sm">
                        <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PUT')
                            
                            <select name="status" onchange="this.form.submit()" 
                                class="block w-full pl-3 pr-10 py-1 text-sm border-gray-300 focus:outline-none focus:ring-purple-500 focus:border-purple-500 rounded-md">
                                <option value="menunggu_pembayaran" {{ $order->status == 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                                <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="dikirim" {{ $order->status == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                                <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </form>
                    </td>

                    <!-- TAMBAHAN: Kolom Bukti Pembayaran -->
                    <td class="px-6 py-4 text-sm">
                        @if($order->payment_proof)
                            <img src="{{ asset('storage/' . $order->payment_proof) }}" class="h-10 w-10 object-cover rounded cursor-pointer" onclick="window.open(this.src)">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                Lihat Bukti
                            </a>    
                            
                            <!-- Atau jika ingin menampilkan thumbnail gambar kecil, gunakan ini: -->
                            <!-- <img src="{{ asset('storage/' . $order->payment_proof) }}" class="h-10 w-10 object-cover rounded cursor-pointer" onclick="window.open(this.src)"> -->
                        @else
                            <span class="text-gray-400 text-xs">Belum ada</span>
                        @endif
                    </td>

                    <!-- Kolom Alamat -->
                    <td class="px-6 py-4 text-sm text-gray-900 max-w-xs truncate" title="{{ $order->shipping_address ?? '-' }}">
                        {{ $order->shipping_address ?? '-' }}
                    </td>
                    
                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('admin.orders.edit', $order->id) }}" class="text-purple-700 hover:underline">Edit</a>
                    </td>
                </tr>
                @empty
                <!-- Jika tidak ada data -->
                <tr>
                    <!-- Update colspan menjadi 7 karena ada 7 kolom -->
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                        Tidak ada data pesanan yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Links -->
    <div class="mt-4">
        {{ $orders->appends(request()->query())->links() }}
    </div>
</div>
@endsection