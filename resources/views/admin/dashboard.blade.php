@extends('layouts.admin')

@section('title', 'Dashboard Panel')
@section('header', 'Ringkasan Statistik')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-8 mb-10">
    @php
        $cards = [
            ['label' => 'Koleksi Buku', 'value' => $stats['total_books'], 'icon' => 'fa-book-open', 'grad' => 'from-blue-600 to-cyan-500', 'shadow' => 'shadow-blue-200'],
            ['label' => 'Total Kategori', 'value' => $stats['total_categories'], 'icon' => 'fa-shapes', 'grad' => 'from-emerald-600 to-teal-400', 'shadow' => 'shadow-emerald-200'],
            ['label' => 'Anggota Aktif', 'value' => $stats['total_members'], 'icon' => 'fa-user-astronaut', 'grad' => 'from-indigo-600 to-purple-500', 'shadow' => 'shadow-indigo-200'],
            ['label' => 'Total Sirkulasi', 'value' => $stats['total_transactions'], 'icon' => 'fa-sync-alt', 'grad' => 'from-orange-500 to-amber-400', 'shadow' => 'shadow-orange-200'],
        ];
    @endphp

    @foreach($cards as $card)
    <div class="group relative bg-white p-1 rounded-[2.5rem] transition-all duration-500 hover:-translate-y-2">
        <div class="bg-white rounded-[2.3rem] p-7 shadow-sm border border-slate-100 flex flex-col h-full relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-gradient-to-br {{ $card['grad'] }} opacity-[0.03] rounded-full blur-2xl group-hover:opacity-10 transition-opacity"></div>

            <div class="flex items-center justify-between mb-5">
                <div class="w-14 h-14 bg-gradient-to-br {{ $card['grad'] }} rounded-2xl flex items-center justify-center text-white text-xl shadow-lg {{ $card['shadow'] }} group-hover:rotate-6 transition-transform duration-500">
                    <i class="fas {{ $card['icon'] }}"></i>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 group-hover:text-blue-600 transition-colors">Data Live</span>
                </div>
            </div>

            <p class="text-sm font-bold text-slate-500 mb-1 tracking-tight">{{ $card['label'] }}</p>
            <h3 class="text-4xl font-black text-slate-900 tracking-tighter">
                {{ number_format($card['value'], 0, ',', '.') }}
            </h3>
        </div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-10 mb-10">
    <div class="lg:col-span-2 bg-white/70 backdrop-blur-xl rounded-[3rem] shadow-sm border border-white p-2 relative overflow-hidden">
        <div class="bg-white rounded-[2.5rem] p-8 h-full shadow-inner border border-slate-50">
            <div class="flex items-center justify-between mb-10">
                <div>
                    <h3 class="text-xl font-extrabold text-slate-800 tracking-tight">Status Peminjaman</h3>
                    <p class="text-xs font-bold text-slate-400 mt-1 uppercase tracking-widest">Real-time Activity</p>
                </div>
                <button class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-blue-600 transition-colors">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="relative group">
                    <div class="p-6 rounded-[2rem] bg-amber-50/40 border border-amber-100/50 text-center transition-all group-hover:bg-amber-50 group-hover:shadow-lg group-hover:shadow-amber-100/50">
                        <div class="w-10 h-10 bg-amber-500 rounded-full mx-auto mb-4 flex items-center justify-center text-white shadow-md shadow-amber-200">
                            <i class="fas fa-clock text-sm"></i>
                        </div>
                        <p class="text-amber-600 text-[10px] font-black uppercase tracking-[0.2em] mb-1">Pending</p>
                        <h4 class="text-4xl font-black text-slate-800">{{ $stats['pending_transactions'] }}</h4>
                    </div>
                </div>

                <div class="relative group">
                    <div class="p-6 rounded-[2rem] bg-indigo-50/40 border border-indigo-100/50 text-center transition-all group-hover:bg-indigo-50 group-hover:shadow-lg group-hover:shadow-indigo-100/50">
                        <div class="w-10 h-10 bg-indigo-500 rounded-full mx-auto mb-4 flex items-center justify-center text-white shadow-md shadow-indigo-200">
                            <i class="fas fa-book-reader text-sm"></i>
                        </div>
                        <p class="text-indigo-600 text-[10px] font-black uppercase tracking-[0.2em] mb-1">Borrowed</p>
                        <h4 class="text-4xl font-black text-slate-800">{{ $stats['borrowed_books'] }}</h4>
                    </div>
                </div>

                <div class="relative group">
                    <div class="p-6 rounded-[2rem] bg-emerald-50/40 border border-emerald-100/50 text-center transition-all group-hover:bg-emerald-50 group-hover:shadow-lg group-hover:shadow-emerald-100/50">
                        <div class="w-10 h-10 bg-emerald-500 rounded-full mx-auto mb-4 flex items-center justify-center text-white shadow-md shadow-emerald-200">
                            <i class="fas fa-check-circle text-sm"></i>
                        </div>
                        <p class="text-emerald-600 text-[10px] font-black uppercase tracking-[0.2em] mb-1">Returned</p>
                        <h4 class="text-4xl font-black text-slate-800">{{ $stats['returned_books'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-[#0F172A] rounded-[3rem] p-10 flex flex-col justify-between relative overflow-hidden group shadow-2xl shadow-blue-900/20">
        <div class="absolute -top-20 -right-20 w-64 h-64 bg-blue-600 rounded-full blur-[100px] opacity-20 group-hover:opacity-40 transition-opacity"></div>
        <div class="absolute -bottom-20 -left-20 w-40 h-40 bg-purple-600 rounded-full blur-[80px] opacity-10"></div>

        <div class="relative z-10">
            <div class="flex items-center space-x-3 mb-10">
                <div class="w-12 h-12 rounded-2xl bg-white/10 backdrop-blur-md flex items-center justify-center border border-white/10">
                    <i class="fas fa-wallet text-blue-400"></i>
                </div>
                <h3 class="font-bold text-white tracking-tight">Financial Center</h3>
            </div>

            <p class="text-blue-300/60 text-xs font-bold uppercase tracking-widest mb-2">Total Denda Belum Bayar</p>
            <h2 class="text-5xl font-black text-white tracking-tighter leading-none mb-2">
                <span class="text-2xl font-bold text-blue-400 mr-1">Rp</span>{{ number_format($stats['total_fines'], 0, ',', '.') }}
            </h2>
            <p class="text-[10px] text-slate-500 font-bold uppercase tracking-tighter">Terakumulasi dari {{ $stats['total_transactions'] }} transaksi</p>
        </div>

        <div class="relative z-10 mt-10">
            <a href="#" class="w-full flex items-center justify-center space-x-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-extrabold py-5 px-6 rounded-2xl shadow-xl shadow-blue-900/50 transition-all duration-300 hover:scale-[1.02]">
                <span>Kelola Keuangan</span>
                <i class="fas fa-chevron-right text-xs"></i>
            </a>
        </div>
    </div>
</div>

<div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-8 border-b border-slate-100 flex items-center justify-between bg-slate-50/30">
        <div class="flex items-center space-x-4">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600">
                <i class="fas fa-history"></i>
            </div>
            <h3 class="font-black text-slate-800 tracking-tight text-lg">Aktifitas Peminjaman</h3>
        </div>
        <a href="{{ route('admin.transactions.index') }}" class="group flex items-center space-x-2 text-xs font-black text-blue-600 uppercase tracking-widest hover:text-blue-800 transition">
            <span>Lihat Semua</span>
            <i class="fas fa-arrow-right transition-transform group-hover:translate-x-1"></i>
        </a>
    </div>

    <div class="overflow-x-auto p-4">
        <table class="w-full text-left border-separate border-spacing-y-3">
            <thead>
                <tr class="text-slate-400">
                    <th class="px-8 py-2 text-[10px] font-black uppercase tracking-widest">Peminjam</th>
                    <th class="px-6 py-2 text-[10px] font-black uppercase tracking-widest">Informasi Buku</th>
                    <th class="px-6 py-2 text-[10px] font-black uppercase tracking-widest text-center">Durasi</th>
                    <th class="px-8 py-2 text-[10px] font-black uppercase tracking-widest text-right">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $transaction)
                <tr class="group hover:bg-slate-50/80 transition-all duration-300">
                    <td class="px-8 py-5 bg-white first:rounded-l-[1.5rem] group-hover:bg-slate-50 border-y border-l border-slate-50">
                        <div class="flex items-center">
                            <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-slate-100 to-slate-50 flex items-center justify-center mr-4 text-slate-600 font-black border border-slate-200 shadow-sm group-hover:scale-110 transition-transform">
                                {{ substr($transaction->user->name ?? '?', 0, 1) }}
                            </div>
                            <div class="flex flex-col">
                                <span class="font-extrabold text-slate-800 tracking-tight">{{ $transaction->user->name ?? '-' }}</span>
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">Member ID #{{ $transaction->user->id ?? '00' }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-5 bg-white group-hover:bg-slate-50 border-y border-slate-50">
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-slate-700 line-clamp-1 tracking-tight">{{ $transaction->book->title ?? '-' }}</span>
                            <span class="text-[10px] text-blue-500 font-bold uppercase tracking-widest mt-1">{{ $transaction->book->category->name ?? 'General' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-5 bg-white group-hover:bg-slate-50 border-y border-slate-50 text-center">
                        <div class="flex flex-col items-center">
                            <span class="text-xs font-black text-slate-800">{{ $transaction->borrow_date->format('d M') }}</span>
                            <div class="w-6 h-[1px] bg-slate-200 my-1"></div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">{{ $transaction->due_date->format('d M Y') }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-5 bg-white last:rounded-r-[1.5rem] group-hover:bg-slate-50 border-y border-r border-slate-50 text-right">
                        @php
                            $colors = [
                                'pending' => 'bg-amber-100 text-amber-700 border-amber-200 shadow-amber-100',
                                'borrowed' => 'bg-indigo-100 text-indigo-700 border-indigo-200 shadow-indigo-100',
                                'returned' => 'bg-emerald-100 text-emerald-700 border-emerald-200 shadow-emerald-100',
                                'rejected' => 'bg-red-100 text-red-700 border-red-200 shadow-red-100',
                            ];
                            $color = $colors[$transaction->status] ?? 'bg-slate-100 text-slate-600';
                        @endphp
                        <span class="inline-flex px-4 py-1.5 text-[10px] font-black uppercase rounded-xl border {{ $color }} shadow-sm">
                            {{ $transaction->status }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-20 text-center">
                        <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-folder-open text-3xl text-slate-200"></i>
                        </div>
                        <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">Belum ada data transaksi masuk</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
