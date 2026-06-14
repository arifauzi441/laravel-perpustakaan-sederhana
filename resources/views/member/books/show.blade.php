@extends('member.layout')

@section('content')

<div class="mb-6">
    <a href="/member/books" class="inline-flex items-center gap-2 text-sm font-semibold text-purple-600 hover:text-purple-700 transition-colors group">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
        Kembali ke Katalog
    </a>
</div>

<div class="w-full bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
        
        <div class="md:col-span-1 bg-slate-50 rounded-2xl p-6 flex items-center justify-center border border-gray-100 shadow-inner">
            @if($book->cover)
                <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover {{ $book->title }}" 
                    class="w-full max-w-[200px] md:max-w-full h-auto object-cover rounded-xl shadow-md">
            @else
                <div class="w-44 h-64 bg-slate-100 rounded-xl flex flex-col items-center justify-center border border-dashed border-gray-300 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-xs font-bold uppercase tracking-wider">No Cover Available</span>
                </div>
            @endif
        </div>

        <div class="md:col-span-2 space-y-6 flex flex-col h-full justify-between">
            
            <div class="space-y-4">
                <div>
                    <span class="inline-block px-3 py-1 bg-purple-50 text-purple-700 text-xs font-bold rounded-lg border border-purple-100 uppercase tracking-wide mb-2">
                        {{ $book->category->name }}
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight leading-snug">
                        {{ $book->title }}
                    </h1>
                </div>

                <div class="border-t border-b border-gray-100 py-4 space-y-3">
                    <div class="flex items-center text-sm">
                        <span class="w-28 text-gray-400 font-medium">Penulis</span>
                        <span class="text-gray-800 font-semibold">: {{ $book->author }}</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <span class="w-28 text-gray-400 font-medium">Kategori</span>
                        <span class="text-gray-800 font-semibold">: {{ $book->category->name }}</span>
                    </div>
                    <div class="flex items-center text-sm">
                        <span class="w-28 text-gray-400 font-medium">Ketersediaan</span>
                        <span class="font-semibold flex items-center gap-1.5">
                            : 
                            @if($book->stock > 0)
                                <span class="text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md text-xs font-bold border border-emerald-100">
                                    {{ $book->stock }} Buku Tersedia
                                </span>
                            @else
                                <span class="text-rose-600 bg-rose-50 px-2 py-0.5 rounded-md text-xs font-bold border border-rose-100">
                                    Stok Habis
                                </span>
                            @endif
                        </span>
                    </div>
                </div>

                <div class="text-sm text-gray-600 leading-relaxed pt-2">
                    <p class="font-bold text-gray-800 text-base mb-2">Deskripsi Buku</p>
                    <p class="whitespace-pre-line font-medium text-gray-500">
                        {{ $book->description ?? 'Tidak ada deskripsi untuk buku ini.' }}
                    </p>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 mt-auto">
                <form method="POST" action="/member/borrow/{{ $book->id }}" class="inline">
                    @csrf
                    @if($book->stock > 0)
                        <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold text-sm rounded-xl shadow-md hover:shadow-lg transition-all transform active:scale-95 inline-flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/xl" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            Ajukan Peminjaman Buku
                        </button>
                    @else
                        <button type="button" disabled 
                            class="px-8 py-3 bg-gray-100 text-gray-400 font-bold text-sm rounded-xl cursor-not-allowed inline-flex items-center gap-2">
                            Maaf, Stok Buku Sedang Kosong
                        </button>
                    @endif
                </form>
            </div>

        </div>
    </div>
</div>

@endsection