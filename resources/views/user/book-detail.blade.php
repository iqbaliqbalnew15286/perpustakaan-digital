@extends('layouts.user')

@section('title', $book->title)

@section('content')
    <!-- Breadcrumb -->
    <nav class="mb-6">
        <ol class="flex items-center space-x-2 text-sm">
            <li>
                <a href="{{ route('user.dashboard') }}" class="text-slate-500 hover:text-blue-600">
                    <i class="fas fa-home"></i>
                </a>
            </li>
            <li><span class="text-slate-400">/</span></li>
            <li>
                <a href="{{ route('user.books.index') }}" class="text-slate-500 hover:text-blue-600">Buku</a>
            </li>
            <li><span class="text-slate-400">/</span></li>
            <li class="text-slate-800 font-medium truncate">{{ $book->title }}</li>
        </ol>
    </nav>

    <!-- Book Detail Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="grid lg:grid-cols-3 gap-8 p-8">
            <!-- Book Cover -->
            <div class="lg:col-span-1">
                <div class="relative">
                    <div
                        class="aspect-[3/4] bg-gradient-to-br from-slate-100 to-slate-200 rounded-2xl flex items-center justify-center overflow-hidden shadow-lg">
                        @if ($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                                class="w-full h-full object-cover">
                        @else
                            <div class="text-center p-8">
                                <i class="fas fa-book-open text-8xl text-slate-300 mb-4"></i>
                                <p class="text-slate-400">Tidak ada cover</p>
                            </div>
                        @endif
                    </div>

                    <!-- Availability Badge -->
                    <div class="absolute top-4 right-4">
                        @if ($book->available_stock > 0)
                            <span
                                class="px-4 py-2 bg-green-500 text-white font-semibold rounded-full shadow-lg flex items-center">
                                <i class="fas fa-check-circle mr-2"></i>Tersedia
                            </span>
                        @else
                            <span
                                class="px-4 py-2 bg-red-500 text-white font-semibold rounded-full shadow-lg flex items-center">
                                <i class="fas fa-times-circle mr-2"></i>Habis
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Book Info -->
            <div class="lg:col-span-2">
                <!-- Category & ISBN -->
                <div class="flex flex-wrap gap-2 mb-4">
                    <span class="inline-block px-3 py-1 bg-blue-50 text-blue-600 text-sm font-medium rounded-lg">
                        {{ $book->category->name ?? 'Tanpa Kategori' }}
                    </span>
                    @if ($book->isbn)
                        <span class="inline-block px-3 py-1 bg-slate-100 text-slate-600 text-sm font-medium rounded-lg">
                            ISBN: {{ $book->isbn }}
                        </span>
                    @endif
                </div>

                <!-- Title -->
                <h1 class="text-3xl font-bold text-slate-800 mb-4">{{ $book->title }}</h1>

                <!-- Author & Publisher -->
                <div class="grid sm:grid-cols-2 gap-4 mb-6">
                    <div class="flex items-center space-x-3 p-4 bg-slate-50 rounded-xl">
                        <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-edit text-purple-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Penulis</p>
                            <p class="font-semibold text-slate-800">{{ $book->author ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3 p-4 bg-slate-50 rounded-xl">
                        <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-building text-indigo-600"></i>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Penerbit</p>
                            <p class="font-semibold text-slate-800">{{ $book->publisher ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Stock Info -->
                <div class="grid sm:grid-cols-3 gap-4 mb-8">
                    <div class="p-4 bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl border border-green-100">
                        <div class="flex items-center space-x-2 mb-1">
                            <i class="fas fa-book text-green-600"></i>
                            <span class="text-sm text-green-700">Stok Total</span>
                        </div>
                        <p class="text-2xl font-bold text-green-600">{{ $book->stock }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                        <div class="flex items-center space-x-2 mb-1">
                            <i class="fas fa-check-circle text-blue-600"></i>
                            <span class="text-sm text-blue-700">Tersedia</span>
                        </div>
                        <p class="text-2xl font-bold text-blue-600">{{ $book->available_stock }}</p>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-orange-50 to-amber-50 rounded-xl border border-orange-100">
                        <div class="flex items-center space-x-2 mb-1">
                            <i class="fas fa-history text-orange-600"></i>
                            <span class="text-sm text-orange-700">Dipinjam</span>
                        </div>
                        <p class="text-2xl font-bold text-orange-600">{{ $book->stock - $book->available_stock }}</p>
                    </div>
                </div>

                <!-- Borrow Info -->
                @if ($book->max_borrow_days || $book->fine_per_day)
                    <div class="grid sm:grid-cols-2 gap-4 mb-8">
                        @if ($book->max_borrow_days)
                            <div class="p-4 bg-purple-50 border border-purple-100 rounded-xl">
                                <div class="flex items-center space-x-2 mb-1">
                                    <i class="fas fa-calendar text-purple-600"></i>
                                    <span class="text-sm text-purple-700">Maksimal Peminjaman</span>
                                </div>
                                <p class="text-xl font-bold text-purple-600">{{ $book->max_borrow_days }} Hari</p>
                            </div>
                        @endif
                        @if ($book->fine_per_day)
                            <div class="p-4 bg-red-50 border border-red-100 rounded-xl">
                                <div class="flex items-center space-x-2 mb-1">
                                    <i class="fas fa-money-bill-wave text-red-600"></i>
                                    <span class="text-sm text-red-700">Denda per Hari</span>
                                </div>
                                <p class="text-xl font-bold text-red-600">Rp
                                    {{ number_format($book->fine_per_day, 0, ',', '.') }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Description -->
                @if ($book->description)
                    <div class="mb-8">
                        <h3 class="text-lg font-bold text-slate-800 mb-3">Deskripsi</h3>
                        <p class="text-slate-600 leading-relaxed">{{ $book->description }}</p>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    @if ($book->available_stock > 0)
                        <form action="{{ route('user.transactions.borrow', $book->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center justify-center px-6 py-4 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-bold rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all shadow-lg shadow-blue-500/25 hover:-translate-y-0.5">
                                <i class="fas fa-bookmark mr-2"></i>
                                Pinjam Buku
                            </button>
                        </form>
                    @else
                        <button disabled
                            class="flex-1 flex items-center justify-center px-6 py-4 bg-slate-200 text-slate-500 font-bold rounded-xl cursor-not-allowed">
                            <i class="fas fa-times-circle mr-2"></i>
                            Stok Habis
                        </button>
                    @endif

                    <a href="{{ route('user.books.index') }}"
                        class="flex items-center justify-center px-6 py-4 bg-slate-100 text-slate-600 font-semibold rounded-xl hover:bg-slate-200 transition-all">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                </div>

                <!-- Info Note -->
                <div class="mt-6 p-4 bg-blue-50 border border-blue-100 rounded-xl">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-600"></i>
                        </div>
                        <div class="text-sm text-blue-700">
                            <p class="font-semibold mb-1">Informasi Peminjaman</p>
                            <p>Peminjaman buku akan diproses oleh admin. Anda akan menerima notifikasi setelah peminjaman
                                disetujui.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Books (if available) -->
    @if ($relatedBooks->count() > 0)
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-slate-800 mb-6">Buku Sejenis</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach ($relatedBooks as $relatedBook)
                    <a href="{{ route('user.books.show', $relatedBook->id) }}"
                        class="group bg-white rounded-xl shadow-sm border border-slate-100 p-4 hover:shadow-lg transition-all hover:-translate-y-1">
                        <div
                            class="aspect-[3/4] bg-slate-100 rounded-lg mb-3 flex items-center justify-center overflow-hidden">
                            @if ($relatedBook->cover)
                                <img src="{{ asset('storage/' . $relatedBook->cover) }}" alt="{{ $relatedBook->title }}"
                                    class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-book-open text-2xl text-slate-300"></i>
                            @endif
                        </div>
                        <h4 class="font-semibold text-slate-800 text-sm line-clamp-2 group-hover:text-blue-600 transition">
                            {{ $relatedBook->title }}</h4>
                        <p class="text-xs text-slate-500 mt-1">{{ $relatedBook->available_stock }} tersedia</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
@endsection
