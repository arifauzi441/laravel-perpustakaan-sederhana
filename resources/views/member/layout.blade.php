<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Panel - Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans antialiased min-h-screen flex flex-col">

    <header class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                <div class="flex items-center gap-3">
                    <div class="bg-gradient-to-tr from-purple-600 to-indigo-600 p-2 rounded-xl text-white shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="font-extrabold text-xl bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent tracking-tight">Sistem Perpus</span>
                    <span class="hidden sm:inline-block bg-purple-50 text-purple-700 text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full border border-purple-100">Member</span>
                </div>

                <div class="flex items-center gap-2 sm:gap-6">
                    <nav class="flex items-center gap-1 sm:gap-2">
                        <a href="/member/dashboard" class="px-3 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->is('member/dashboard') ? 'bg-purple-50 text-purple-700' : 'text-gray-600 hover:bg-slate-50 hover:text-gray-900' }}">
                            Dashboard
                        </a>
                        <a href="/member/books" class="px-3 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->is('member/books*') ? 'bg-purple-50 text-purple-700' : 'text-gray-600 hover:bg-slate-50 hover:text-gray-900' }}">
                            Katalog Buku
                        </a>
                        <a href="/member/borrowings" class="px-3 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->is('member/borrowings*') ? 'bg-purple-50 text-purple-700' : 'text-gray-600 hover:bg-slate-50 hover:text-gray-900' }}">
                            Peminjaman Saya
                        </a>
                    </nav>

                    <div class="h-6 w-px bg-gray-200 hidden sm:block"></div>

                    <form action="/logout" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white font-bold text-xs rounded-xl border border-rose-100 hover:border-transparent transition-all shadow-sm">
                            Logout
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

</body>
</html>