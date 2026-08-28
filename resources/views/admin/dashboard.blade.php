@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Ringkasan Hari Ini</h1>
        <span class="text-sm text-gray-500">{{ now()->format('d F Y') }}</span>
    </div>

    <!-- Alert Stok Habis (TARUH DI SINI) -->
    @if(isset($outOfStockCount) && $outOfStockCount > 0)
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 flex justify-between items-center">
            <span>
                <strong>Peringatan:</strong> Ada {{ $outOfStockCount }} produk yang stoknya habis.
            </span>
            <a href="{{ route('admin.products.index') }}" class="underline font-semibold">Kelola Produk</a>
        </div>
    @endif

    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Penjualan -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <div class="flex items-center">
                <div class="bg-purple-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Penjualan (Bulan Ini)</p>
                    <p class="text-xl font-semibold">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
                    <span class="text-xs text-green-600">+15% vs bulan lalu</span>
                </div>
            </div>
        </div>

        <!-- Pesanan Baru -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <div class="flex items-center">
                <div class="bg-purple-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Pesanan Baru</p>
                    <p class="text-xl font-semibold">{{ $newOrders }}</p>
                </div>
            </div>
        </div>

        <!-- Stok Kritis -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <div class="flex items-center">
                <div class="bg-red-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-red-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Sisa Stok Kritis</p>
                    <p class="text-xl font-semibold">{{ $criticalStock }} item</p>
                    <a href="{{ route('admin.products.index') }}" class="text-xs text-purple-700 underline">Lihat detail stok</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Pesanan Terbaru -->
    <div class="mt-10 bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-purple-700 text-sm hover:underline">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Pesanan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Telepon</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bukti Pembayaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentOrders as $order)
                    <tr>
                        <td class="px-4 py-3 text-sm">{{ $order->order_number }}</td>
                        <td class="px-4 py-3 text-sm">{{ $order->user->name }}</td>
                        <td class="px-4 py-3 text-sm">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sm">{{ $order->phone ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm">
                            @php
                                $statusClass = match($order->status) {
                                    'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-800',
                                    'diproses' => 'bg-blue-100 text-blue-800',
                                    'dikirim' => 'bg-green-100 text-green-800',
                                    'selesai' => 'bg-gray-100 text-gray-800',
                                    default => 'bg-gray-100 text-gray-800',
                                }
                            @endphp
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            @if($order->payment_proof)
                                <a href="{{ Storage::disk('public')->url($order->payment_proof) }}" target="_blank" class="text-purple-700 hover:underline">
                                    Lihat Bukti
                                </a>
                            @else
                                <span class="text-gray-400">Belum ada</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada pesanan terbaru.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection