@extends('layouts.admin')

@section('title', 'Tambah Anggota')
@section('header', 'Tambah Anggota Baru')

@section('content')
    <div x-data="{
        name: '',
        email: '',
        phone: '',
        address: '',
        password: '',
        password_confirmation: '',
        isSubmitting: false,
        showPassword: false
    }">
        <div class="max-w-3xl">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm text-slate-500 mb-6">
                <a href="{{ route('admin.members.index') }}" class="hover:text-indigo-600 transition">
                    <i class="fas fa-home"></i>
                </a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <a href="{{ route('admin.members.index') }}" class="hover:text-indigo-600 transition">Anggota</a>
                <i class="fas fa-chevron-right text-slate-300"></i>
                <span class="text-slate-800 font-medium">Tambah Baru</span>
            </nav>

            <!-- Form Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-8">
                    <form @submit.prevent="isSubmitting = true; $el.submit()" method="POST"
                        action="{{ route('admin.members.store') }}">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <!-- Name Field -->
                            <div>
                                <label for="name" class="block text-sm font-bold text-slate-700 mb-3">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-slate-400"></i>
                                    </div>
                                    <input type="text" name="name" id="name" x-model="name" required
                                        placeholder="Nama lengkap anggota"
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all @error('name') border-red-500 @enderror">
                                </div>
                                @error('name')
                                    <p class="mt-2 text-sm text-red-500 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Email Field -->
                            <div>
                                <label for="email" class="block text-sm font-bold text-slate-700 mb-3">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-slate-400"></i>
                                    </div>
                                    <input type="email" name="email" id="email" x-model="email" required
                                        placeholder="email@contoh.com"
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all @error('email') border-red-500 @enderror">
                                </div>
                                @error('email')
                                    <p class="mt-2 text-sm text-red-500 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <!-- Phone Field -->
                            <div>
                                <label for="phone" class="block text-sm font-bold text-slate-700 mb-3">
                                    Nomor Telepon
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-slate-400"></i>
                                    </div>
                                    <input type="text" name="phone" id="phone" x-model="phone"
                                        placeholder="0812 3456 7890"
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all @error('phone') border-red-500 @enderror">
                                </div>
                                @error('phone')
                                    <p class="mt-2 text-sm text-red-500 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- Password Field -->
                            <div>
                                <label for="password" class="block text-sm font-bold text-slate-700 mb-3">
                                    Password <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-lock text-slate-400"></i>
                                    </div>
                                    <input :type="showPassword ? 'text' : 'password'" name="password" id="password"
                                        x-model="password" required placeholder="Min. 8 karakter"
                                        class="w-full pl-12 pr-12 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all @error('password') border-red-500 @enderror">
                                    <button type="button" @click="showPassword = !showPassword"
                                        class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                        <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"
                                            class="text-slate-400 hover:text-slate-600"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="mt-2 text-sm text-red-500 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-2"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Address Field -->
                        <div class="mb-8">
                            <label for="address" class="block text-sm font-bold text-slate-700 mb-3">
                                Alamat
                            </label>
                            <div class="relative">
                                <div class="absolute top-4 left-4 pointer-events-none">
                                    <i class="fas fa-map-marker-alt text-slate-400"></i>
                                </div>
                                <textarea name="address" id="address" x-model="address" rows="3" placeholder="Alamat lengkap anggota"
                                    class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all resize-none @error('address') border-red-500 @enderror"></textarea>
                            </div>
                            @error('address')
                                <p class="mt-2 text-sm text-red-500 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-2"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="mb-8">
                            <label for="password_confirmation" class="block text-sm font-bold text-slate-700 mb-3">
                                Konfirmasi Password <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-slate-400"></i>
                                </div>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    x-model="password_confirmation" required placeholder="Konfirmasi password"
                                    class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                            </div>
                        </div>

                        <!-- Preview Card -->
                        <div
                            class="bg-gradient-to-br from-slate-50 to-slate-100 rounded-2xl p-6 border border-slate-200 mb-8">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Preview</h4>
                            <div class="flex items-center">
                                <img :src="'https://ui-avatars.com/api/?name=' + (name ? name : 'A') +
                                '&background=6366f1&color=fff&size=128'"
                                    class="w-14 h-14 rounded-xl mr-4" alt="Avatar">
                                <div>
                                    <h3 class="font-bold text-slate-800" x-text="name || 'Nama Anggota'">Nama Anggota</h3>
                                    <p class="text-sm text-slate-500" x-text="email || 'email@contoh.com'">
                                        email@contoh.com</p>
                                    <p class="text-xs text-slate-400" x-text="phone || '-'">-</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-slate-100">
                            <a href="{{ route('admin.members.index') }}"
                                class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-2xl transition-all">
                                <i class="fas fa-times mr-2"></i>
                                Batal
                            </a>
                            <button type="submit" :disabled="isSubmitting"
                                class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-2xl transition-all hover:shadow-lg hover:shadow-indigo-500/30 disabled:opacity-50 disabled:cursor-not-allowed">
                                <span x-show="!isSubmitting">
                                    <i class="fas fa-save mr-2"></i>
                                    Simpan Anggota
                                </span>
                                <span x-show="isSubmitting" class="flex items-center">
                                    <i class="fas fa-spinner fa-spin mr-2"></i>
                                    Menyimpan...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
