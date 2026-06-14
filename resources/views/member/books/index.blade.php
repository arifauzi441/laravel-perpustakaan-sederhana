@extends('member.layout')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Katalog Buku</h1>
    <p class="text-sm text-gray-500 mt-1">Cari, temukan, dan pinjam buku favorit Anda langsung melalui panel digital ini.</p>
</div>

<div class="w-full bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-8">
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
        
        <div class="flex-1">
            <input type="text" id="search" placeholder="Ketik judul buku..."
                class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition-all text-sm placeholder-gray-400">
        </div>

        <div class="sm:w-64 relative">
            <select id="category" 
                class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition-all text-sm bg-white appearance-none cursor-pointer text-gray-700">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
            </div>
        </div>

    </div>
</div>

<div id="book-list" class="w-full">
    @include('member.books.partials.book_list', ['books' => $books])
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
function fetchBooks() {
    let search = $('#search').val();
    let category = $('#category').val();

    // Tambahkan efek loading opacity tipis saat data ditarik
    $('#book-list').css('opacity', '0.5');

    $.ajax({
        url: "/member/books/search",
        method: "GET",
        data: {
            search: search,
            category: category
        },
        success: function(data) {
            $('#book-list').html(data);
            $('#book-list').css('opacity', '1'); // Kembalikan normal
        }
    });
}

// Menjalankan pencarian saat tombol diketik atau kategori diganti
$('#search').on('keyup', fetchBooks);
$('#category').on('change', fetchBooks);
</script>

@endsection