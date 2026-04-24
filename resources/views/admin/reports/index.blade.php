@extends('layouts.admin')

@section('title', 'Laporan Perpustakaan')
@section('header', 'Laporan & Statistik')

@section('content')
    <div x-data="{
        startDate: '{{ date('Y-m-01') }}',
        endDate: '{{ date('Y-m-t') }}',
        showModal: false
    }">
        <!-- Header Actions -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Statistik Keseluruhan</h2>
                <p class="text-slate-500">Ringkasan data perpustakaan periode {{ date('F Y') }}</p>
            </div>
            <button @click="showModal = true"
                class="inline-flex items-center justify-center space-x-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-2xl transition-all hover:shadow-lg hover:shadow-indigo-500/30">
                <i class="fas fa-file-export"></i>
                <span>Export Laporan</span>
            </button>
        </div>

        <!-- Main Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
            <div
                class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-3xl p-6 text-white shadow-lg shadow-indigo-500/30">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-indigo-100 text-sm font-medium mb-1">Total Buku</p>
                        <h3 class="text-4xl font-bold">{{ number_format($stats['total_books'], 0, ',', '.') }}</h3>
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-book text-2xl"></i>
                    </div>
                </div>
            </div>
            <div
                class="bg-gradient-to-br from-violet-500 to-violet-600 rounded-3xl p-6 text-white shadow-lg shadow-violet-500/30">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-violet-100 text-sm font-medium mb-1">Total Anggota</p>
                        <h3 class="text-4xl font-bold">{{ number_format($stats['total_members'], 0, ',', '.') }}</h3>
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                </div>
            </div>
            <div
                class="bg-gradient-to-br from-amber-500 to-orange-500 rounded-3xl p-6 text-white shadow-lg shadow-amber-500/30">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-amber-100 text-sm font-medium mb-1">Total Transaksi</p>
                        <h3 class="text-4xl font-bold">{{ number_format($stats['total_transactions'], 0, ',', '.') }}</h3>
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-exchange-alt text-2xl"></i>
                    </div>
                </div>
            </div>
            <div
                class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl p-6 text-white shadow-lg shadow-emerald-500/30">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-emerald-100 text-sm font-medium mb-1">Buku Dikembalikan</p>
                        <h3 class="text-4xl font-bold">{{ number_format($stats['returned_books'], 0, ',', '.') }}</h3>
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Secondary Stats -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Transaction Status -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                <h3 class="font-bold text-slate-800 mb-6">
                    <i class="fas fa-chart-pie mr-2 text-indigo-500"></i>
                    Status Transaksi
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-amber-500 rounded-full mr-3"></div>
                            <span class="text-slate-600">Menunggu</span>
                        </div>
                        <span class="font-bold text-slate-800">{{ $stats['pending_transactions'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-indigo-500 rounded-full mr-3"></div>
                            <span class="text-slate-600">Dipinjam</span>
                        </div>
                        <span class="font-bold text-slate-800">{{ $stats['borrowed_books'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-emerald-500 rounded-full mr-3"></div>
                            <span class="text-slate-600">Dikembalikan</span>
                        </div>
                        <span class="font-bold text-slate-800">{{ $stats['returned_books'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-red-500 rounded-full mr-3"></div>
                            <span class="text-slate-600">Ditolak</span>
                        </div>
                        <span class="font-bold text-slate-800">{{ $stats['rejected_transactions'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Fines -->
            <div class="bg-gradient-to-br from-red-500 to-pink-600 rounded-3xl p-6 text-white shadow-lg shadow-red-500/30">
                <h3 class="font-bold mb-6">
                    <i class="fas fa-wallet mr-2"></i>
                    Total Denda
                </h3>
                <div class="text-center py-4">
                    <h2 class="text-4xl font-black mb-2">Rp {{ number_format($stats['total_fines'], 0, ',', '.') }}</h2>
                    <p class="text-red-100 text-sm">Akumulasi denda periode {{ date('F Y') }}</p>
                </div>
                <div class="mt-4 pt-4 border-t border-white/20">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-red-100">Rata-rata per transaksi</span>
                        <span class="font-bold">Rp
                            {{ number_format($stats['total_transactions'] > 0 ? $stats['total_fines'] / $stats['total_transactions'] : 0, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                <h3 class="font-bold text-slate-800 mb-6">
                    <i class="fas fa-bolt mr-2 text-amber-500"></i>
                    Aksi Cepat
                </h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.reports.show', 'transactions') }}?start_date={{ date('Y-m-01') }}&end_date={{ date('Y-m-t') }}"
                        class="flex items-center p-3 bg-indigo-50 hover:bg-indigo-100 rounded-xl transition-colors">
                        <div class="w-10 h-10 bg-indigo-500 rounded-lg flex items-center justify-center text-white mr-3">
                            <i class="fas fa-list"></i>
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 text-sm">Laporan Transaksi</p>
                            <p class="text-xs text-slate-500">Bulan ini</p>
                        </div>
                    </a>
                    <a href="{{ route('admin.reports.show', 'books') }}?start_date={{ date('Y-m-01') }}&end_date={{ date('Y-m-t') }}"
                        class="flex items-center p-3 bg-emerald-50 hover:bg-emerald-100 rounded-xl transition-colors">
                        <div class="w-10 h-10 bg-emerald-500 rounded-lg flex items-center justify-center text-white mr-3">
                            <i class="fas fa-book"></i>
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 text-sm">Laporan Buku</p>
                            <p class="text-xs text-slate-500">Koleksi lengkap</p>
                        </div>
                    </a>
                    <a href="{{ route('admin.reports.show', 'members') }}?start_date={{ date('Y-m-01') }}&end_date={{ date('Y-m-t') }}"
                        class="flex items-center p-3 bg-violet-50 hover:bg-violet-100 rounded-xl transition-colors">
                        <div class="w-10 h-10 bg-violet-500 rounded-lg flex items-center justify-center text-white mr-3">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 text-sm">Laporan Anggota</p>
                            <p class="text-xs text-slate-500">Data anggota</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Popular Books -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden mb-8">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-800">
                    <i class="fas fa-fire mr-2 text-orange-500"></i>
                    Buku Paling Populer
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50">
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Rank</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Judul Buku</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Kategori</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                Total Dipinjam</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($popularBooks as $index => $book)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <span
                                        class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm
                                @if ($index === 0) bg-amber-100 text-amber-700
                                @elseif($index === 1) bg-slate-200 text-slate-600
                                @elseif($index === 2) bg-orange-100 text-orange-700
                                @else bg-slate-100 text-slate-500 @endif">
                                        {{ $index + 1 }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-slate-800">{{ $book->title }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-full text-xs font-semibold">
                                        {{ $book->category->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="font-bold text-indigo-600">{{ $book->transactions_count }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                    Belum ada data buku yang dipinjam
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-800">
                    <i class="fas fa-clock mr-2 text-blue-500"></i>
                    Transaksi Terbaru
                </h3>
                <a href="{{ route('admin.transactions.index') }}"
                    class="text-sm font-bold text-indigo-600 hover:underline">
                    Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50">
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Anggota</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Buku</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Tanggal Pinjam
                            </th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($recentTransactions as $transaction)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($transaction->user->name ?? 'A') }}&background=6366f1&color=fff&size=64"
                                            class="w-8 h-8 rounded-lg mr-3" alt="{{ $transaction->user->name ?? '-' }}">
                                        <span
                                            class="font-semibold text-slate-700">{{ $transaction->user->name ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $transaction->book->title ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $transaction->borrow_date->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $colors = [
                                            'pending' => 'bg-amber-100 text-amber-700',
                                            'borrowed' => 'bg-indigo-100 text-indigo-700',
                                            'returned' => 'bg-emerald-100 text-emerald-700',
                                            'rejected' => 'bg-red-100 text-red-700',
                                        ];
                                    @endphp
                                    <span
                                        class="px-3 py-1 text-xs font-bold uppercase rounded-full {{ $colors[$transaction->status] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ $transaction->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                    Belum ada transaksi
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Export Modal -->
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div @click="showModal = false" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
            <div class="relative bg-white rounded-3xl shadow-2xl p-8 max-w-lg w-full">
                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-export text-2xl text-indigo-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800">Export Laporan</h3>
                    <p class="text-slate-500">Pilih periode laporan yang ingin di-export</p>
                </div>

                <form action="{{ route('admin.reports.export', 'general') }}" method="GET">
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-slate-700 mb-3">Pilih Jenis Laporan</label>
                        <select name="type"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                            <option value="transactions">Laporan Transaksi</option>
                            <option value="books">Laporan Buku</option>
                            <option value="members">Laporan Anggota</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-3">Tanggal Mulai</label>
                            <input type="date" x-model="startDate" name="start_date"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-3">Tanggal Selesai</label>
                            <input type="date" x-model="endDate" name="end_date"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <button type="button" @click="showModal = false"
                            class="flex-1 px-6 py-3 bg-slate-100 text-slate-700 font-semibold rounded-xl">Batal</button>
                        <button type="submit"
                            class="flex-1 px-6 py-3 bg-indigo-600 text-white font-semibold rounded-xl">Export PDF</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
