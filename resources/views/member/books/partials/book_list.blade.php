<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse($books as $book)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
            
            <div>
                <div class="w-full h-60 bg-slate-50 flex items-center justify-center relative overflow-hidden border-b border-gray-100/50 p-4">
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover {{ $book->title }}" 
                            class="h-full object-cover rounded-lg shadow-md transform group-hover:scale-105 transition-transform">
                    @else
                        <div class="w-32 h-44 bg-slate-100 rounded-lg flex flex-col items-center justify-center border border-dashed border-gray-200 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-[10px] font-bold uppercase tracking-wider">No Cover</span>
                        </div>
                    @endif

                    <div class="absolute top-3 left-3">
                        @if($book->stock > 0)
                            <span class="px-2 py-1 bg-purple-100 text-purple-800 text-[10px] font-extrabold rounded-md shadow-sm">
                                {{ $book->stock }} Tersedia
                            </span>
                        @else
                            <span class="px-2 py-1 bg-rose-100 text-rose-800 text-[10px] font-extrabold rounded-md shadow-sm">
                                Habis
                            </span>
                        @endif
                    </div>
                </div>

                <div class="p-5 space-y-1">
                    <span class="text-[11px] text-purple-600 font-bold uppercase tracking-wider block">Katalog Buku</span>
                    <h3 class="font-bold text-gray-900 text-base line-clamp-2 leading-snug min-h-[3rem]" title="{{ $book->title }}">
                        {{ $book->title }}
                    </h3>
                    <p class="text-xs text-gray-500 font-medium truncate">
                        Oleh: <span class="text-gray-700">{{ $book->author }}</span>
                    </p>
                </div>
            </div>

            <div class="p-5 pt-0 flex items-center gap-2">
                <a href="/member/books/{{ $book->id }}" 
                    class="flex-1 text-center py-2 bg-slate-50 hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl border border-slate-200 transition-colors">
                    Detail
                </a>

                <form method="POST" action="/member/borrow/{{ $book->id }}" class="flex-1 inline">
                    @csrf
                    @if($book->stock > 0)
                        <button type="submit" 
                            class="w-full py-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold text-xs rounded-xl shadow-sm transition-all transform active:scale-95">
                            Pinjam Buku
                        </button>
                    @else
                        <button type="button" disabled 
                            class="w-full py-2 bg-gray-100 text-gray-400 font-bold text-xs rounded-xl cursor-not-allowed">
                            Kosong
                        </button>
                    @endif
                </form>
            </div>

        </div>
    @empty
        <div class="col-span-full bg-white rounded-2xl border border-gray-100 p-12 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <h3 class="text-lg font-bold text-gray-700">Buku tidak ditemukan</h3>
            <p class="text-sm text-gray-400 mt-1">Coba gunakan kata kunci lain atau pilih kategori yang berbeda.</p>
        </div>
    @endforelse
</div>