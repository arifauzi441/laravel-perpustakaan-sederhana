<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>
    <!-- Menggunakan Tailwind CSS untuk desain yang cepat dan colorful -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-tr from-indigo-500 via-purple-500 to-pink-500 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-sm w-full transform transition-all hover:scale-[1.01]">
        
        <!-- Header / Judul -->
        <div class="text-center mb-6">
            <div class="inline-block bg-amber-100 text-amber-600 rounded-full p-3 mb-3">
                <!-- Icon Buku Sederhana -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Login Perpustakaan</h2>
            <p class="text-sm text-gray-500 mt-1">Selamat datang kembali! Silakan login.</p>
        </div>

        <!-- Notifikasi Error (Laravel Session) -->
        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 rounded mb-4 text-sm flex items-center gap-2 animate-bounce">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Form Login -->
        <form method="POST" action="/login" class="space-y-4">
            @csrf

            <!-- Input Email -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition-all placeholder-gray-400"
                    placeholder="nama@email.com">
            </div>

            <!-- Input Password -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition-all placeholder-gray-400"
                    placeholder="••••••••">
            </div>

            <!-- Tombol Submit -->
            <button type="submit" 
                class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-medium py-2.5 px-4 rounded-xl shadow-md hover:shadow-lg transition-all transform active:scale-95 mt-2">
                Masuk ke Akun
            </button>
        </form>

        <!-- Footer / Link Register -->
        <div class="text-center mt-6 border-t border-gray-100 pt-4">
            <p class="text-sm text-gray-600">
                Belum punya akun? 
                <a href="/register" class="font-semibold text-purple-600 hover:text-pink-600 transition-colors underline decoration-2 decoration-purple-200 hover:decoration-pink-200">
                    Daftar Sekarang
                </a>
            </p>
        </div>

    </div>

</body>
</html>