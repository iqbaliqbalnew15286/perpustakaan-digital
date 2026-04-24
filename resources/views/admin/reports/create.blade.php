@extends('layouts.admin')

@section('title', 'Buat Laporan')
@section('header', 'Buat Laporan Baru')

@section('content')
    <div x-data="{
        reportType: 'transactions',
        startDate: '{{ date('Y-m-01') }}',
        endDate: '{{ date('Y-m-t') }}'
    }">
        <div class="max-w-4xl">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm text-slate-500 mb-6">
                <a href="{{ route('admin.reports.index') }}" class="hover:text-indigo-600 transition">
                    <i class="fas fa-home"></i>
                </a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <a href="{{ route('admin.reports.index') }}" class="hover:text-indigo-600 transition">Laporan</a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <span class="text-slate-800 font-medium">Buat Baru</span>
            </nav>

            <!-- Form Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-8">
                    <form action="{{ route('admin.reports.show', 'transactions') }}" method="GET">
                        <!-- Report Type -->
                        <div class="mb-8">
                            <label class="block text-sm font-bold text-slate-700 mb-4">Pilih Jenis Laporan</label>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <label x-data="{ selected: reportType === 'transactions' }"
                                    :class="reportType === 'transactions' ? 'border-indigo-500 bg-indigo-50' :
                                        'border-slate-200 hover:border-indigo-300'"
                                    class="p-5 border-2 rounded-2xl cursor-pointer transition-all">
                                    <input type="radio" name="type" value="transactions" x-model="reportType"
                                        class="hidden">
                                    <div class="text-center">
                                        <div
                                            class="w-12 h-12 bg-indigo-500 rounded-xl flex items-center justify-center mx-auto mb-3 text-white">
                                            <i class="fas fa-exchange-alt text-xl"></i>
                                        </div>
                                        <p class="font-bold text-slate-800">Transaksi</p>
                                        <p class="text-xs text-slate-500 mt-1">Peminjaman & Pengembalian</p>
                                    </div>
                                </label>
                                <label x-data="{ selected: reportType === 'books' }"
                                    :class="reportType === 'books' ? 'border-indigo-500 bg-indigo-50' :
                                        'border-slate-200 hover:border-indigo-300'"
                                    class="p-5 border-2 rounded-2xl cursor-pointer transition-all">
                                    <input type="radio" name="type" value="books" x-model="reportType" class="hidden">
                                    <div class="text-center">
                                        <div
                                            class="w-12 h-12 bg-emerald-500 rounded-xl flex items-center justify-center mx-auto mb-3 text-white">
                                            <i class="fas fa-book text-xl"></i>
                                        </div>
                                        <p class="font-bold text-slate-800">Buku</p>
                                        <p class="text-xs text-slate-500 mt-1">Koleksi Perpustakaan</p>
                                    </div>
                                </label>
                                <label x-data="{ selected: reportType === 'members' }"
                                    :class="reportType === 'members' ? 'border-indigo-500 bg-indigo-50' :
                                        'border-slate-200 hover:border-indigo-300'"
                                    class="p-5 border-2 rounded-2xl cursor-pointer transition-all">
                                    <input type="radio" name="type" value="members" x-model="reportType"
                                        class="hidden">
                                    <div class="text-center">
                                        <div
                                            class="w-12 h-12 bg-violet-500 rounded-xl flex items-center justify-center mx-auto mb-3 text-white">
                                            <i class="fas fa-users text-xl"></i>
                                        </div>
                                        <p class="font-bold text-slate-800">Anggota</p>
                                        <p class="text-xs text-slate-500 mt-1">Data Anggota</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Date Range -->
                        <div class="mb-8">
                            <label class="block text-sm font-bold text-slate-700 mb-4">Periode Laporan</label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="start_date" class="block text-sm font-medium text-slate-600 mb-2">Tanggal
                                        Mulai</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-calendar text-slate-400"></i>
                                        </div>
                                        <input type="date" name="start_date" id="start_date" x-model="startDate" required
                                            class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                    </div>
                                </div>
                                <div>
                                    <label for="end_date" class="block text-sm font-medium text-slate-600 mb-2">Tanggal
                                        Selesai</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-calendar-check text-slate-400"></i>
                                        </div>
                                        <input type="date" name="end_date" id="end_date" x-model="endDate" required
                                            class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Date Buttons -->
                        <div class="mb-8">
                            <label class="block text-sm font-bold text-slate-700 mb-3">Pilih Periode Cepat</label>
                            <div class="flex flex-wrap gap-2">
                                <button type="button"
                                    @click="startDate = '{{ date('Y-m-01') }}'; endDate = '{{ date('Y-m-t') }}'"
                                    class="px-4 py-2 bg-indigo-100 text-indigo-700 font-semibold rounded-lg text-sm hover:bg-indigo-200 transition">
                                    Bulan Ini
                                </button>
                                <button type="button"
                                    @click="startDate = '{{ date('Y-m-d', strtotime('first day of last month')) }}'; endDate = '{{ date('Y-m-d', strtotime('last day of last month')) }}'"
                                    class="px-4 py-2 bg-slate-100 text-slate-700 font-semibold rounded-lg text-sm hover:bg-slate-200 transition">
                                    Bulan Lalu
                                </button>
                                <button type="button"
                                    @click="startDate = '{{ date('Y-01-01') }}'; endDate = '{{ date('Y-12-31') }}'"
                                    class="px-4 py-2 bg-slate-100 text-slate-700 font-semibold rounded-lg text-sm hover:bg-slate-200 transition">
                                    Tahun Ini
                                </button>
                                <button type="button" @click="startDate = '2020-01-01'; endDate = '{{ date('Y-m-d') }}'"
                                    class="px-4 py-2 bg-slate-100 text-slate-700 font-semibold rounded-lg text-sm hover:bg-slate-200 transition">
                                    Semua Waktu
                                </button>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-slate-100">
                            <a href="{{ route('admin.reports.index') }}"
                                class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-2xl transition-all">
                                <i class="fas fa-times mr-2"></i>
                                Batal
                            </a>
                            <button type="submit"
                                class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-2xl transition-all hover:shadow-lg hover:shadow-indigo-500/30">
                                <i class="fas fa-eye mr-2"></i>
                                Lihat Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
