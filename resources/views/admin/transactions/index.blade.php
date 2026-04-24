@extends('layouts.admin')

@section('title', 'Kelola Transaksi')
@section('header', 'Kelola Sirkulasi Buku')

@section('content')
    <div x-data="{
        search: '',
        statusFilter: '{{ $status ?? '' }}',
        showModal: false,
        actionType: '',
        transactionId: null
    }">
        <!-- Header Actions -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div class="flex-1 flex items-center space-x-4">
                <div class="relative flex-1 max-w-md">
                    <input type="text" placeholder="Cari transaksi..."
                        class="w-full pl-12 pr-4 py-3 bg-white border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                </div>
                <select x-model="statusFilter"
                    @change="window.location.href = '{{ route('admin.transactions.index') }}?status=' + statusFilter"
                    class="px-4 py-3 bg-white border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                    <option value="">Semua Status</option>
                    <option value="pending">Menunggu</option>
                    <option value="borrowed">Dipinjam</option>
                    <option value="returned">Dikembalikan</option>
                    <option value="rejected">Ditolak</option>
                </select>
            </div>
            <a href="{{ route('admin.transactions.create') }}"
                class="inline-flex items-center justify-center space-x-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-2xl transition-all hover:shadow-lg hover:shadow-indigo-500/30 group">
                <i class="fas fa-plus group-hover:scale-110 transition-transform"></i>
                <span>Pinjam Baru</span>
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div
                class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-3xl p-6 text-white shadow-lg shadow-amber-500/30">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-amber-100 text-sm font-medium mb-1">Menunggu</p>
                        <h3 class="text-3xl font-bold">{{ \App\Models\Transaction::where('status', 'pending')->count() }}
                        </h3>
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-clock text-2xl"></i>
                    </div>
                </div>
            </div>
            <div
                class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-3xl p-6 text-white shadow-lg shadow-indigo-500/30">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-indigo-100 text-sm font-medium mb-1">Dipinjam</p>
                        <h3 class="text-3xl font-bold">{{ \App\Models\Transaction::where('status', 'borrowed')->count() }}
                        </h3>
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-book-reader text-2xl"></i>
                    </div>
                </div>
            </div>
            <div
                class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-3xl p-6 text-white shadow-lg shadow-emerald-500/30">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-emerald-100 text-sm font-medium mb-1">Dikembalikan</p>
                        <h3 class="text-3xl font-bold">{{ \App\Models\Transaction::where('status', 'returned')->count() }}
                        </h3>
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-500 text-sm font-medium mb-1">Total Denda</p>
                        <h3 class="text-2xl font-bold text-slate-800">Rp
                            {{ number_format(\App\Models\Transaction::where('status', 'returned')->sum('fine_amount'), 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-wallet text-2xl text-red-500"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Kode</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Anggota</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Buku</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Tanggal</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                Denda</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($transactions as $transaction)
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="px-6 py-4">
                                    <span class="font-mono text-sm text-slate-600 bg-slate-100 px-2 py-1 rounded">
                                        {{ substr($transaction->id, 0, 8) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($transaction->user->name ?? 'A') }}&background=6366f1&color=fff&size=64"
                                            class="w-8 h-8 rounded-lg mr-3" alt="{{ $transaction->user->name ?? '-' }}">
                                        <span
                                            class="font-semibold text-slate-800">{{ $transaction->user->name ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-medium text-slate-700">{{ $transaction->book->title ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-slate-600">
                                        <i class="fas fa-calendar-alt mr-2 text-slate-400"></i>
                                        {{ $transaction->borrow_date->format('d M Y') }}
                                    </p>
                                    <p class="text-xs text-slate-400">
                                        Jatuh tempo: {{ $transaction->due_date->format('d M Y') }}
                                    </p>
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
                                        <span class="text-red-600 font-bold text-sm">Rp
                                            {{ number_format($transaction->fine_amount, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('admin.transactions.show', $transaction->id) }}"
                                            class="w-9 h-9 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl flex items-center justify-center transition-all"
                                            title="Lihat Detail">
                                            <i class="fas fa-eye text-sm"></i>
                                        </a>
                                        @if ($transaction->status === 'pending')
                                            <button
                                                @click="actionType = 'approve'; transactionId = '{{ $transaction->id }}'; showModal = true"
                                                class="w-9 h-9 bg-emerald-50 hover:bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center transition-all"
                                                title="Setuju">
                                                <i class="fas fa-check text-sm"></i>
                                            </button>
                                            <button
                                                @click="actionType = 'reject'; transactionId = '{{ $transaction->id }}'; showModal = true"
                                                class="w-9 h-9 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl flex items-center justify-center transition-all"
                                                title="Tolak">
                                                <i class="fas fa-times text-sm"></i>
                                            </button>
                                        @endif
                                        @if ($transaction->status === 'borrowed')
                                            <button
                                                @click="actionType = 'return'; transactionId = '{{ $transaction->id }}'; showModal = true"
                                                class="w-9 h-9 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center transition-all"
                                                title="Kembalikan">
                                                <i class="fas fa-undo text-sm"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div
                                        class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-exchange-alt text-3xl text-slate-400"></i>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-700 mb-2">Belum Ada Transaksi</h3>
                                    <p class="text-slate-500 mb-6">Transaksi peminjaman akan muncul di sini</p>
                                    <a href="{{ route('admin.transactions.create') }}"
                                        class="inline-flex items-center space-x-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition-all">
                                        <i class="fas fa-plus"></i>
                                        <span>Buat Transaksi</span>
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($transactions->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>

        <!-- Action Confirmation Modal -->
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" @click="showModal = false"
                class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

            <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                class="relative bg-white rounded-3xl shadow-2xl p-8 max-w-md w-full">
                <div class="text-center">
                    <!-- Approve Icon -->
                    <div x-show="actionType === 'approve'"
                        class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check text-2xl text-emerald-600"></i>
                    </div>
                    <!-- Reject Icon -->
                    <div x-show="actionType === 'reject'"
                        class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-times text-2xl text-red-600"></i>
                    </div>
                    <!-- Return Icon -->
                    <div x-show="actionType === 'return'"
                        class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-undo text-2xl text-blue-600"></i>
                    </div>

                    <h3 x-show="actionType === 'approve'" class="text-xl font-bold text-slate-800 mb-2">Setuju Peminjaman
                    </h3>
                    <h3 x-show="actionType === 'reject'" class="text-xl font-bold text-slate-800 mb-2">Tolak Peminjaman
                    </h3>
                    <h3 x-show="actionType === 'return'" class="text-xl font-bold text-slate-800 mb-2">Kembalikan Buku
                    </h3>

                    <p x-show="actionType === 'approve'" class="text-slate-500 mb-6">Apakah Anda yakin ingin menyetujui
                        peminjaman ini?</p>
                    <p x-show="actionType === 'reject'" class="text-slate-500 mb-6">Apakah Anda yakin ingin menolak
                        peminjaman ini?</p>
                    <p x-show="actionType === 'return'" class="text-slate-500 mb-6">Apakah buku telah dikembalikan? Denda
                        akan dihitung secara otomatis jika terlambat.</p>

                    <div class="flex space-x-3">
                        <button @click="showModal = false"
                            class="flex-1 px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition-all">
                            Batal
                        </button>
                        <form x-show="actionType === 'approve'"
                            :action="'/admin/transactions/' + transactionId + '/approve'" method="POST" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="w-full px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl transition-all">
                                Ya, Setuju
                            </button>
                        </form>
                        <form x-show="actionType === 'reject'" :action="'/admin/transactions/' + transactionId + '/reject'"
                            method="POST" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="w-full px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl transition-all">
                                Ya, Tolak
                            </button>
                        </form>
                        <form x-show="actionType === 'return'" :action="'/admin/transactions/' + transactionId + '/return'"
                            method="POST" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all">
                                Ya, Kembalikan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
