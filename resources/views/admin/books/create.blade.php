@extends('layouts.admin')

@section('title', 'Tambah Buku')
@section('header', 'Tambah Buku Baru')

@section('content')
    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" x-data="{ loading: false }">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Form -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Info Card -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                    <h3 class="font-bold text-slate-800 mb-6 flex items-center">
                        <div class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-info-circle text-sm"></i>
                        </div>
                        Informasi Dasar
                    </h3>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Judul Buku <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}" required
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all"
                                placeholder="Masukkan judul buku">
                            @error('title')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Penulis <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="author" value="{{ old('author') }}" required
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all"
                                    placeholder="Nama penulis">
                                @error('author')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">ISBN <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="isbn" value="{{ old('isbn') }}" required
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all"
                                    placeholder="Nomor ISBN">
                                @error('isbn')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Penerbit</label>
                                <input type="text" name="publisher" value="{{ old('publisher') }}"
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all"
                                    placeholder="Nama penerbit">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Tahun Terbit</label>
                                <input type="number" name="year" value="{{ old('year') }}" min="1000"
                                    max="2100"
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all"
                                    placeholder="Tahun terbit">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori <span
                                    class="text-red-500">*</span></label>
                            <select name="category_id" required
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Max Borrow Days & Fine per Day -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Maksimal Hari
                                    Peminjaman</label>
                                <input type="number" name="max_borrow_days" value="{{ old('max_borrow_days', 7) }}"
                                    min="1" max="30"
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all"
                                    placeholder="7">
                                <p class="text-xs text-slate-500 mt-1">Batas maksimal hari peminjaman (1-30)</p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Denda per Hari</label>
                                <input type="number" name="fine_per_day" value="{{ old('fine_per_day', 1000) }}"
                                    min="0"
                                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all"
                                    placeholder="1000">
                                <p class="text-xs text-slate-500 mt-1">Denda keterlambatan per hari</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stock & Description Card -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                    <h3 class="font-bold text-slate-800 mb-6 flex items-center">
                        <div
                            class="w-8 h-8 bg-emerald-100 text-emerald-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-boxes text-sm"></i>
                        </div>
                        Stok & Deskripsi
                    </h3>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Jumlah Stok <span
                                    class="text-red-500">*</span></label>
                            <input type="number" name="stock" value="{{ old('stock', 1) }}" required min="0"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all"
                                placeholder="Jumlah stok buku">
                            @error('stock')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi Buku</label>
                            <textarea name="description" rows="4"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all"
                                placeholder="Deskripsi singkat tentang buku ini...">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Cover Image Card -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                    <h3 class="font-bold text-slate-800 mb-6 flex items-center">
                        <div class="w-8 h-8 bg-violet-100 text-violet-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-image text-sm"></i>
                        </div>
                        Cover Buku
                    </h3>

                    <div
                        class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center hover:border-indigo-400 transition-colors">
                        <input type="file" name="cover" accept="image/*" class="hidden" id="coverImage"
                            x-ref="coverInput"
                            @change="const file = $refs.coverInput.files[0]; if(file) { const reader = new FileReader(); reader.onload = (e) => { $refs.preview.src = e.target.result; $refs.preview.classList.remove('hidden'); }; reader.readAsDataURL(file); }">
                        <label for="coverImage" class="cursor-pointer">
                            <img x-ref="preview" class="hidden w-full h-48 object-cover rounded-lg mb-4">
                            <div class="text-slate-400">
                                <i class="fas fa-cloud-upload-alt text-3xl mb-2"></i>
                                <p class="text-sm">Klik untuk upload</p>
                                <p class="text-xs mt-1">JPEG, PNG, JPG (Max 2MB)</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Content (PDF) Card -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                    <h3 class="font-bold text-slate-800 mb-6 flex items-center">
                        <div class="w-8 h-8 bg-red-100 text-red-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-file-pdf text-sm"></i>
                        </div>
                        File Buku (PDF/Teks)
                    </h3>

                    <div
                        class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center hover:border-indigo-400 transition-colors">
                        <input type="file" name="content" accept=".pdf,.txt" class="hidden" id="contentFile"
                            x-ref="contentInput"
                            @change="const file = $refs.contentInput.files[0]; if(file) { $refs.contentName.textContent = file.name; $refs.contentName.classList.remove('hidden'); $refs.contentIcon.classList.add('hidden'); }">
                        <label for="contentFile" class="cursor-pointer">
                            <div x-ref="contentIcon" class="text-slate-400">
                                <i class="fas fa-cloud-upload-alt text-3xl mb-2"></i>
                                <p class="text-sm">Klik untuk upload file buku</p>
                                <p class="text-xs mt-1">PDF atau TXT (Max 20MB)</p>
                            </div>
                            <div x-ref="contentName" class="hidden text-green-600 font-medium">
                                <i class="fas fa-check-circle text-xl mr-2"></i>
                                <span></span>
                            </div>
                        </label>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">Upload file PDF atau teks lengkap buku agar user dapat
                        membacanya</p>
                </div>

                <!-- Actions Card -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                    <h3 class="font-bold text-slate-800 mb-6 flex items-center">
                        <div class="w-8 h-8 bg-amber-100 text-amber-600 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-cog text-sm"></i>
                        </div>
                        Aksi
                    </h3>

                    <div class="space-y-3">
                        <button type="submit" :disabled="loading"
                            class="w-full px-6 py-3 bg-indigo-600 hover:bg-indigo-700 disabled:bg-indigo-400 text-white font-semibold rounded-xl transition-all hover:shadow-lg hover:shadow-indigo-500/30 flex items-center justify-center space-x-2">
                            <i class="fas fa-save"></i>
                            <span>Simpan Buku</span>
                        </button>
                        <a href="{{ route('admin.books.index') }}"
                            class="w-full px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition-all flex items-center justify-center space-x-2">
                            <i class="fas fa-arrow-left"></i>
                            <span>Kembali</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
