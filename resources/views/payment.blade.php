@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 bg-gray-50 min-h-screen">
    
    <!-- Kartu Utama Pembayaran -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 max-w-xl mx-auto text-center">
        <h2 class="text-xl font-bold text-gray-800">Selesaikan Pembayaran</h2>
        <p class="text-sm text-gray-500 mt-1 mb-4">Pindai kode QRIS di bawah ini dengan aplikasi perbankan atau dompet digital Anda.</p>

        <!-- Timer -->
        <div class="inline-flex items-center gap-2 bg-red-50 text-red-500 px-4 py-1.5 rounded-full text-sm font-medium mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            14:59
        </div>

        <!-- Kotak QRIS -->
        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 md:p-8 mb-6 flex justify-center bg-gray-50/50 w-56 mx-auto">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ $order->order_number }}" alt="QRIS" class="w-full h-auto">
        </div>

        <!-- Total Pembayaran -->
        <div class="border-t pt-6 mb-6">
            <p class="text-sm text-gray-500 mb-1">Total Pembayaran</p>
            <p class="text-3xl font-bold text-purple-700">Rp {{ number_format($order->total, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">Order ID: {{ $order->order_number }}</p>
        </div>

        <!-- Notifikasi -->
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded text-sm text-left">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Upload Bukti Pembayaran -->
        <div class="border-t pt-6 mt-6">
            <h4 class="text-sm font-semibold text-gray-700 mb-3">Upload Bukti Pembayaran</h4>
            <form action="{{ route('payment.upload', $order) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div class="flex flex-col items-center gap-3">
                    <input type="file" name="proof" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100" required>
                    @error('proof')
                        <p class="text-red-500 text-xs">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="bg-purple-100 hover:bg-purple-200 text-purple-700 font-semibold py-2 px-4 rounded-lg transition">
                        Upload Bukti
                    </button>
                </div>
            </form>
        </div>

        <!-- Tombol "Saya Sudah Bayar" (Konfirmasi langsung) -->
        <div class="mt-4">
            <form action="{{ route('payment.confirm', $order) }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-purple-700 hover:bg-purple-800 text-white font-semibold py-3 rounded-lg transition flex justify-center items-center gap-2 mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Saya Sudah Bayar
                </button>
            </form>
        </div>

        <a href="{{ route('home') }}" class="block w-full bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium py-3 rounded-lg transition">
            Kembali ke Beranda
        </a>
    </div>

    <!-- Kartu Cara Membayar -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 max-w-xl mx-auto mt-6 text-left">
        <div class="flex items-center gap-2 mb-4">
            <div class="p-1 bg-purple-100 rounded-full text-purple-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="font-semibold text-gray-800">Cara Membayar</h3>
        </div>
        <ul class="space-y-3 text-sm text-gray-600 list-disc pl-5 marker:text-purple-700">
            <li>Buka aplikasi m-banking atau e-wallet (Gopay, OVO, Dana, LinkAja, BCA Mobile, dll) di smartphone Anda.</li>
            <li>Pilih menu Scan QR atau Bayar.</li>
            <li>Arahkan kamera ke kode QRIS yang tampil di layar ini.</li>
            <li>Periksa detail nama merchant (<strong>Bawang Goreng Premium</strong>) dan total nominal pembayaran.</li>
            <li>Masukkan PIN Anda untuk mengonfirmasi pembayaran.</li>
        </ul>
    </div>

    <!-- Jika sudah ada bukti terupload, tampilkan preview -->
    @if($order->payment_proof)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 max-w-xl mx-auto mt-6">
        <h4 class="font-semibold text-gray-800 mb-2">Bukti Pembayaran Anda</h4>
        <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Pembayaran" class="max-w-full h-auto rounded border">
        <p class="text-xs text-gray-500 mt-2">Diunggah pada {{ \Carbon\Carbon::parse($order->payment_proof_uploaded_at)->format('d M Y H:i') }}</p>
    </div>
    @endif
</div>
@endsection