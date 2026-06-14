<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di Sistem Perpustakaan Digital</title>
    <!-- Menggunakan Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- TOP NAVIGATION BAR -->
    <header class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                <!-- Logo & Brand -->
                <div class="flex items-center gap-3">
                    <div class="bg-gradient-to-tr from-purple-600 to-indigo-600 p-2 rounded-xl text-white shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="font-extrabold text-xl bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent tracking-tight">Sistem Perpus</span>
                </div>

                <!-- Akses Auth -->
                <div class="flex items-center gap-3">
                    <a href="/login" class="px-4 py-2 text-sm font-semibold text-gray-600 hover:text-purple-600 transition-colors">
                        Masuk
                    </a>
                    <a href="/register" class="px-4 py-2 bg-purple-50 hover:bg-purple-100 text-purple-700 font-bold text-sm rounded-xl border border-purple-200 transition-all shadow-sm">
                        Daftar Anggota
                    </a>
                </div>

            </div>
        </div>
    </header>

    <!-- HERO SECTION UTAMA (Full Width Content) -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row items-center justify-between gap-12 py-12 lg:py-24">
        
        <!-- SISI KIRI: TEKS AJAKAN & DESKRIPSI -->
        <div class="flex-1 space-y-6 text-center lg:text-left max-w-2xl lg:max-w-none">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-purple-50 text-purple-700 text-xs font-bold rounded-full border border-purple-100 uppercase tracking-wider">
                ✨ Literasi Digital Modern
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 tracking-tight leading-tight sm:leading-none">
                Jelajahi Dunia Lewat <br class="hidden sm:inline">
                <span class="bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">Ratusan Buku</span> Pilihan
            </h1>
            <p class="text-base sm:text-lg text-gray-500 font-medium leading-relaxed">
                Selamat datang di platform manajemen dan sirkulasi perpustakaan kami. Pinjam buku favorit Anda, pantau riwayat membaca, dan perluas wawasan dengan akses mudah kapan saja dan di mana saja.
            </p>
            
            <!-- Tombol CTA Besar -->
            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-4">
                <a href="/login" class="w-full sm:w-auto text-center px-8 py-4 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold text-base rounded-2xl shadow-lg hover:shadow-xl transition-all transform active:scale-95">
                    Mulai Membaca Sekarang
                </a>
                <a href="/register" class="w-full sm:w-auto text-center px-8 py-4 bg-white hover:bg-slate-50 text-gray-700 font-bold text-base rounded-2xl border border-gray-200 shadow-sm transition-all">
                    Gabung Jadi Member
                </a>
            </div>
        </div>

        <!-- SISI KANAN: ELEMEN ILUSTRASI / VISUAL -->
        <div class="flex-1 w-full max-w-md lg:max-w-none flex justify-center lg:justify-end">
            <div class="relative w-full aspect-[4/3] bg-gradient-to-br from-purple-100 to-indigo-100 rounded-3xl p-8 shadow-inner flex items-center justify-center overflow-hidden border border-purple-200/30">
                
                <!-- Ornamen Lingkaran Dekoratif -->
                <div class="absolute -top-12 -right-12 w-48 h-48 bg-purple-300/30 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-12 -left-12 w-48 h-48 bg-indigo-300/30 rounded-full blur-2xl"></div>
                
                <!-- Gambar/Ikon Buku Besar Centered -->
                <div class="relative z-10 bg-white p-6 rounded-2xl shadow-xl border border-gray-100 flex flex-col items-center space-y-4 max-w-xs text-center transform rotate-2 hover:rotate-0 transition-transform duration-300">
                    <div class="bg-purple-600 p-4 rounded-xl text-white shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-gray-800 text-lg">Akses Katalog Digital</h4>
                        <p class="text-xs text-gray-400 font-medium mt-1">Cari ribuan judul koleksi buku fiksi dan non-fiksi secara instan.</p>
                    </div>
                </div>

            </div>
        </div>

    </main>

    <!-- FOOTER SEDERHANA -->
    <footer class="bg-white border-t border-gray-100 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-gray-400 font-medium">
            &copy; 2026 Sistem Perpus Digital. Seluruh hak cipta dilindungi undang-undang.
        </div>
    </footer>

</body>
</html>