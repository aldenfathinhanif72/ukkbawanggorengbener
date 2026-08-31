@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 bg-gray-50 min-h-screen">
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- KIRI: Kartu Profil -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
                <!-- Foto Profil (Placeholder) -->
                <div class="w-24 h-24 mx-auto bg-purple-100 rounded-full flex items-center justify-center text-purple-700 text-3xl font-bold mb-4">
                    {{ substr($user->name, 0, 1) }}
                </div>
                
                <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-gray-500 text-sm">{{ $user->email }}</p>
                
                <p class="text-xs text-gray-400 mt-3">Bergabung {{ $user->joined_at ? \Carbon\Carbon::parse($user->joined_at)->format('Y') : '2023' }}</p>
                
                <div class="mt-6 border-t pt-6">
                    <a href="{{ route('profile.edit') }}" class="w-full block bg-purple-100 hover:bg-purple-200 text-purple-700 font-medium py-2.5 rounded-lg transition duration-200">
                        Edit Profil
                    </a>
                </div>
            </div>
        </div>

        <!-- KANAN: Riwayat Pesanan -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Riwayat Pesanan</h3>
                
                @if($orders->isEmpty())
                    <div class="text-center py-8 text-gray-500">
                        <p>Anda belum memiliki pesanan.</p>
                        <a href="{{ route('catalog') }}" class="text-purple-700 hover:underline mt-2 inline-block">Mulai Belanja</a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID Pesanan</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($orders as $order)
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $order->order_number }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-500">{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        @php
                                            $statusClass = match($order->status) {
                                                'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-800',
                                                'diproses' => 'bg-blue-100 text-blue-800',
                                                'dikirim' => 'bg-green-100 text-green-800',
                                                'selesai' => 'bg-gray-100 text-gray-800',
                                                'dibatalkan' => 'bg-red-100 text-red-800',
                                                default => 'bg-gray-100 text-gray-800',
                                            }
                                        @endphp
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </td>
                                    <!-- Kolom Aksi -->
                                    <td class="px-4 py-3 text-sm">
                                        @if($order->status === 'menunggu_pembayaran')
                                            @if($order->created_at->addMinutes(15)->isFuture())
                                                <div class="flex gap-2">
                                                    <a href="{{ route('payment.show', $order) }}" 
                                                       class="inline-block bg-purple-700 hover:bg-purple-800 text-white font-medium py-1.5 px-3 rounded-lg text-xs transition">
                                                        Bayar Sekarang
                                                    </a>
                                                    <form action="{{ route('payment.cancel', $order) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="inline-block bg-red-50 hover:bg-red-100 text-red-600 font-medium py-1.5 px-3 rounded-lg text-xs transition">
                                                            Batalkan
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-xs text-red-500">Pesanan dibatalkan (waktu habis)</span>
                                            @endif
                                        @elseif($order->status === 'diproses')
                                            <span class="text-xs text-gray-500">Sedang diproses</span>
                                        @elseif($order->status === 'dikirim')
                                            <span class="text-xs text-gray-500">Sedang dikirim</span>
                                        @elseif($order->status === 'selesai')
                                            <span class="text-xs text-gray-500">Selesai</span>
                                        @elseif($order->status === 'dibatalkan')
                                            <span class="text-xs text-red-500">Dibatalkan</span>
                                            <a href="{{ route('catalog') }}" class="text-purple-700 hover:underline text-xs ml-2">Buat Pesanan Baru</a>
                                        @else
                                            <span class="text-xs text-gray-500">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
        
    </div>
</div>
@endsection