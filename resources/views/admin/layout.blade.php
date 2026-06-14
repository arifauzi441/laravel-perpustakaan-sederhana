<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans antialiased flex min-h-screen">

    <aside class="w-64 bg-slate-900 text-slate-200 flex flex-col fixed h-full z-10 shadow-xl">
        <div class="p-5 bg-slate-950 flex items-center gap-3 border-b border-slate-800">
            <div class="bg-indigo-500 p-2 rounded-lg text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <div>
                <h1 class="text-lg font-bold tracking-wider text-white leading-tight">PERPUS</h1>
                <span class="text-xs text-slate-400 font-medium tracking-widest">ADMIN PANEL</span>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-1.5 overflow-y-auto">
            <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition-all font-medium text-sm text-slate-300 {{ request()->is('admin/dashboard') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : '' }}">
                Dashboard
            </a>
            <a href="/admin/books" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition-all font-medium text-sm text-slate-300 {{ request()->is('admin/books*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : '' }}">
                Books
            </a>
            <a href="/admin/categories" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition-all font-medium text-sm text-slate-300 {{ request()->is('admin/categories*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : '' }}">
                Categories
            </a>
            <a href="/admin/members" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition-all font-medium text-sm text-slate-300 {{ request()->is('admin/members*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : '' }}">
                Members
            </a>
            <a href="/admin/borrowings" class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition-all font-medium text-sm text-slate-300 {{ request()->is('admin/borrowings*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : '' }}">
                Borrowings
            </a>
        </nav>

        <div class="p-4 bg-slate-950 border-t border-slate-800">
            <form action="/logout" method="POST" class="w-full">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600/20 hover:bg-red-600 text-red-400 hover:text-white font-medium text-sm rounded-xl transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="ml-64 flex-1 p-8 min-h-screen">
        @yield('content')
    </main>

</body>
</html>