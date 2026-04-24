@extends('layouts.admin')

@section('title', 'Detail Laporan')
@section('header', 'Laporan ' . ucfirst($type))

@section('content')
    <div x-data="{ startDate: '{{ $startDate }}', endDate: '{{ $endDate }}' }">
        <div class="max-w-6xl">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm text-slate-500 mb-6">
                <a href="{{ route('admin.reports.index') }}" class="hover:text-indigo-600 transition">
                    <i class="fas fa-home"></i>
                </a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <a href="{{ route('admin.reports.index') }}" class="hover:text-indigo-600 transition">Laporan</a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <span class="text-slate-800 font-medium">{{ ucfirst($type) }}</span>
            </nav>

            <!-- Filter Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 mb-8">
                <form method="GET" class="flex flex-col md:flex-row items-end gap-4">
                    <input type="hidden" name="type" value="{{ $type }}">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-slate-600 mb-2">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ $startDate }}"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-slate-600 mb-2">Tanggal Selesai</label>
                        <input type="date" name="end_date" value="{{ $endDate }}"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    </div>
                    <button type="submit"
                        class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl transition-all">
                        <i class="fas fa-filter mr-2"></i>
                        Filter
                    </button>
                    <a href="{{ route('admin.reports.show', $type) }}"
                        class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition-all">
                        Reset
                    </a>
                </form>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-3xl p-6 text-white shadow-lg">
                    <p class="text-indigo-100 text-sm font-medium">Total Transaksi</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $transactions->count() }}</h3>
                </div>
                <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-3xl p-6 text-white shadow-lg">
                    <p class="text-emerald-100 text-sm font-medium">Dikembalikan</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $transactions->where('status', 'returned')->count() }}</h3>
                </div>
                <div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-3xl p-6 text-white shadow-lg">
                    <p class="text-amber-100 text-sm font-medium">Dipinjam</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $transactions->where('status', 'borrowed')->count() }}</h3>
                </div>
                <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-3xl p-6 text-white shadow-lg">
                    <p class="text-red-100 text-sm font-medium">Total Denda</p>
                    <h3 class="text-3xl font-bold mt-2">Rp
                        {{ number_format($transactions->sum('fine_amount'), 0, ',', '.') }}</h3>
                </div>
            </div>

            <!-- Transactions Table -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800">
                        <i class="fas fa-list mr-2 text-indigo-500"></i>
                        Detail Transaksi
                    </h3>
                    <span class="text-sm font-semibold text-slate-500">
                        {{ $transactions->count() }} data
                    </span>
                </div>

                @if ($transactions->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Kode
                                    </th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Anggota
                                    </th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Buku
                                    </th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Pinjam
                                    </th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Jatuh
                                        Tempo</th>
                                    <th
                                        class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                        Status</th>
                                    <th
                                        class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                        Denda</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach ($transactions as $transaction)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-6 py-4">
                                            <span class="font-mono text-xs text-slate-600 bg-slate-100 px-2 py-1 rounded">
                                                {{ substr($transaction->id, 0, 8) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($transaction->user->name ?? 'A') }}&background=6366f1&color=fff&size=64"
                                                    class="w-8 h-8 rounded-lg mr-3" alt="{{ $transaction->user->name }}">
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
                                        <td class="px-6 py-4 text-slate-600">
                                            {{ $transaction->due_date->format('d M Y') }}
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
                                                class="px-3 py-1 text-xs font-bold uppercase rounded-full {{ $colors[$transaction->status] ?? 'bg-slate-100' }}">
                                                {{ $transaction->status }}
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
                            <i class="fas fa-inbox text-2xl text-slate-400"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-700 mb-2">Tidak Ada Data</h3>
                        <p class="text-slate-500">Tidak ada transaksi pada periode yang dipilih.</p>
                    </div>
                @endif
            </div>

            <!-- Back Button -->
            <div class="mt-6">
                <a href="{{ route('admin.reports.index') }}"
                    class="inline-flex items-center space-x-2 px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition-all">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Laporan</span>
                </a>
            </div>
        </div>
    </div>
@endsection
