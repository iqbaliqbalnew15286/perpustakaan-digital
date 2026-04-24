@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('header', 'Edit Kategori')

@section('content')
    <div x-data="{
        name: '{{ old('name', $category->name) }}',
        description: '{{ old('description', $category->description) }}',
        isSubmitting: false
    }">
        <div class="max-w-3xl">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm text-slate-500 mb-6">
                <a href="{{ route('admin.categories.index') }}" class="hover:text-indigo-600 transition">
                    <i class="fas fa-home"></i>
                </a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <a href="{{ route('admin.categories.index') }}" class="hover:text-indigo-600 transition">Kategori</a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <span class="text-slate-800 font-medium">Edit Kategori</span>
            </nav>

            <!-- Form Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-8">
                    <form @submit.prevent="isSubmitting = true; $el.submit()" method="POST"
                        action="{{ route('admin.categories.update', $category->id) }}">
                        @csrf
                        @method('PUT')

                        <!-- Name Field -->
                        <div class="mb-8">
                            <label for="name" class="block text-sm font-bold text-slate-700 mb-3">
                                Nama Kategori <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-tag text-slate-400"></i>
                                </div>
                                <input type="text" name="name" id="name" x-model="name" required
                                    placeholder="Contoh: Pemrograman, Database, Web Development"
                                    class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all @error('name') border-red-500 @enderror">
                            </div>
                            @error('name')
                                <p class="mt-2 text-sm text-red-500 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Description Field -->
                        <div class="mb-8">
                            <label for="description" class="block text-sm font-bold text-slate-700 mb-3">
                                Deskripsi
                            </label>
                            <div class="relative">
                                <div class="absolute top-4 left-4 pointer-events-none">
                                    <i class="fas fa-align-left text-slate-400"></i>
                                </div>
                                <textarea name="description" id="description" x-model="description" rows="4"
                                    placeholder="Jelaskan kategori ini..."
                                    class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all resize-none @error('description') border-red-500 @enderror">{{ old('description', $category->description) }}</textarea>
                            </div>
                            @error('description')
                                <p class="mt-2 text-sm text-red-500 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Preview Card -->
                        <div
                            class="bg-gradient-to-br from-slate-50 to-slate-100 rounded-2xl p-6 border border-slate-200 mb-8">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Preview</h4>
                            <div class="flex items-center">
                                <div
                                    class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center text-white font-bold text-sm mr-4 shadow-lg">
                                    <span x-text="name ? name.substring(0, 2).toUpperCase() : 'KA'">KA</span>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-800" x-text="name || 'Nama Kategori'">Nama Kategori</h3>
                                    <p class="text-sm text-slate-500" x-text="description || 'Deskripsi kategori...'">
                                        Deskripsi kategori...</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-slate-100">
                            <a href="{{ route('admin.categories.index') }}"
                                class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-2xl transition-all">
                                <i class="fas fa-times mr-2"></i>
                                Batal
                            </a>
                            <button type="submit" :disabled="isSubmitting"
                                class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-2xl transition-all hover:shadow-lg hover:shadow-indigo-500/30 disabled:opacity-50 disabled:cursor-not-allowed">
                                <span x-show="!isSubmitting">
                                    <i class="fas fa-save mr-2"></i>
                                    Update Kategori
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
