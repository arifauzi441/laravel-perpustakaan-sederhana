@extends('admin.layout')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Manajemen Anggota</h1>
    <p class="text-sm text-gray-500 mt-1">Pantau data pengguna, periksa hak akses peran (role), serta aktivasi atau tangguhkan status keanggotaan.</p>
</div>

<div class="w-full bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
    <form method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
        
        <div class="flex-1 relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email anggota..."
                class="w-full pl-4 pr-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition-all text-sm placeholder-gray-400">
        </div>

        <div class="sm:w-48 relative">
            <select name="status" 
                class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-purple-500 outline-none transition-all text-sm bg-white appearance-none cursor-pointer text-gray-700">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
            </div>
        </div>

        <button type="submit" 
            class="px-6 py-2.5 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold text-sm rounded-xl shadow-md hover:shadow-lg transition-all transform active:scale-95">
            Terapkan Filter
        </button>

        @if(request('search') || request('status'))
            <a href="/admin/members" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-center font-semibold text-sm rounded-xl transition-all">
                Reset
            </a>
        @endif
    </form>
</div>

<div class="w-full bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            
            <thead>
                <tr class="bg-slate-50 border-b border-gray-100 text-slate-600 text-xs font-bold uppercase tracking-wider">
                    <th class="py-4 px-6">Informasi Anggota</th>
                    <th class="py-4 px-6 w-40 text-center">Peran (Role)</th>
                    <th class="py-4 px-6 w-40 text-center">Status Akun</th>
                    <th class="py-4 px-6 w-48 text-center">Aksi Manajemen</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                @forelse($members as $user)
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        
                        <td class="py-4 px-6">
                            <span class="font-bold text-gray-900 text-base block">{{ $user->name }}</span>
                            <span class="text-xs text-gray-400 font-medium block mt-0.5">{{ $user->email }}</span>
                        </td>

                        <td class="py-4 px-6 text-center">
                            @if($user->role == 'admin')
                                <span class="inline-block px-2.5 py-1 bg-red-50 text-red-700 text-xs font-extrabold rounded-md border border-red-200 uppercase tracking-wide">
                                    {{ $user->role }}
                                </span>
                            @else
                                <span class="inline-block px-2.5 py-1 bg-emerald-50 text-emerald-700 text-xs font-extrabold rounded-md border border-emerald-200 uppercase tracking-wide">
                                    {{ $user->role }}
                                </span>
                            @endif
                        </td>

                        <td class="py-4 px-6 text-center">
                            @if($user->status == 'active')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-100 text-emerald-800 text-xs font-bold rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    ACTIVE
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-100 text-rose-800 text-xs font-bold rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    SUSPENDED
                                </span>
                            @endif
                        </td>

                        <td class="py-4 px-6 text-center">
                            @if($user->status == 'active')
                                <form method="POST" action="/admin/users/{{ $user->id }}/suspend" onsubmit="return confirm('Apakah Anda yakin ingin menangguhkan (suspend) anggota ini?')" class="inline">
                                    @csrf
                                    <button type="submit" 
                                        class="w-full inline-flex items-center justify-center px-4 py-2 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-transparent text-xs font-bold rounded-xl transition-all shadow-sm">
                                        Suspend Member
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="/admin/users/{{ $user->id }}/activate" onsubmit="return confirm('Apakah Anda yakin ingin mengaktifkan kembali anggota ini?')" class="inline">
                                    @csrf
                                    <button type="submit" 
                                        class="w-full inline-flex items-center justify-center px-4 py-2 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 hover:border-transparent text-xs font-bold rounded-xl transition-all shadow-sm">
                                        Aktifkan Member
                                    </button>
                                </form>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-gray-400 font-medium">
                            Tidak ada data anggota yang cocok dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@endsection