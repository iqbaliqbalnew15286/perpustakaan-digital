@extends('layouts.admin')

@section('title', 'Edit Transaksi')
@section('header', 'Edit Transaksi Peminjaman')

@section('content')
    <div x-data="{
        isSubmitting: false,
        status: '{{ $transaction->status }}'
    }">
        <div class="max-w-4xl">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm text-slate-500 mb-6">
                <a href="{{ route('admin.transactions.index') }}" class="hover:text-indigo-600 transition">
                    <i class="fas fa-home"></i>
                </a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <a href="{{ route('admin.transactions.index') }}" class="hover:text-indigo-600 transition">Transaksi</a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <span class="text-slate-800 font-medium">Edit</span>
            </nav>

            <!-- Form Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-8">
                    <form @submit.prevent="isSubmitting = true; $el.submit()" method="POST"
                        action="{{ route('admin.transactions.update', $transaction->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <!-- Member -->
                            <div>
                                <label for="user_id" class="block text-sm font-bold text-slate-700 mb-3">
                                    Anggota <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-slate-400"></i>
                                    </div>
                                    <select name="user_id" id="user_id" required
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                        @foreach (\App\Models\User::where('role', 'user')->get() as $user)
                                            <option value="{{ $user->id }}"
                                                {{ $transaction->user_id == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Book -->
                            <div>
                                <label for="book_id" class="block text-sm font-bold text-slate-700 mb-3">
                                    Buku <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-book text-slate-400"></i>
                                    </div>
                                    <select name="book_id" id="book_id" required
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                        @foreach (\App\Models\Book::all() as $book)
                                            <option value="{{ $book->id }}"
                                                {{ $transaction->book_id == $book->id ? 'selected' : '' }}>
                                                {{ $book->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <!-- Borrow Date -->
                            <div>
                                <label for="borrow_date" class="block text-sm font-bold text-slate-700 mb-3">
                                    Tanggal Pinjam <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-calendar text-slate-400"></i>
                                    </div>
                                    <input type="date" name="borrow_date" id="borrow_date"
                                        value="{{ $transaction->borrow_date->format('Y-m-d') }}" required
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                </div>
                            </div>

                            <!-- Due Date -->
                            <div>
                                <label for="due_date" class="block text-sm font-bold text-slate-700 mb-3">
                                    Tanggal Jatuh Tempo <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-calendar-check text-slate-400"></i>
                                    </div>
                                    <input type="date" name="due_date" id="due_date"
                                        value="{{ $transaction->due_date->format('Y-m-d') }}" required
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <!-- Return Date -->
                            <div>
                                <label for="return_date" class="block text-sm font-bold text-slate-700 mb-3">
                                    Tanggal Kembali
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-calendar-alt text-slate-400"></i>
                                    </div>
                                    <input type="date" name="return_date" id="return_date"
                                        value="{{ $transaction->return_date ? $transaction->return_date->format('Y-m-d') : '' }}"
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                </div>
                            </div>

                            <!-- Status -->
                            <div>
                                <label for="status" class="block text-sm font-bold text-slate-700 mb-3">
                                    Status <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-flag text-slate-400"></i>
                                    </div>
                                    <select name="status" id="status" x-model="status" required
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                        <option value="pending" {{ $transaction->status == 'pending' ? 'selected' : '' }}>
                                            Menunggu</option>
                                        <option value="borrowed"
                                            {{ $transaction->status == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                                        <option value="returned"
                                            {{ $transaction->status == 'returned' ? 'selected' : '' }}>Dikembalikan
                                        </option>
                                        <option value="rejected"
                                            {{ $transaction->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Fine Amount -->
                        <div class="mb-8">
                            <label for="fine_amount" class="block text-sm font-bold text-slate-700 mb-3">
                                Jumlah Denda
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-money-bill text-slate-400"></i>
                                </div>
                                <input type="number" name="fine_amount" id="fine_amount"
                                    value="{{ $transaction->fine_amount }}" min="0" step="1000" placeholder="0"
                                    class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-8">
                            <label for="notes" class="block text-sm font-bold text-slate-700 mb-3">
                                Catatan
                            </label>
                            <textarea name="notes" id="notes" rows="3" placeholder="Tambahkan catatan jika diperlukan..."
                                class="w-full px-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all resize-none">{{ $transaction->notes }}</textarea>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-slate-100">
                            <a href="{{ route('admin.transactions.index') }}"
                                class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-2xl transition-all">
                                <i class="fas fa-times mr-2"></i>
                                Batal
                            </a>
                            <button type="submit" :disabled="isSubmitting"
                                class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-2xl transition-all hover:shadow-lg hover:shadow-indigo-500/30 disabled:opacity-50 disabled:cursor-not-allowed">
                                <span x-show="!isSubmitting">
                                    <i class="fas fa-save mr-2"></i>
                                    Update Transaksi
                                </span>
                                <span x-show="isSubmitting" class="flex items-center">
                                    <i class="fas fa-spinner fa-spin mr-2"></i>
                                    Mengupdate...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
