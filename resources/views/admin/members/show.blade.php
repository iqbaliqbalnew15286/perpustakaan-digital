@extends('layouts.admin')

@section('title', 'Detail Anggota')
@section('header', 'Detail Data Anggota')

@section('content')
    <div x-data="{ showDeleteModal: false }">
        <div class="max-w-5xl">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm text-slate-500 mb-6">
                <a href="{{ route('admin.members.index') }}" class="hover:text-indigo-600 transition">
                    <i class="fas fa-home"></i>
                </a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <a href="{{ route('admin.members.index') }}" class="hover:text-indigo-600 transition">Anggota</a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <span class="text-slate-800 font-medium">{{ $member->name }}</span>
            </nav>

            <!-- Profile Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-violet-500 to-purple-600 p-8">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=ffffff&color=6366f1&size=128"
                                class="w-20 h-20 rounded-2xl mr-5 border-4 border-white/30 shadow-lg"
                                alt="{{ $member->name }}">
                            <div>
                                <h2 class="text-2xl font-bold text-white">{{ $member->name }}</h2>
                                <p class="text-violet-100 text-sm">
                                    <i class="fas fa-envelope mr-2"></i>
                                    {{ $member->email }}
                                </p>
                                <div class="flex items-center mt-2 space-x-4">
                                    @if ($member->phone)
                                        <span class="text-xs text-violet-200 bg-white/20 px-3 py-1 rounded-full">
                                            <i class="fas fa-phone mr-1"></i>
                                            {{ $member->phone }}
                                        </span>
                                    @endif
                                    <span class="text-xs text-violet-200 bg-white/20 px-3 py-1 rounded-full">
                                        <i class="fas fa-calendar mr-1"></i>
                                        Bergabung {{ $member->created_at->format('d M Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('admin.members.edit', $member->id) }}"
                                class="px-5 py-2.5 bg-white/20 hover:bg-white/30 text-white font-semibold rounded-xl transition-all backdrop-blur">
                                <i class="fas fa-edit mr-2"></i>
                                Edit
                            </a>
                            <button @click="showDeleteModal = true"
                                class="px-5 py-2.5 bg-red-500/20 hover:bg-red-500/40 text-white font-semibold rounded-xl transition-all backdrop-blur">
                                <i class="fas fa-trash mr-2"></i>
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Member Details -->
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-slate-50 rounded-2xl p-5">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Alamat</h4>
                            <p class="text-slate-700 font-medium">
                                {{ $member->address ?? 'Alamat belum diisi' }}
                            </p>
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-5">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Status</h4>
                            @php
                                $hasActiveBorrow = $member->transactions()->where('status', 'borrowed')->exists();
                            @endphp
                            @if ($hasActiveBorrow)
                                <span
                                    class="inline-flex items-center px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-sm font-bold">
                                    <span class="w-2 h-2 bg-emerald-500 rounded-full mr-2"></span>
                                    Aktif Meminjam
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-3 py-1 bg-slate-200 text-slate-600 rounded-full text-sm font-bold">
                                    <span class="w-2 h-2 bg-slate-500 rounded-full mr-2"></span>
                                    Tidak Aktif
                                </span>
                            @endif
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-5">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Total Transaksi</h4>
                            <p class="text-slate-700 font-bold text-2xl">{{ $member->transactions->count() }}</p>
                            <p class="text-xs text-slate-500">transaksi keseluruhan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transaction History -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800">
                        <i class="fas fa-history mr-2 text-violet-500"></i>
                        Riwayat Transaksi
                    </h3>
                    <span class="text-sm font-semibold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                        {{ $member->transactions->count() }} transaksi
                    </span>
                </div>

                @if ($member->transactions->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Buku
                                    </th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Tanggal
                                        Pinjam</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Jatuh
                                        Tempo</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Tanggal
                                        Kembali</th>
                                    <th
                                        class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                        Status</th>
                                    <th
                                        class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                        Denda</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach ($member->transactions as $transaction)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <div
                                                    class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center mr-3">
                                                    <i class="fas fa-book text-slate-400"></i>
                                                </div>
                                                <span
                                                    class="font-semibold text-slate-800">{{ $transaction->book->title }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">
                                            {{ $transaction->borrow_date->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">
                                            {{ $transaction->due_date->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">
                                            {{ $transaction->return_date ? $transaction->return_date->format('d M Y') : '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @php
                                                $colors = [
                                                    'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                                    'borrowed' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
                                                    'returned' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                                    'rejected' => 'bg-red-100 text-red-700 border-red-200',
                                                ];
                                                $statusLabel = [
                                                    'pending' => 'Menunggu',
                                                    'borrowed' => 'Dipinjam',
                                                    'returned' => 'Kembali',
                                                    'rejected' => 'Ditolak',
                                                ];
                                                $color = $colors[$transaction->status] ?? 'bg-slate-100 text-slate-700';
                                                $label = $statusLabel[$transaction->status] ?? $transaction->status;
                                            @endphp
                                            <span
                                                class="px-3 py-1 text-xs font-bold uppercase rounded-full border {{ $color }}">
                                                {{ $label }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if ($transaction->fine_amount > 0)
                                                <span class="text-red-600 font-bold">Rp
                                                    {{ number_format($transaction->fine_amount, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-slate-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-book-reader text-2xl text-slate-400"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-700 mb-2">Belum Ada Transaksi</h3>
                        <p class="text-slate-500">Anggota ini belum pernah melakukan peminjaman buku.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div x-show="showDeleteModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" @click="showDeleteModal = false"
                class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

            <div x-show="showDeleteModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                class="relative bg-white rounded-3xl shadow-2xl p-8 max-w-md w-full">
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-triangle text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Konfirmasi Hapus Anggota</h3>
                    <p class="text-slate-500 mb-6">
                        Apakah Anda yakin ingin menghapus anggota <strong>"{{ $member->name }}"</strong>?
                        @if ($member->transactions()->whereIn('status', ['pending', 'borrowed'])->exists())
                            <br><span class="text-red-500 text-sm">Anggota ini masih memiliki transaksi aktif.</span>
                        @else
                            <br>Tindakan ini tidak dapat dibatalkan.
                        @endif
                    </p>
                    <div class="flex space-x-3">
                        <button @click="showDeleteModal = false"
                            class="flex-1 px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition-all">
                            Batal
                        </button>
                        @if (!$member->transactions()->whereIn('status', ['pending', 'borrowed'])->exists())
                            <form action="{{ route('admin.members.destroy', $member->id) }}" method="POST"
                                class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl transition-all">
                                    Ya, Hapus
                                </button>
                            </form>
                        @else
                            <button disabled
                                class="flex-1 px-6 py-3 bg-slate-300 text-slate-500 font-semibold rounded-xl cursor-not-allowed">
                                Tidak Bisa Hapus
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
