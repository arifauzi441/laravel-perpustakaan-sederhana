@extends('admin.layout')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Admin Dashboard</h1>
    <p class="text-sm text-gray-500 mt-1">Ringkasan data operasional sistem perpustakaan hari ini.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

    <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl shadow-lg p-6 text-white transform transition-all hover:scale-[1.02]">
        <span class="text-xs font-bold uppercase tracking-wider text-blue-100 opacity-80">Total Books</span>
        <h2 class="text-4xl font-extrabold mt-1">{{ $totalBooks }}</h2>
        <div class="mt-4 text-xs text-blue-100 bg-white/10 inline-block px-2.5 py-1 rounded-full">Data Buku Terdaftar</div>
    </div>

    <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl shadow-lg p-6 text-white transform transition-all hover:scale-[1.02]">
        <span class="text-xs font-bold uppercase tracking-wider text-emerald-100 opacity-80">Total Members</span>
        <h2 class="text-4xl font-extrabold mt-1">{{ $totalMembers }}</h2>
        <div class="mt-4 text-xs text-emerald-100 bg-white/10 inline-block px-2.5 py-1 rounded-full">Keseluruhan Anggota</div>
    </div>

    <div class="bg-gradient-to-br from-purple-500 to-indigo-600 rounded-2xl shadow-lg p-6 text-white transform transition-all hover:scale-[1.02]">
        <span class="text-xs font-bold uppercase tracking-wider text-purple-100 opacity-80">Active Members</span>
        <h2 class="text-4xl font-extrabold mt-1">{{ $activeMembers }}</h2>
        <div class="mt-4 text-xs text-purple-100 bg-white/10 inline-block px-2.5 py-1 rounded-full">Anggota Aktif</div>
    </div>

    <div class="bg-gradient-to-br from-rose-500 to-pink-600 rounded-2xl shadow-lg p-6 text-white transform transition-all hover:scale-[1.02]">
        <span class="text-xs font-bold uppercase tracking-wider text-rose-100 opacity-80">Suspended Members</span>
        <h2 class="text-4xl font-extrabold mt-1">{{ $suspendedMembers }}</h2>
        <div class="mt-4 text-xs text-rose-100 bg-white/10 inline-block px-2.5 py-1 rounded-full">Akun Ditangguhkan</div>
    </div>

    <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl shadow-lg p-6 text-white transform transition-all hover:scale-[1.02]">
        <span class="text-xs font-bold uppercase tracking-wider text-amber-100 opacity-80">Total Borrowings</span>
        <h2 class="text-4xl font-extrabold mt-1">{{ $totalBorrowings }}</h2>
        <div class="mt-4 text-xs text-amber-100 bg-white/10 inline-block px-2.5 py-1 rounded-full">Riwayat Transaksi</div>
    </div>

    <div class="bg-gradient-to-br from-sky-500 to-cyan-600 rounded-2xl shadow-lg p-6 text-white transform transition-all hover:scale-[1.02]">
        <span class="text-xs font-bold uppercase tracking-wider text-sky-100 opacity-80">Currently Borrowed</span>
        <h2 class="text-4xl font-extrabold mt-1">{{ $borrowedBooks }}</h2>
        <div class="mt-4 text-xs text-sky-100 bg-white/10 inline-block px-2.5 py-1 rounded-full">Buku Sedang Dipinjam</div>
    </div>

</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <h3 class="text-lg font-bold text-gray-800 mb-4">Aksi Cepat</h3>
    
    <div class="flex flex-wrap gap-3">
        <a href="/admin/books" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold text-sm rounded-xl transition-colors">
            Kelola Buku
        </a>
        <a href="/admin/categories" class="inline-flex items-center justify-center px-4 py-2 bg-purple-50 hover:bg-purple-100 text-purple-700 font-semibold text-sm rounded-xl transition-colors">
            Kelola Kategori
        </a>
        <a href="/admin/members" class="inline-flex items-center justify-center px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold text-sm rounded-xl transition-colors">
            Kelola Anggota
        </a>
    </div>
</div>

@endsection