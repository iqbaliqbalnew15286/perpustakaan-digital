@extends('layouts.admin')

@section('title', 'Kelola Anggota')
@section('header', 'Kelola Data Anggota')

@section('content')
    <div x-data="{
        search: '{{ $search ?? '' }}',
        showModal: false,
        deleteId: null
    }">
        <!-- Header Actions -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div class="flex-1 max-w-xl">
                <div class="relative">
                    <input type="text" x-model="search"
                        @input.debounce.500ms="window.location.href = '{{ route('admin.members.index') }}?search=' + search"
                        placeholder="Cari anggota berdasarkan nama, email, atau telepon..."
                        class="w-full pl-12 pr-4 py-3 bg-white border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                </div>
            </div>
            <a href="{{ route('admin.members.create') }}"
                class="inline-flex items-center justify-center space-x-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-2xl transition-all hover:shadow-lg hover:shadow-indigo-500/30 group">
                <i class="fas fa-user-plus group-hover:scale-110 transition-transform"></i>
                <span>Tambah Anggota</span>
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div
                class="bg-gradient-to-br from-violet-500 to-violet-600 rounded-3xl p-6 text-white shadow-lg shadow-violet-500/30">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-violet-100 text-sm font-medium mb-1">Total Anggota</p>
                        <h3 class="text-3xl font-bold">{{ \App\Models\User::where('role', 'user')->count() }}</h3>
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-500 text-sm font-medium mb-1">Anggota Aktif</p>
                        <h3 class="text-3xl font-bold text-slate-800">
                            {{ \App\Models\User::where('role', 'user')->whereHas('transactions', function ($q) {$q->where('status', 'borrowed');})->count() }}
                        </h3>
                    </div>
                    <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-user-check text-2xl text-emerald-500"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-500 text-sm font-medium mb-1">Pinjam Buku</p>
                        <h3 class="text-3xl font-bold text-slate-800">
                            {{ \App\Models\Transaction::where('status', 'borrowed')->count() }}
                        </h3>
                    </div>
                    <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-book-reader text-2xl text-amber-500"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-500 text-sm font-medium mb-1">Terdaftar Bulan Ini</p>
                        <h3 class="text-3xl font-bold text-slate-800">
                            {{ \App\Models\User::where('role', 'user')->whereMonth('created_at', now()->month)->count() }}
                        </h3>
                    </div>
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-calendar-plus text-2xl text-blue-500"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Members Table -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Anggota</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Kontak</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Total Pinjam
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                Bergabung</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($members as $member)
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=6366f1&color=fff&size=128"
                                            class="w-10 h-10 rounded-xl mr-3" alt="{{ $member->name }}">
                                        <div>
                                            <p class="font-bold text-slate-800">{{ $member->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $member->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-slate-600">
                                        <i class="fas fa-phone text-slate-400 mr-2"></i>
                                        {{ $member->phone ?? '-' }}
                                    </p>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center px-3 py-1 bg-amber-50 text-amber-700 rounded-full text-sm font-bold">
                                        <i class="fas fa-book mr-2 text-xs"></i>
                                        {{ $member->transactions->count() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $hasActiveBorrow = $member
                                            ->transactions()
                                            ->where('status', 'borrowed')
                                            ->exists();
                                    @endphp
                                    @if ($hasActiveBorrow)
                                        <span
                                            class="inline-flex items-center px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold">
                                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-3 py-1 bg-slate-100 text-slate-600 rounded-full text-xs font-bold">
                                            <span class="w-1.5 h-1.5 bg-slate-400 rounded-full mr-2"></span>
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <p class="text-sm text-slate-600 font-medium">
                                        {{ $member->created_at->format('d M Y') }}</p>
                                    <p class="text-xs text-slate-400">{{ $member->created_at->diffForHumans() }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('admin.members.show', $member->id) }}"
                                            class="w-9 h-9 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl flex items-center justify-center transition-all"
                                            title="Lihat Detail">
                                            <i class="fas fa-eye text-sm"></i>
                                        </a>
                                        <a href="{{ route('admin.members.edit', $member->id) }}"
                                            class="w-9 h-9 bg-indigo-50 hover:bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center transition-all"
                                            title="Edit">
                                            <i class="fas fa-edit text-sm"></i>
                                        </a>
                                        <button @click="deleteId = {{ $member->id }}; showModal = true"
                                            class="w-9 h-9 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl flex items-center justify-center transition-all"
                                            title="Hapus">
                                            <i class="fas fa-trash text-sm"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div
                                        class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-users text-3xl text-slate-400"></i>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-700 mb-2">Belum Ada Anggota</h3>
                                    <p class="text-slate-500 mb-6">Silakan tambah anggota pertama untuk memulai</p>
                                    <a href="{{ route('admin.members.create') }}"
                                        class="inline-flex items-center space-x-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition-all">
                                        <i class="fas fa-plus"></i>
                                        <span>Tambah Anggota</span>
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($members->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $members->links() }}
                </div>
            @endif
        </div>

        <!-- Delete Confirmation Modal -->
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" @click="showModal = false"
                class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

            <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                class="relative bg-white rounded-3xl shadow-2xl p-8 max-w-md w-full">
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-triangle text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Konfirmasi Hapus Anggota</h3>
                    <p class="text-slate-500 mb-6">Apakah Anda yakin ingin menghapus anggota ini? Semua data terkait akan
                        hilang.</p>
                    <div class="flex space-x-3">
                        <button @click="showModal = false"
                            class="flex-1 px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition-all">
                            Batal
                        </button>
                        <form :action="'{{ route('admin.members.index') }}/' + deleteId" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl transition-all">
                                Ya, Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
