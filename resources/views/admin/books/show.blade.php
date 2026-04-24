@extends('layouts.admin')

@section('title', 'Detail Buku')
@section('header', 'Detail Buku')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.books.index') }}"
            class="inline-flex items-center space-x-2 text-slate-600 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Daftar Buku</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Book Info Card -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Main Info -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                <div class="flex items-start justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 mb-2">{{ $book->title }}</h2>
                        <div class="flex items-center space-x-4">
                            <span class="px-3 py-1 bg-violet-100 text-violet-700 rounded-full text-sm font-semibold">
                                {{ $book->category->name ?? '-' }}
                            </span>
                            @if ($book->stock > 0)
                                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-sm font-semibold">
                                    Tersedia
                                </span>
                            @else
                                <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-semibold">
                                    Habis
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.books.edit', $book->id) }}"
                            class="w-10 h-10 bg-indigo-50 hover:bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center transition-all">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-10 h-10 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl flex items-center justify-center transition-all">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <div class="p-4 bg-slate-50 rounded-xl">
                        <p class="text-xs text-slate-500 mb-1">Penulis</p>
                        <p class="font-bold text-slate-800">{{ $book->author }}</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl">
                        <p class="text-xs text-slate-500 mb-1">Penerbit</p>
                        <p class="font-bold text-slate-800">{{ $book->publisher ?? '-' }}</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl">
                        <p class="text-xs text-slate-500 mb-1">Tahun</p>
                        <p class="font-bold text-slate-800">{{ $book->publication_year ?? '-' }}</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-xl">
                        <p class="text-xs text-slate-500 mb-1">ISBN</p>
                        <p class="font-bold text-slate-800">{{ $book->isbn }}</p>
                    </div>
                </div>

                @if ($book->description)
                    <div class="mb-6">
                        <h3 class="font-bold text-slate-800 mb-2">Deskripsi</h3>
                        <p class="text-slate-600 leading-relaxed">{{ $book->description }}</p>
                    </div>
                @endif

                @if ($book->rack_location)
                    <div>
                        <h3 class="font-bold text-slate-800 mb-2">Lokasi Rak</h3>
                        <p class="text-slate-600">{{ $book->rack_location }}</p>
                    </div>
                @endif
            </div>

            <!-- Transaction History -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h3 class="font-bold text-slate-800">Riwayat Peminjaman</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50">
                                <th class="px-6 py-3 text-xs font-bold text-slate-500 uppercase">Anggota</th>
                                <th class="px-6 py-3 text-xs font-bold text-slate-500 uppercase">Tanggal Pinjam</th>
                                <th class="px-6 py-3 text-xs font-bold text-slate-500 uppercase">Jatuh Tempo</th>
                                <th class="px-6 py-3 text-xs font-bold text-slate-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($book->transactions as $transaction)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div
                                                class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-xs font-bold mr-2">
                                                {{ substr($transaction->user->name ?? '?', 0, 1) }}
                                            </div>
                                            <span
                                                class="font-medium text-slate-700">{{ $transaction->user->name ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $transaction->borrow_date->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $transaction->due_date->format('d M Y') }}</td>
                                    <td class="px-6 py-4">
                                        @php
                                            $colors = [
                                                'pending' => 'bg-amber-100 text-amber-700',
                                                'borrowed' => 'bg-indigo-100 text-indigo-700',
                                                'returned' => 'bg-emerald-100 text-emerald-700',
                                                'rejected' => 'bg-red-100 text-red-700',
                                            ];
                                            $statusLabel = [
                                                'pending' => 'Menunggu',
                                                'borrowed' => 'Dipinjam',
                                                'returned' => 'Kembali',
                                                'rejected' => 'Ditolak',
                                            ];
                                        @endphp
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-bold {{ $colors[$transaction->status] ?? 'bg-slate-100 text-slate-700' }}">
                                            {{ $statusLabel[$transaction->status] ?? $transaction->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-slate-500">
                                        Belum ada riwayat peminjaman
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Cover Image -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                <h3 class="font-bold text-slate-800 mb-4">Cover Buku</h3>
                <div class="aspect-[3/4] bg-slate-100 rounded-xl overflow-hidden flex items-center justify-center">
                    @if ($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                            class="w-full h-full object-cover">
                    @else
                        <i class="fas fa-book text-6xl text-slate-300"></i>
                    @endif
                </div>
            </div>

            <!-- Stock Info -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                <h3 class="font-bold text-slate-800 mb-4">Informasi Stok</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-600">Total Stok</span>
                        <span class="font-bold text-slate-800 text-xl">{{ $book->stock }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-600">Tersedia</span>
                        <span class="font-bold text-emerald-600 text-xl">{{ $book->stock }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-600">Dipinjam</span>
                        <span
                            class="font-bold text-indigo-600 text-xl">{{ $book->transactions()->where('status', 'borrowed')->count() }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div
                class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-3xl shadow-lg shadow-indigo-500/30 p-6 text-white">
                <h3 class="font-bold mb-4">Aksi Cepat</h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.books.edit', $book->id) }}"
                        class="flex items-center space-x-3 p-3 bg-white/20 hover:bg-white/30 rounded-xl transition-all">
                        <i class="fas fa-edit"></i>
                        <span>Edit Buku</span>
                    </a>
                    <a href="{{ route('admin.transactions.create') }}"
                        class="flex items-center space-x-3 p-3 bg-white/20 hover:bg-white/30 rounded-xl transition-all">
                        <i class="fas fa-plus-circle"></i>
                        <span>Pinjamkan Buku</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
