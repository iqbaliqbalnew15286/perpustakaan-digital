@extends('layouts.user')

@section('title', 'Jelajahi Buku')

@section('content')
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800 mb-2">Jelajahi Buku</h1>
        <p class="text-slate-500">Temukan buku favorit Anda dari koleksi kami</p>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 mb-8">
        <form method="GET" class="flex flex-col lg:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-search text-slate-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="Cari judul, penulis, atau ISBN..."
                        class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-800">
                </div>
            </div>
            <div class="lg:w-64">
                <select name="category"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-800">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit"
                class="px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all shadow-lg shadow-blue-500/25">
                <i class="fas fa-search mr-2"></i>Cari
            </button>
            @if ($search || $categoryId)
                <a href="{{ route('user.books.index') }}"
                    class="px-6 py-3 bg-slate-100 text-slate-600 font-semibold rounded-xl hover:bg-slate-200 transition-all text-center">
                    <i class="fas fa-times mr-2"></i>Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Results Info -->
    <div class="flex items-center justify-between mb-6">
        <p class="text-slate-500">
            Menampilkan <span class="font-semibold text-slate-800">{{ $books->count() }}</span> dari <span
                class="font-semibold text-slate-800">{{ $books->total() }}</span> buku
        </p>
    </div>

    <!-- Books Grid -->
    @if ($books->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach ($books as $book)
                <div
                    class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1 group">
                    <!-- Book Cover -->
                    <div
                        class="relative h-56 bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center overflow-hidden">
                        @if ($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="text-center p-4">
                                <i class="fas fa-book-open text-6xl text-slate-300 mb-2"></i>
                            </div>
                        @endif

                        <!-- Availability Badge -->
                        <div class="absolute top-3 right-3">
                            @if ($book->available_stock > 0)
                                <span
                                    class="px-3 py-1 bg-green-500 text-white text-xs font-semibold rounded-full shadow-lg">
                                    Tersedia
                                </span>
                            @else
                                <span class="px-3 py-1 bg-red-500 text-white text-xs font-semibold rounded-full shadow-lg">
                                    Habis
                                </span>
                            @endif
                        </div>

                        <!-- Overlay on hover -->
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="absolute bottom-4 left-4 right-4">
                                <a href="{{ route('user.books.show', $book->id) }}"
                                    class="block w-full py-2.5 bg-white text-blue-600 text-center font-semibold rounded-xl hover:bg-blue-50 transition">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Book Info -->
                    <div class="p-5">
                        <div class="flex items-start justify-between mb-2">
                            <span class="inline-block px-2 py-1 bg-blue-50 text-blue-600 text-xs font-medium rounded-lg">
                                {{ $book->category->name ?? '-' }}
                            </span>
                        </div>

                        <h3 class="font-bold text-slate-800 mb-1 line-clamp-2 group-hover:text-blue-600 transition">
                            {{ $book->title }}</h3>
                        <p class="text-sm text-slate-500 mb-3">{{ $book->author }}</p>

                        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                            <div class="flex items-center text-sm">
                                <i class="fas fa-book mr-1.5 text-slate-400"></i>
                                <span
                                    class="font-medium {{ $book->available_stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $book->available_stock }} tersedia
                                </span>
                            </div>
                            <a href="{{ route('user.books.show', $book->id) }}"
                                class="text-blue-600 hover:text-blue-700 font-medium text-sm flex items-center">
                                Detail <i class="fas fa-chevron-right ml-1 text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $books->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-12 text-center">
            <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-book-open text-3xl text-slate-400"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Buku Tidak Ditemukan</h3>
            <p class="text-slate-500 mb-6">Coba kata kunci lain atau pilih kategori yang berbeda</p>
            <a href="{{ route('user.books.index') }}"
                class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition">
                <i class="fas fa-redo mr-2"></i>Reset Pencarian
            </a>
        </div>
    @endif
@endsection
