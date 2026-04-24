@extends('layouts.admin')

@section('title', 'Detail Transaksi')
@section('header', 'Detail Transaksi Peminjaman')

@section('content')
    <div x-data="{
        showApproveModal: false,
        showRejectModal: false,
        showReturnModal: false
    }">
        <div class="max-w-5xl">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm text-slate-500 mb-6">
                <a href="{{ route('admin.transactions.index') }}" class="hover:text-indigo-600 transition">
                    <i class="fas fa-home"></i>
                </a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <a href="{{ route('admin.transactions.index') }}" class="hover:text-indigo-600 transition">Transaksi</a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <span class="text-slate-800 font-medium">Detail</span>
            </nav>

            <!-- Transaction Header Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-8">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div
                                class="w-16 h-16 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center mr-5">
                                <i class="fas fa-exchange-alt text-2xl text-white"></i>
                            </div>
                            <div>
                                <p class="text-indigo-100 text-sm">Kode Transaksi</p>
                                <h2 class="text-2xl font-bold text-white font-mono">{{ substr($transaction->id, 0, 8) }}
                                </h2>
                            </div>
                        </div>
                        @php
                            $colors = [
                                'pending' => 'bg-amber-500',
                                'borrowed' => 'bg-indigo-500',
                                'returned' => 'bg-emerald-500',
                                'rejected' => 'bg-red-500',
                            ];
                            $statusLabel = [
                                'pending' => 'Menunggu',
                                'borrowed' => 'Dipinjam',
                                'returned' => 'Dikembalikan',
                                'rejected' => 'Ditolak',
                            ];
                            $color = $colors[$transaction->status] ?? 'bg-slate-500';
                            $label = $statusLabel[$transaction->status] ?? $transaction->status;
                        @endphp
                        <span class="px-5 py-2.5 {{ $color }} text-white font-bold rounded-xl shadow-lg">
                            {{ $label }}
                        </span>
                    </div>
                </div>

                <!-- Transaction Details -->
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Member Info -->
                        <div class="bg-slate-50 rounded-2xl p-6">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Informasi Anggota
                            </h4>
                            <div class="flex items-center mb-4">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($transaction->user->name ?? 'A') }}&background=6366f1&color=fff&size=128"
                                    class="w-12 h-12 rounded-xl mr-4" alt="{{ $transaction->user->name ?? '-' }}">
                                <div>
                                    <p class="font-bold text-slate-800">{{ $transaction->user->name ?? '-' }}</p>
                                    <p class="text-sm text-slate-500">{{ $transaction->user->email ?? '-' }}</p>
                                </div>
                            </div>
                            <a href="{{ route('admin.members.show', $transaction->user->id) }}"
                                class="text-indigo-600 font-semibold text-sm hover:underline">
                                Lihat Profil <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>

                        <!-- Book Info -->
                        <div class="bg-slate-50 rounded-2xl p-6">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Informasi Buku</h4>
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 bg-slate-200 rounded-xl mr-4 flex items-center justify-center">
                                    <i class="fas fa-book text-slate-500"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800">{{ $transaction->book->title ?? '-' }}</p>
                                    <p class="text-sm text-slate-500">{{ $transaction->book->author ?? '-' }}</p>
                                </div>
                            </div>
                            <a href="{{ route('admin.books.show', $transaction->book->id) }}"
                                class="text-indigo-600 font-semibold text-sm hover:underline">
                                Lihat Buku <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Dates -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                        <div class="bg-amber-50 rounded-2xl p-5 border border-amber-100">
                            <h4 class="text-xs font-bold text-amber-600 uppercase tracking-wider mb-2">Tanggal Pinjam</h4>
                            <p class="text-lg font-bold text-amber-700">{{ $transaction->borrow_date->format('d M Y') }}
                            </p>
                        </div>
                        <div class="bg-indigo-50 rounded-2xl p-5 border border-indigo-100">
                            <h4 class="text-xs font-bold text-indigo-600 uppercase tracking-wider mb-2">Jatuh Tempo</h4>
                            <p class="text-lg font-bold text-indigo-700">{{ $transaction->due_date->format('d M Y') }}</p>
                        </div>
                        <div class="bg-emerald-50 rounded-2xl p-5 border border-emerald-100">
                            <h4 class="text-xs font-bold text-emerald-600 uppercase tracking-wider mb-2">Tanggal Kembali
                            </h4>
                            <p class="text-lg font-bold text-emerald-700">
                                {{ $transaction->return_date ? $transaction->return_date->format('d M Y') : '-' }}</p>
                        </div>
                    </div>

                    <!-- Fine & Notes -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div class="bg-red-50 rounded-2xl p-5 border border-red-100">
                            <h4 class="text-xs font-bold text-red-600 uppercase tracking-wider mb-2">Denda</h4>
                            <p class="text-2xl font-bold text-red-700">
                                Rp {{ number_format($transaction->fine_amount, 0, ',', '.') }}
                            </p>
                            @if ($transaction->return_date && $transaction->return_date > $transaction->due_date)
                                <p class="text-xs text-red-500 mt-1">Terlambat
                                    {{ $transaction->return_date->diffInDays($transaction->due_date) }} hari</p>
                            @endif
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Catatan</h4>
                            <p class="text-slate-600">{{ $transaction->notes ?? 'Tidak ada catatan' }}</p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap items-center justify-between mt-8 pt-8 border-t border-slate-100">
                        <a href="{{ route('admin.transactions.index') }}"
                            class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition-all">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Kembali
                        </a>

                        <div class="flex flex-wrap space-x-3 mt-4 md:mt-0">
                            @if ($transaction->status === 'pending')
                                <button @click="showApproveModal = true"
                                    class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl transition-all">
                                    <i class="fas fa-check mr-2"></i>
                                    Setuju
                                </button>
                                <button @click="showRejectModal = true"
                                    class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl transition-all">
                                    <i class="fas fa-times mr-2"></i>
                                    Tolak
                                </button>
                            @endif

                            @if ($transaction->status === 'borrowed')
                                <button @click="showReturnModal = true"
                                    class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all">
                                    <i class="fas fa-undo mr-2"></i>
                                    Kembalikan
                                </button>
                            @endif

                            <a href="{{ route('admin.transactions.edit', $transaction->id) }}"
                                class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl transition-all">
                                <i class="fas fa-edit mr-2"></i>
                                Edit
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approve Modal -->
        <div x-show="showApproveModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div @click="showApproveModal = false" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
            <div class="relative bg-white rounded-3xl shadow-2xl p-8 max-w-md w-full">
                <div class="text-center">
                    <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check text-2xl text-emerald-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Setuju Peminjaman</h3>
                    <p class="text-slate-500 mb-6">Apakah Anda yakin ingin menyetujui peminjaman ini?</p>
                    <div class="flex space-x-3">
                        <button @click="showApproveModal = false"
                            class="flex-1 px-6 py-3 bg-slate-100 text-slate-700 font-semibold rounded-xl">Batal</button>
                        <form action="{{ route('admin.transactions.approve', $transaction->id) }}" method="POST"
                            class="flex-1">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="w-full px-6 py-3 bg-emerald-600 text-white font-semibold rounded-xl">Ya,
                                Setuju</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reject Modal -->
        <div x-show="showRejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div @click="showRejectModal = false" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
            <div class="relative bg-white rounded-3xl shadow-2xl p-8 max-w-md w-full">
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-times text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Tolak Peminjaman</h3>
                    <p class="text-slate-500 mb-6">Apakah Anda yakin ingin menolak peminjaman ini?</p>
                    <div class="flex space-x-3">
                        <button @click="showRejectModal = false"
                            class="flex-1 px-6 py-3 bg-slate-100 text-slate-700 font-semibold rounded-xl">Batal</button>
                        <form action="{{ route('admin.transactions.reject', $transaction->id) }}" method="POST"
                            class="flex-1">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="w-full px-6 py-3 bg-red-600 text-white font-semibold rounded-xl">Ya, Tolak</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Return Modal -->
        <div x-show="showReturnModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div @click="showReturnModal = false" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
            <div class="relative bg-white rounded-3xl shadow-2xl p-8 max-w-md w-full">
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-undo text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Kembalikan Buku</h3>
                    <p class="text-slate-500 mb-6">Apakah buku telah dikembalikan? Denda akan dihitung secara otomatis jika
                        terlambat.</p>
                    <div class="flex space-x-3">
                        <button @click="showReturnModal = false"
                            class="flex-1 px-6 py-3 bg-slate-100 text-slate-700 font-semibold rounded-xl">Batal</button>
                        <form action="{{ route('admin.transactions.return', $transaction->id) }}" method="POST"
                            class="flex-1">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="w-full px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl">Ya,
                                Kembalikan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
