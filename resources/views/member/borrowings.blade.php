@extends('member.layout')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Peminjaman Saya</h1>
    <p class="text-sm text-gray-500 mt-1">Pantau status pengajuan pinjaman baru, cek tanggal jatuh tempo buku, dan lihat riwayat membaca Anda.</p>
</div>

<div class="w-full bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            
            <thead>
                <tr class="bg-slate-50 border-b border-gray-100 text-slate-600 text-xs font-bold uppercase tracking-wider">
                    <th class="py-4 px-6">Informasi Buku</th>
                    <th class="py-4 px-6 w-44 text-center">Tanggal Pinjam</th>
                    <th class="py-4 px-6 w-44 text-center">Tanggal Kembali</th>
                    <th class="py-4 px-6 w-52 text-center">Status Transaksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @forelse($borrowings as $b)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        
                        <td class="py-4 px-6">
                            <span class="font-bold text-gray-900 text-base block">{{ $b->book->title }}</span>
                            <span class="text-xs text-gray-400 block font-medium mt-0.5">Penulis: {{ $b->book->author }}</span>
                        </td>

                        <td class="py-4 px-6 text-center font-semibold font-mono text-gray-600">
                            {{ $b->borrow_date }}
                        </td>

                        <td class="py-4 px-6 text-center font-semibold font-mono">
                            @if($b->return_date)
                                <span class="text-gray-600">{{ $b->return_date }}</span>
                            @else
                                <span class="text-gray-300 font-sans font-normal">—</span>
                            @endif
                        </td>

                        <td class="py-4 px-6 text-center">
                            @if($b->status == 'pending')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-800 text-xs font-bold rounded-full border border-amber-200 uppercase tracking-wide">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Menunggu Persetujuan
                                </span>
                            @elseif($b->status == 'borrowed')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-800 text-xs font-bold rounded-full border border-blue-200 uppercase tracking-wide">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                    Sedang Dipinjam
                                </span>
                            @elseif($b->status == 'returned')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-800 text-xs font-bold rounded-full border border-emerald-200 uppercase tracking-wide">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Sudah Dikembalikan
                                </span>
                            @elseif($b->status == 'rejected')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-50 text-rose-800 text-xs font-bold rounded-full border border-rose-200 uppercase tracking-wide">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Ditolak
                                </span>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-12 text-center text-gray-400 font-medium">
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                <span>Anda belum memiliki riwayat pengajuan peminjaman buku.</span>
                                <a href="/member/books" class="text-xs text-purple-600 font-bold hover:underline pt-1">Mulai Cari Buku →</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@endsection