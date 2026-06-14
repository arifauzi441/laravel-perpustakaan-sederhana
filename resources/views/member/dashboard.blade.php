@extends('member.layout')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Selamat Datang, Member!</h1>
    <p class="text-sm text-gray-500 mt-1">Berikut adalah ringkasan aktivitas membaca dan peminjaman buku Anda.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <div class="bg-gradient-to-br from-purple-500 to-indigo-600 rounded-2xl shadow-lg p-6 text-white transform transition-all hover:scale-[1.02]">
        <span class="text-xs font-bold uppercase tracking-wider text-purple-100 opacity-80">Sedang Dipinjam</span>
        <h2 class="text-4xl font-extrabold mt-1">{{ $currentlyBorrowed }}</h2>
        <div class="mt-4 text-xs text-purple-100 bg-white/10 inline-block px-2.5 py-1 rounded-full">Harus Segera Dibaca</div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 transform transition-all hover:scale-[1.02]">
        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Total Pinjaman</span>
        <h2 class="text-4xl font-extrabold text-gray-800 mt-1">{{ $totalBorrowed }}</h2>
        <div class="mt-4 text-xs text-indigo-700 bg-indigo-50 inline-block px-2.5 py-1 rounded-full font-semibold">Keseluruhan Riwayat</div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 transform transition-all hover:scale-[1.02]">
        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Sudah Dikembalikan</span>
        <h2 class="text-4xl font-extrabold text-gray-800 mt-1">{{ $returnedBooks }}</h2>
        <div class="mt-4 text-xs text-emerald-700 bg-emerald-50 inline-block px-2.5 py-1 rounded-full font-semibold">Selesai Dibaca</div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 transform transition-all hover:scale-[1.02]">
        <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Koleksi Perpustakaan</span>
        <h2 class="text-4xl font-extrabold text-gray-800 mt-1">{{ $totalBooks }}</h2>
        <div class="mt-4 text-xs text-amber-700 bg-amber-50 inline-block px-2.5 py-1 rounded-full font-semibold">Total Buku Tersedia</div>
    </div>

</div>

<div class="p-8 bg-gradient-to-r from-violet-600 to-purple-600 rounded-3xl text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-6">
    <div class="space-y-2 text-center md:text-left">
        <h3 class="text-2xl font-bold">Ingin membaca buku baru hari ini?</h3>
        <p class="text-sm text-purple-100">Jelajahi ratusan koleksi buku digital dan fisik kami yang siap dipinjam kapan saja.</p>
    </div>
    <a href="/member/books" class="px-6 py-3 bg-white text-purple-700 hover:bg-purple-50 font-bold text-sm rounded-xl shadow-md transition-all whitespace-nowrap">
        Buka Katalog Buku →
    </a>
</div>

@endsection