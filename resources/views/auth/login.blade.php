<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Bawang Goreng Premium</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <!-- Header -->
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Masuk</h2>
            <p class="text-gray-500 text-sm mt-1">Silakan masukkan email dan password Anda</p>
        </div>

        <!-- Menampilkan error jika ada -->
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('login') }}" method="POST">
            @csrf

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500 outline-none" 
                    placeholder="nama@email.com" required autofocus>
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" id="password" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-purple-500 focus:border-purple-500 outline-none" 
                    placeholder="********" required>
            </div>

            <!-- Remember Me & Lupa Password -->
            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center text-sm text-gray-600">
                    <input type="checkbox" name="remember" class="mr-2 rounded border-gray-300 text-purple-700 focus:ring-purple-500">
                    Ingat Saya
                </label>
                <a href="#" class="text-sm text-purple-700 hover:underline">Lupa Kata Sandi?</a>
            </div>

            <!-- Tombol Login -->
            <button type="submit" class="w-full bg-purple-700 hover:bg-purple-800 text-white font-semibold py-2.5 rounded-lg transition duration-200">
                Masuk
            </button>
        </form>

        <!-- Link ke Register -->
        <div class="text-center mt-6 text-sm text-gray-600">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="text-purple-700 font-medium hover:underline">Daftar sekarang</a>
        </div>
    </div>

</body>
</html>