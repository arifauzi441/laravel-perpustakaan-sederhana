@extends('admin.layout')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Kategori Buku</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola kelompok penggolongan kategori buku untuk mempermudah pencarian.</p>
    </div>
    
    <a href="/admin/categories/create" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold text-sm rounded-xl shadow-md hover:shadow-lg transition-all transform active:scale-95 self-start sm:self-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Kategori
    </a>
</div>

<div class="w-full bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            
            <thead>
                <tr class="bg-slate-50 border-b border-gray-100 text-slate-600 text-xs font-bold uppercase tracking-wider">
                    <th class="py-4 px-6 w-24 text-center">ID</th>
                    <th class="py-4 px-6">Nama Kategori</th>
                    <th class="py-4 px-6 text-center w-48">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @foreach($categories as $cat)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        
                        <td class="py-4 px-6 text-center">
                            <span class="inline-block bg-slate-100 text-slate-600 font-mono text-xs px-2.5 py-1 rounded-md font-bold">
                                #{{ $cat->id }}
                            </span>
                        </td>

                        <td class="py-4 px-6 font-semibold text-gray-900 text-base">
                            {{ $cat->name }}
                        </td>

                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="/admin/categories/{{ $cat->id }}/edit" 
                                    class="inline-flex items-center justify-center px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-bold rounded-lg border border-amber-200 transition-colors">
                                    Edit
                                </a>

                                <form method="POST" action="/admin/categories/{{ $cat->id }}" onsubmit="return confirm('Hapus kategori ini?')" class="inline">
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