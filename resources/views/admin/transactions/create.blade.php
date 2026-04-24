@extends('layouts.admin')

@section('title', 'Tambah Transaksi')
@section('header', 'Buat Peminjaman Baru')

@section('content')
    <div x-data="{
        selectedUser: '',
        selectedBook: '',
        borrowDate: '{{ date('Y-m-d') }}',
        dueDate: '{{ date('Y-m-d', strtotime('+7 days')) }}',
        isSubmitting: false,
        step: 1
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
                <span class="text-slate-800 font-medium">Pinjam Baru</span>
            </nav>

            <!-- Progress Steps -->
            <div class="flex items-center justify-center mb-8">
                <div class="flex items-center">
                    <div :class="step >= 1 ? 'bg-indigo-600 text-white' : 'bg-slate-200 text-slate-500'"
                        class="w-10 h-10 rounded-full flex items-center justify-center font-bold transition-colors">
                        1
                    </div>
                    <div :class="step >= 2 ? 'bg-indigo-600' : 'bg-slate-200'" class="w-20 h-1 mx-2 transition-colors">
                    </div>
                    <div :class="step >= 2 ? 'bg-indigo-600 text-white' : 'bg-slate-200 text-slate-500'"
                        class="w-10 h-10 rounded-full flex items-center justify-center font-bold transition-colors">
                        2
                    </div>
                    <div :class="step >= 3 ? 'bg-indigo-600' : 'bg-slate-200'" class="w-20 h-1 mx-2 transition-colors">
                    </div>
                    <div :class="step >= 3 ? 'bg-indigo-600 text-white' : 'bg-slate-200 text-slate-500'"
                        class="w-10 h-10 rounded-full flex items-center justify-center font-bold transition-colors">
                        3
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-8">
                    <form @submit.prevent="isSubmitting = true; $el.submit()" method="POST"
                        action="{{ route('admin.transactions.store') }}">
                        @csrf

                        <!-- Step 1: Select Member -->
                        <div x-show="step === 1" x-transition>
                            <h3 class="text-lg font-bold text-slate-800 mb-6">
                                <i class="fas fa-user mr-2 text-indigo-500"></i>
                                Pilih Anggota
                            </h3>

                            <div class="mb-6">
                                <label class="block text-sm font-bold text-slate-700 mb-3">Cari Anggota</label>
                                <div class="relative">
                                    <input type="text" placeholder="Ketik nama atau email anggota..."
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-64 overflow-y-auto mb-6">
                                @foreach (\App\Models\User::where('role', 'user')->get() as $user)
                                    <div @click="selectedUser = '{{ $user->id }}'; step = 2"
                                        :class="selectedUser === '{{ $user->id }}' ? 'border-indigo-500 bg-indigo-50' :
                                            'border-slate-200 hover:border-indigo-300'"
                                        class="p-4 border-2 rounded-2xl cursor-pointer transition-all">
                                        <div class="flex items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=6366f1&color=fff&size=64"
                                                class="w-10 h-10 rounded-lg mr-3" alt="{{ $user->name }}">
                                            <div>
                                                <p class="font-bold text-slate-800">{{ $user->name }}</p>
                                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <input type="hidden" name="user_id" :value="selectedUser">
                        </div>

                        <!-- Step 2: Select Book -->
                        <div x-show="step === 2" x-transition style="display: none;">
                            <h3 class="text-lg font-bold text-slate-800 mb-6">
                                <i class="fas fa-book mr-2 text-indigo-500"></i>
                                Pilih Buku
                            </h3>

                            <div class="mb-6">
                                <label class="block text-sm font-bold text-slate-700 mb-3">Cari Buku</label>
                                <div class="relative">
                                    <input type="text" placeholder="Ketik judul atau ISBN buku..."
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-64 overflow-y-auto mb-6">
                                @foreach (\App\Models\Book::where('stock', '>', 0)->get() as $book)
                                    <div @click="selectedBook = '{{ $book->id }}'; step = 3"
                                        :class="selectedBook === '{{ $book->id }}' ? 'border-indigo-500 bg-indigo-50' :
                                            'border-slate-200 hover:border-indigo-300'"
                                        class="p-4 border-2 rounded-2xl cursor-pointer transition-all">
                                        <div class="flex items-center">
                                            <div
                                                class="w-10 h-10 bg-slate-100 rounded-lg mr-3 flex items-center justify-center">
                                                <i class="fas fa-book text-slate-400"></i>
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800">{{ $book->title }}</p>
                                                <p class="text-xs text-slate-500">{{ $book->author }}</p>
                                                <p class="text-xs text-amber-600">Stok: {{ $book->stock }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <input type="hidden" name="book_id" :value="selectedBook">

                            <div class="flex justify-start">
                                <button type="button" @click="step = 1"
                                    class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-2xl transition-all">
                                    <i class="fas fa-arrow-left mr-2"></i>
                                    Kembali
                                </button>
                            </div>
                        </div>

                        <!-- Step 3: Date Selection -->
                        <div x-show="step === 3" x-transition style="display: none;">
                            <h3 class="text-lg font-bold text-slate-800 mb-6">
                                <i class="fas fa-calendar mr-2 text-indigo-500"></i>
                                Tanggal Peminjaman
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                                <div>
                                    <label for="borrow_date" class="block text-sm font-bold text-slate-700 mb-3">
                                        Tanggal Pinjam <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-calendar text-slate-400"></i>
                                        </div>
                                        <input type="date" name="borrow_date" id="borrow_date" x-model="borrowDate"
                                            required
                                            class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                    </div>
                                </div>

                                <div>
                                    <label for="due_date" class="block text-sm font-bold text-slate-700 mb-3">
                                        Tanggal Jatuh Tempo <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fas fa-calendar-check text-slate-400"></i>
                                        </div>
                                        <input type="date" name="due_date" id="due_date" x-model="dueDate" required
                                            class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                    </div>
                                </div>
                            </div>

                            <!-- Summary Card -->
                            <div
                                class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-6 border border-indigo-100 mb-8">
                                <h4 class="text-sm font-bold text-indigo-600 uppercase tracking-wider mb-4">Ringkasan
                                    Peminjaman</h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-slate-600">Anggota:</span>
                                        <span class="font-bold text-slate-800">
                                            @foreach (\App\Models\User::where('role', 'user')->get() as $user)
                                                <span
                                                    x-show="selectedUser === '{{ $user->id }}'">{{ $user->name }}</span>
                                            @endforeach
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-600">Buku:</span>
                                        <span class="font-bold text-slate-800">
                                            @foreach (\App\Models\Book::where('stock', '>', 0)->get() as $book)
                                                <span
                                                    x-show="selectedBook === '{{ $book->id }}'">{{ $book->title }}</span>
                                            @endforeach
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-600">Lama Pinjam:</span>
                                        <span class="font-bold text-slate-800">7 hari</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <button type="button" @click="step = 2"
                                    class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-2xl transition-all">
                                    <i class="fas fa-arrow-left mr-2"></i>
                                    Kembali
                                </button>
                                <button type="submit" :disabled="isSubmitting"
                                    class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-2xl transition-all hover:shadow-lg hover:shadow-indigo-500/30 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span x-show="!isSubmitting">
                                        <i class="fas fa-save mr-2"></i>
                                        Simpan Transaksi
                                    </span>
                                    <span x-show="isSubmitting" class="flex items-center">
                                        <i class="fas fa-spinner fa-spin mr-2"></i>
                                        Menyimpan...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
