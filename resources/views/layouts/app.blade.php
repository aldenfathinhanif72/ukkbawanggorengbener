<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bawang Goreng Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">
    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-xl font-bold text-purple-700">Bawang Goreng Premium</a>
                </div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="{{ route('home') }}" class="hover:text-purple-700">Beranda</a>
                    <a href="{{ route('catalog') }}" class="hover:text-purple-700">Katalog</a>
                    <a href="{{ route('contact') }}" class="hover:text-purple-700">Kontak</a>
                    <a href="{{ route('cart.index') }}" class="relative hover:text-purple-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-purple-700">Admin</a>
                        @endif
                        <a href="{{ route('profile.show') }}" class="hover:text-purple-700">Profil</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-purple-700">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-purple-700 border border-purple-700 text-purple-700 px-4 py-2 rounded hover:bg-purple-700 hover:text-white">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-purple-700 text-white px-4 py-2 rounded hover:bg-purple-800">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- Footer sederhana -->
    <footer class="bg-white mt-12 py-6 border-t">
        <div class="max-w-7xl mx-auto px-4 text-center text-gray-500">
            &copy; {{ date('Y') }} Bawang Goreng Premium. All rights reserved.
        </div>
    </footer>
</body>
</html>