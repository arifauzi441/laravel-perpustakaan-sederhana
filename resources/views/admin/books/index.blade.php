@extends('admin.layout')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Daftar Buku</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola katalog buku, informasi penulis, dan ketersediaan stok perpustakaan.</p>
    </div>
    
    <a href="/admin/books/create" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold text-sm rounded-xl shadow-md hover:shadow-lg transition-all transform active:scale-95 self-start sm:self-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Buku Baru
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            
            <thead>
                <tr class="bg-slate-50 border-b border-gray-100 text-slate-600 text-xs font-bold uppercase tracking-wider">
                    <th class="py-4 px-6 w-24">Cover</th>
                    <th class="py-4 px-6 md:w-96">Informasi Buku</th>
                    <th class="py-4 px-6">Penulis</th>
                    <th class="py-4 px-6">Stok Buku</th>
                    <th class="py-4 px-6 text-center w-48">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @foreach($books as $book)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        
                        <td class="py-4 px-6 align-top">
                            @if($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover {{ $book->title }}" 
                                    class="w-14 h-20 object-cover rounded-lg shadow-sm border border-gray-100">
                            @else
                                <div class="w-14 h-20 bg-slate-100 rounded-lg flex flex-col items-center justify-center border border-dashed border-gray-200 text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-[9px] font-medium uppercase tracking-tight">No Cover</span>
                                </div>
                            @endif
                        </td>

                        <td class="py-4 px-6 align-top space-y-1">
                            <span class="font-bold text-gray-900 text-base block hover:text-indigo-600 transition-colors leading-tight">{{ $book->title }}</span>
                            <span class="text-xs text-gray-400 font-mono block">ID: #{{ $book->id }}</span>
                            <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed font-medium pt-0.5" title="{{ $book->description }}">
                                {{ $book->description ?? 'Tidak ada deskripsi.' }}
                            </p>
                        </td>

                        <td class="py-4 px-6 align-top font-medium text-gray-600">
                            {{ $book->author }}
                        </td>

                        <td class="py-4 px-6 align-top">
                            @if($book->stock > 0)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-full border border-emerald-200 mt-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    {{ $book->stock }} Tersedia
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-50 text-rose-700 text-xs font-bold rounded-full border border-rose-200 mt-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Habis
                                </span>
                            @endif
                        </td>

                        <td class="py-4 px-6 align-top text-center">
                            <div class="flex items-center justify-center gap-2 mt-0.5">
                                <a href="/admin/books/{{ $book->id }}/edit" 
                                    class="inline-flex items-center justify-center px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-bold rounded-lg border border-amber-200 transition-colors">
                                    Edit
                                </a>

                                <form method="POST" action="/admin/books/{{ $book->id }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        class="inline-flex items-center justify-center px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold rounded-lg border border-rose-200 transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>
</div>

@endsection