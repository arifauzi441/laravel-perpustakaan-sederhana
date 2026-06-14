@extends('admin.layout')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Manajemen Peminjaman</h1>
    <p class="text-sm text-gray-500 mt-1">Sirkulasi peminjaman buku: setujui permintaan baru, catat pengembalian, dan pantau riwayat log transaksi.</p>
</div>

<div class="w-full bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            
            <thead>
                <tr class="bg-slate-50 border-b border-gray-100 text-slate-600 text-xs font-bold uppercase tracking-wider">
                    <th class="py-4 px-6">Anggota (Member)</th>
                    <th class="py-4 px-6">Buku yang Dipinjam</th>
                    <th class="py-4 px-6 w-44 text-center">Tgl Pinjam</th>
                    <th class="py-4 px-6 w-44 text-center">Tgl Kembali</th>
                    <th class="py-4 px-6 w-36 text-center">Status</th>
                    <th class="py-4 px-6 w-52 text-center">Aksi Operasional</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @forelse($borrowings as $b)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        
                        <td class="py-4 px-6">
                            <span class="font-bold text-gray-900 text-base block">{{ $b->user->name }}</span>
                            <span class="text-xs text-gray-400 block font-medium mt-0.5">{{ $b->user->email }}</span>
                        </td>

                        <td class="py-4 px-6">
                            <span class="font-semibold text-gray-800 block text-sm sm:text-base">{{ $b->book->title }}</span>
                            <span class="text-xs text-gray-400 block font-medium mt-0.5">Penulis: {{ $b->book->author }}</span>
                        </td>

                        <td class="py-4 px-6 text-center font-medium font-mono text-gray-600">
                            {{ $b->borrow_date }}
                        </td>

                        <td class="py-4 px-6 text-center font-medium font-mono">
                            @if($b->return_date)
                                <span class="text-gray-600">{{ $b->return_date }}</span>
                            @else
                                <span class="text-gray-300 font-sans">—</span>
                            @endif
                        </td>

                        <td class="py-4 px-6 text-center">
                            @if($b->status == 'pending')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-50 text-amber-800 text-xs font-bold rounded-full border border-amber-200 uppercase tracking-wide">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Pending
                                </span>
                            @elseif($b->status == 'borrowed')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-blue-50 text-blue-800 text-xs font-bold rounded-full border border-blue-200 uppercase tracking-wide">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                    Borrowed
                                </span>
                            @elseif($b->status == 'returned')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 text-emerald-800 text-xs font-bold rounded-full border border-emerald-200 uppercase tracking-wide">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Returned
                                </span>
                            @elseif($b->status == 'rejected')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-rose-50 text-rose-800 text-xs font-bold rounded-full border border-rose-200 uppercase tracking-wide">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Rejected
                                </span>
                            @endif
                        </td>

                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center gap-2">
                                
                                @if($b->status == 'pending')
                                    <form action="/admin/borrowings/{{ $b->id }}/approve" method="POST" class="inline flex-1">
                                        @csrf
                                        <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm transition-colors">
                                            Approve
                                        </button>
                                    </form>

                                    <form action="/admin/borrowings/{{ $b->id }}/reject" method="POST" class="inline flex-1">
                                        @csrf
                                        <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 hover:border-transparent text-xs font-bold rounded-lg transition-all">
                                            Reject
                                        </button>
                                    </form>

                                @elseif($b->status == 'borrowed')
                                    <form action="/admin/borrowings/{{ $b->id }}/return" method="POST" class="inline w-full">
                                        @csrf
                                        <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-1.5 bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 hover:border-transparent text-xs font-bold rounded-lg transition-all shadow-sm">
                                            Proses Kembali
                                        </button>
                                    </form>

                                @elseif($b->status == 'returned')
                                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider bg-slate-100 px-3 py-1.5 rounded-lg border border-slate-200/60 block w-full text-center">
                                        Transaksi Selesai
                                    </span>

                                @elseif($b->status == 'rejected')
                                    <span class="text-xs font-bold text-rose-400 uppercase tracking-wider bg-rose-50/50 px-3 py-1.5 rounded-lg border border-rose-100 block w-full text-center">
                                        Permintaan Ditolak
                                    </span>

                                @endif

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-gray-400 font-medium">
                            Belum ada riwayat transaksi peminjaman buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@endsection