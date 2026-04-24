@extends('layouts.user')

@section('title', 'Dashboard')

@section('content')
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-3xl p-8 mb-8 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>

        <div class="relative z-10">
            <h1 class="text-3xl font-bold mb-2">Halo, {{ auth()->user()->name ?? 'Anggota' }}! 👋</h1>
            <p class="text-blue-100">Selamat datang di dashboard perpustakaan digital Anda</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Borrowed Books -->
        <div
            class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-all hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-book-reader text-blue-600 text-xl"></i>
                </div>
                <span class="text-xs font-medium px-2 py-1 bg-blue-50 text-blue-600 rounded-full">Dipinjam</span>
            </div>
            <p class="text-3xl font-bold text-slate-800">{{ $stats['borrowed_books'] }}</p>
            <p class="text-sm text-slate-500">Sedang Dipinjam</p>
        </div>

        <!-- Pending Requests -->
        <div
            class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-all hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-yellow-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
                <span class="text-xs font-medium px-2 py-1 bg-yellow-50 text-yellow-600 rounded-full">Menunggu</span>
            </div>
            <p class="text-3xl font-bold text-slate-800">{{ $stats['pending_requests'] }}</p>
            <p class="text-sm text-slate-500">Menunggu Persetujuan</p>
        </div>

        <!-- Returned Books -->
        <div
            class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-all hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <span class="text-xs font-medium px-2 py-1 bg-green-50 text-green-600 rounded-full">Selesai</span>
            </div>
            <p class="text-3xl font-bold text-slate-800">{{ $stats['returned_books'] }}</p>
            <p class="text-sm text-slate-500">Sudah Dikembalikan</p>
        </div>

        <!-- Total Fines -->
        <div
            class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-all hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-red-600 text-xl"></i>
                </div>
                <span class="text-xs font-medium px-2 py-1 bg-red-50 text-red-600 rounded-full">Denda</span>
            </div>
            <p class="text-3xl font-bold text-red-600">Rp {{ number_format($stats['total_fines'], 0, ',', '.') }}</p>
            <p class="text-sm text-slate-500">Total Denda</p>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid lg:grid-cols-2 gap-8">
        <!-- Available Books -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Buku Tersedia</h3>
                    <p class="text-sm text-slate-500">Jelajahi koleksi buku terbaru</p>
                </div>
                <a href="{{ route('user.books.index') }}"
                    class="text-sm font-medium text-blue-600 hover:text-blue-700 flex items-center">
                    Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="p-6">
                @if ($availableBooks->count() > 0)
                    <div class="grid grid-cols-2 gap-4">
                        @foreach ($availableBooks as $book)
                            <div class="group p-4 bg-slate-50 rounded-xl hover:bg-blue-50 transition-all cursor-pointer">
                                <div class="flex items-start space-x-3">
                                    <div
                                        class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center text-white flex-shrink-0">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h4
                                            class="font-semibold text-sm text-slate-800 truncate group-hover:text-blue-600 transition">
                                            {{ $book->title }}</h4>
                                        <p class="text-xs text-slate-500 truncate">{{ $book->author }}</p>
                                        <p class="text-xs font-medium text-green-600 mt-1">{{ $book->available_stock }}
                                            tersedia</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-book-open text-2xl text-slate-400"></i>
                        </div>
                        <p class="text-slate-500">Belum ada buku tersedia</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Riwayat Terbaru</h3>
                    <p class="text-sm text-slate-500">Aktivitas peminjaman Anda</p>
                </div>
                <a href="{{ route('user.my-loans') }}"
                    class="text-sm font-medium text-blue-600 hover:text-blue-700 flex items-center">
                    Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentTransactions as $transaction)
                    <div class="p-4 flex items-center justify-between hover:bg-slate-50 transition">
                        <div class="flex items-center space-x-3">
                            <div
                                class="w-10 h-10 rounded-xl flex items-center justify-center
                                @switch($transaction->status)
                                    @case('pending') bg-yellow-100 text-yellow-600 @break
                                    @case('borrowed') bg-blue-100 text-blue-600 @break
                                    @case('returned') bg-green-100 text-green-600 @break
                                    @case('rejected') bg-red-100 text-red-600 @break
                                    @default bg-slate-100 text-slate-600 @break
                                @endswitch">
                                @switch($transaction->status)
                                    @case('pending')
                                        <i class="fas fa-clock"></i>
                                    @break

                                    @case('borrowed')
                                        <i class="fas fa-book"></i>
                                    @break

                                    @case('returned')
                                        <i class="fas fa-check"></i>
                                    @break

                                    @case('rejected')
                                        <i class="fas fa-times"></i>
                                    @break

                                    @default
                                        <i class="fas fa-book"></i>
                                    @break
                                @endswitch
                            </div>
                            <div>
                                <p class="font-medium text-slate-800">{{ $transaction->book->title ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $transaction->borrow_date->format('d M Y') }}</p>
                            </div>
                        </div>
                        @switch($transaction->status)
                            @case('pending')
                                <span
                                    class="text-xs font-medium px-3 py-1.5 rounded-full bg-yellow-100 text-yellow-700">Menunggu</span>
                            @break

                            @case('borrowed')
                                <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-blue-100 text-blue-700">Dipinjam</span>
                            @break

                            @case('returned')
                                <span
                                    class="text-xs font-medium px-3 py-1.5 rounded-full bg-green-100 text-green-700">Kembali</span>
                            @break

                            @case('rejected')
                                <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-red-100 text-red-700">Ditolak</span>
                            @break
                        @endswitch
                    </div>
                    @empty
                        <div class="p-8 text-center">
                            <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-inbox text-2xl text-slate-400"></i>
                            </div>
                            <p class="text-slate-500">Belum ada transaksi</p>
                            <a href="{{ route('user.books.index') }}"
                                class="inline-block mt-4 text-sm font-medium text-blue-600 hover:text-blue-700">
                                Jelajahi Buku →
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8 bg-gradient-to-r from-slate-800 to-slate-900 rounded-2xl p-8 text-white">
            <h3 class="text-lg font-bold mb-6">Aksi Cepat</h3>
            <div class="grid sm:grid-cols-3 gap-4">
                <a href="{{ route('user.books.index') }}"
                    class="flex items-center space-x-3 p-4 bg-white/10 rounded-xl hover:bg-white/20 transition">
                    <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-search"></i>
                    </div>
                    <div>
                        <p class="font-semibold">Cari Buku</p>
                        <p class="text-xs text-slate-300">Jelajahi koleksi</p>
                    </div>
                </a>
                <a href="{{ route('user.my-loans') }}"
                    class="flex items-center space-x-3 p-4 bg-white/10 rounded-xl hover:bg-white/20 transition">
                    <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-list"></i>
                    </div>
                    <div>
                        <p class="font-semibold">Pinjaman Saya</p>
                        <p class="text-xs text-slate-300">Lihat status</p>
                    </div>
                </a>
                <a href="{{ route('user.profile.edit') }}"
                    class="flex items-center space-x-3 p-4 bg-white/10 rounded-xl hover:bg-white/20 transition">
                    <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-user-cog"></i>
                    </div>
                    <div>
                        <p class="font-semibold">Pengaturan</p>
                        <p class="text-xs text-slate-300">Kelola profil</p>
                    </div>
                </a>
            </div>
        </div>
    @endsection
