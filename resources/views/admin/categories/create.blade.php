@extends('admin.layout')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Tambah Kategori Baru</h1>
    <p class="text-sm text-gray-500 mt-1">Buat kelompok baru untuk mengklasifikasikan buku-buku di perpustakaan.</p>
</div>

<div class="w-full bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
    
    <form method="POST" action="/admin/categories" class="space-y-6">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kategori</label>
            <input type="text" name="name" placeholder="Contoh: Sains & Teknologi, Fiksi, Sejarah" required
                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition-all placeholder-gray-400 text-sm font-medium text-gray-800">
        </div>

        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
            <button type="submit" 
                class="px-6 py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold text-sm rounded-xl shadow-md hover:shadow-lg transition-all transform active:scale-95">
                Simpan Kategori
            </button>
            <a href="/admin/categories" 
                class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm rounded-xl transition-all">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection