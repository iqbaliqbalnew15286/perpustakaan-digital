@extends('layouts.admin')

@section('title', 'Kelola Buku')
@section('header', 'Kelola Koleksi Buku')

@section('content')
    <div x-data="{
        search: '{{ $search ?? '' }}',
        categoryFilter: '{{ $categoryId ?? '' }}',
        showModal: false,
        deleteId: null
    }">
        <!-- Header Actions -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div class="flex-1 flex items-center space-x-4">
                <div class="relative flex-1 max-w-md">
                    <input type="text" x-model="search"
                        @input.debounce.500ms="window.location.href = '{{ route('admin.books.index') }}?search=' + search + '&category=' + categoryFilter"
                        placeholder="Cari buku..."
                        class="w-full pl-12 pr-4 py-3 bg-white border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                </div>
                <select x-model="categoryFilter"
                    @change="window.location.href = '{{ route('admin.books.index') }}?search=' + search + '&category=' + categoryFilter"
                    class="px-4 py-3 bg-white border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <a href="{{ route('admin.books.create') }}"
                class="inline-flex items-center justify-center space-x-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-2xl transition-all hover:shadow-lg hover:shadow-indigo-500/30 group">
                <i class="fas fa-plus group-hover:scale-110 transition-transform"></i>
                <span>Tambah Buku</span>
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div
                class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-3xl p-6 text-white shadow-lg shadow-indigo-500/30">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-indigo-100 text-sm font-medium mb-1">Total Buku</p>
                        <h3 class="text-3xl font-bold">{{ $books->total() }}</h3>
                    </div>
                    <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-book text-2xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-500 text-sm font-medium mb-1">Total Stok</p>
                        <h3 class="text-3xl font-bold text-slate-800">{{ \App\Models\Book::sum('stock') }}</h3>
                    </div>
                    <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-boxes text-2xl text-emerald-500"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-500 text-sm font-medium mb-1">Kategori</p>
                        <h3 class="text-3xl font-bold text-slate-800">{{ \App\Models\Category::count() }}</h3>
                    </div>
                    <div class="w-14 h-14 bg-violet-50 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-tags text-2xl text-violet-500"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-500 text-sm font-medium mb-1">Sedang Dipinjam</p>
                        <h3 class="text-3xl font-bold text-slate-800">
                            {{ \App\Models\Transaction::where('status', 'borrowed')->count() }}</h3>
                    </div>
                    <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center">
                        <i class="fas fa-book-reader text-2xl text-amber-500"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Books Table -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">#</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Buku</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Kategori</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Penulis</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                Stok</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($books as $index => $book)
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="px-6 py-4">
                                    <span
                                        class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center text-sm font-bold">
                                        {{ $books->firstItem() + $index }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div
                                            class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-book text-slate-400"></i>
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800">{{ $book->title }}</p>
                                            <p class="text-xs text-slate-500">ISBN: {{ $book->isbn ?? '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-3 py-1 bg-violet-100 text-violet-700 rounded-full text-xs font-semibold">
                                        {{ $book->category->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $book->author }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="inline-flex items-center px-3 py-1 bg-emerald-50 text-emerald-700 rounded-full text-sm font-bold">
                                        {{ $book->stock }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($book->stock > 0)
                                        <span
                                            class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold">
                                            Habis
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('admin.books.show', $book->id) }}"
                                            class="w-9 h-9 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl flex items-center justify-center transition-all"
                                            title="Lihat Detail">
                                            <i class="fas fa-eye text-sm"></i>
                                        </a>
                                        <a href="{{ route('admin.books.edit', $book->id) }}"
                                            class="w-9 h-9 bg-indigo-50 hover:bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center transition-all"
                                            title="Edit">
                                            <i class="fas fa-edit text-sm"></i>
                                        </a>
                                        <button @click="deleteId = {{ $book->id }}; showModal = true"
                                            class="w-9 h-9 bg-red-50 hover:bg-red-100 text-red-600 rounded-xl flex items-center justify-center transition-all"
                                            title="Hapus">
                                            <i class="fas fa-trash text-sm"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div
                                        class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-book-open text-3xl text-slate-400"></i>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-700 mb-2">Belum Ada Buku</h3>
                                    <p class="text-slate-500 mb-6">Silakan tambah buku pertama untuk memulai</p>
                                    <a href="{{ route('admin.books.create') }}"
                                        class="inline-flex items-center space-x-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition-all">
                                        <i class="fas fa-plus"></i>
                                        <span>Tambah Buku</span>
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($books->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $books->links() }}
                </div>
            @endif
        </div>

        <!-- Delete Confirmation Modal -->
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" @click="showModal = false"
                class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

            <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                class="relative bg-white rounded-3xl shadow-2xl p-8 max-w-md w-full">
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-triangle text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Konfirmasi Hapus</h3>
                    <p class="text-slate-500 mb-6">Apakah Anda yakin ingin menghapus buku ini? Tindakan ini tidak dapat
                        dibatalkan.</p>
                    <div class="flex space-x-3">
                        <button @click="showModal = false"
                            class="flex-1 px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition-all">
                            Batal
                        </button>
                        <form :action="'{{ route('admin.books.index') }}/' + deleteId" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl transition-all">
                                Ya, Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
