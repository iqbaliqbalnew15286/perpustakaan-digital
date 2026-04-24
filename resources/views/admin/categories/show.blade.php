@extends('layouts.admin')

@section('title', 'Detail Kategori')
@section('header', 'Detail Kategori')

@section('content')
    <div x-data="{ deleteModal: false }">
        <div class="max-w-4xl">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm text-slate-500 mb-6">
                <a href="{{ route('admin.categories.index') }}" class="hover:text-indigo-600 transition">
                    <i class="fas fa-home"></i>
                </a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <a href="{{ route('admin.categories.index') }}" class="hover:text-indigo-600 transition">Kategori</a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <span class="text-slate-800 font-medium">{{ $category->name }}</span>
            </nav>

            <!-- Header Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-8">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div
                                class="w-16 h-16 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center text-white font-bold text-2xl mr-4">
                                {{ substr($category->name, 0, 2) }}
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-white">{{ $category->name }}</h2>
                                <p class="text-indigo-100 text-sm">
                                    <i class="fas fa-book mr-2"></i>
                                    {{ $category->books->count() }} buku dalam kategori ini
                                </p>
                            </div>
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('admin.categories.edit', $category->id) }}"
                                class="px-5 py-2.5 bg-white/20 hover:bg-white/30 text-white font-semibold rounded-xl transition-all backdrop-blur">
                                <i class="fas fa-edit mr-2"></i>
                                Edit
                            </a>
                            <button @click="deleteModal = true"
                                class="px-5 py-2.5 bg-red-500/20 hover:bg-red-500/40 text-white font-semibold rounded-xl transition-all backdrop-blur">
                                <i class="fas fa-trash mr-2"></i>
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="p-8">
                    <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-3">Deskripsi</h3>
                    <p class="text-slate-600 leading-relaxed">
                        {{ $category->description ?? 'Tidak ada deskripsi untuk kategori ini.' }}
                    </p>
                </div>
            </div>

            <!-- Books in Category -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800">
                        <i class="fas fa-book mr-2 text-indigo-500"></i>
                        Buku dalam Kategori
                    </h3>
                    <span class="text-sm font-semibold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                        {{ $category->books->count() }} buku
                    </span>
                </div>

                @if ($category->books->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Judul
                                    </th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Penulis
                                    </th>
                                    <th
                                        class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                        Stok</th>
                                    <th
                                        class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-center">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach ($category->books as $book)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <div
                                                    class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center mr-3">
                                                    <i class="fas fa-book text-slate-400"></i>
                                                </div>
                                                <span class="font-semibold text-slate-800">{{ $book->title }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">
                                            {{ $book->author }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span
                                                class="px-3 py-1 bg-emerald-50 text-emerald-700 rounded-full text-sm font-semibold">
                                                {{ $book->stock }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <a href="{{ route('admin.books.show', $book->id) }}"
                                                class="text-indigo-600 hover:text-indigo-800 font-semibold text-sm">
                                                Lihat Detail <i class="fas fa-arrow-right ml-1"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-book-open text-2xl text-slate-400"></i>
                        </div>
                        <h3 class="text-lg font-bold text-slate-700 mb-2">Belum Ada Buku</h3>
                        <p class="text-slate-500 mb-6">Kategori ini belum memiliki buku.</p>
                        <a href="{{ route('admin.books.create') }}?category={{ $category->id }}"
                            class="inline-flex items-center space-x-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition-all">
                            <i class="fas fa-plus"></i>
                            <span>Tambah Buku</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div x-show="deleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div x-show="deleteModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" @click="deleteModal = false"
                class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

            <div x-show="deleteModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                class="relative bg-white rounded-3xl shadow-2xl p-8 max-w-md w-full">
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-triangle text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Konfirmasi Hapus</h3>
                    <p class="text-slate-500 mb-6">
                        Apakah Anda yakin ingin menghapus kategori <strong>"{{ $category->name }}"</strong>?
                        @if ($category->books->count() > 0)
                            <br><span class="text-red-500 text-sm">Kategori ini memiliki {{ $category->books->count() }}
                                buku. Hapus semua buku terlebih dahulu.</span>
                        @else
                            <br>Tindakan ini tidak dapat dibatalkan.
                        @endif
                    </p>
                    <div class="flex space-x-3">
                        <button @click="deleteModal = false"
                            class="flex-1 px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition-all">
                            Batal
                        </button>
                        @if ($category->books->count() == 0)
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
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
