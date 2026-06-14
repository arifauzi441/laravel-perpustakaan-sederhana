@extends('admin.layout')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Edit Detail Buku</h1>
    <p class="text-sm text-gray-500 mt-1">Perbarui informasi katalog, ketersediaan stok, atau ubah cover buku yang terpilih.</p>
</div>

<form method="POST" action="/admin/books/{{ $book->id }}" enctype="multipart/form-data" class="w-full">
    @csrf
    @method('PUT')
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-6">
            <h3 class="text-lg font-bold text-gray-800 border-b border-gray-100 pb-3">Informasi Buku</h3>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Buku</label>
                <input type="text" name="title" value="{{ $book->title }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition-all text-sm font-medium text-gray-800">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Penulis / Pengarang</label>
                    <input type="text" name="author" value="{{ $book->author }}" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition-all text-sm font-medium text-gray-800">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Jumlah Stok</label>
                    <input type="number" name="stock" value="{{ $book->stock }}" min="0" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition-all text-sm font-medium text-gray-800">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori Buku</label>
                <div class="relative">
                    <select name="category_id" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition-all text-sm bg-white appearance-none cursor-pointer text-gray-800 font-medium">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $book->category_id == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi Buku</label>
                <textarea name="description" rows="4" placeholder="Tulis ringkasan alur cerita atau sinopsis..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition-all text-sm font-medium text-gray-800 resize-y">{{ $book->description }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <button type="submit" 
                    class="px-6 py-2.5 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white font-semibold text-sm rounded-xl shadow-md hover:shadow-lg transition-all transform active:scale-95">
                    Update Data Buku
                </button>
                <a href="/admin/books" 
                    class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm rounded-xl transition-all">
                    Batal
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 flex flex-col items-center">
            <h3 class="text-lg font-bold text-gray-800 border-b border-gray-100 pb-3 w-full text-center lg:text-left mb-6">Cover Buku</h3>
            
            <div id="preview-container" class="w-48 h-64 rounded-2xl flex flex-col items-center justify-center border-2 text-slate-400 overflow-hidden shadow-md mb-6 relative group {{ $book->cover ? 'border-solid border-purple-300' : 'border-dashed border-gray-300 bg-slate-50' }}">
                <div id="preview-placeholder" class="text-center p-4 flex flex-col items-center justify-center space-y-2 {{ $book->cover ? 'hidden' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-xs font-medium text-gray-400">Belum ada cover</span>
                </div>
                <img id="image-preview" src="{{ $book->cover ? asset('storage/' . $book->cover) : '#' }}" alt="Pratinjau Cover" class="w-full h-full object-cover {{ $book->cover ? '' : 'hidden' }}">
            </div>

            <div class="w-full space-y-2 text-center">
                <input type="file" name="cover" id="cover-input" accept="image/*" class="hidden">
                <button type="button" onclick="document.getElementById('cover-input').click()"
                    class="w-full py-2.5 px-4 bg-purple-50 hover:bg-purple-100 text-purple-700 font-bold text-sm rounded-xl border border-purple-200 transition-all shadow-sm">
                    Ganti File Gambar
                </button>
                <p class="text-xs text-gray-400">Biarkan kosong jika tidak ingin mengubah cover.</p>
            </div>
        </div>

    </div>
</form>

<script>
    document.getElementById('cover-input').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const previewImg = document.getElementById('image-preview');
        const placeholderIcon = document.getElementById('preview-placeholder');
        const container = document.getElementById('preview-container');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewImg.classList.remove('hidden');      
                placeholderIcon.classList.add('hidden');     
                container.classList.remove('border-dashed', 'bg-slate-50'); 
                container.classList.add('border-solid', 'border-purple-300');
            }
            reader.readAsDataURL(file);
        } else {
            @if($book->cover)
                previewImg.src = "{{ asset('storage/' . $book->cover) }}";
                previewImg.classList.remove('hidden');
                placeholderIcon.classList.add('hidden');
                container.classList.remove('border-dashed');
                container.classList.add('border-solid', 'border-purple-300');
            @else
                previewImg.src = "#";
                previewImg.classList.add('hidden');
                placeholderIcon.classList.remove('hidden');
                container.classList.add('border-dashed', 'bg-slate-50');
                container.classList.remove('border-solid', 'border-purple-300');
            @endif
        }
    });
</script>

@endsection