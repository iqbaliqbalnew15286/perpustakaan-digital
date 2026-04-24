@extends('layouts.user')

@section('title', 'Pengaturan Profil')

@section('content')
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800 mb-2">Pengaturan Profil</h1>
        <p class="text-slate-500">Kelola informasi akun Anda</p>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Profile Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-lg font-bold text-slate-800">Informasi Profil</h2>
                    <p class="text-sm text-slate-500">Perbarui informasi akun Anda</p>
                </div>

                <form method="POST" action="{{ route('user.profile.update') }}" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-user text-slate-400"></i>
                            </div>
                            <input type="text" name="name" id="name"
                                value="{{ old('name', auth()->user()->name) }}"
                                class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                required>
                        </div>
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-slate-400"></i>
                            </div>
                            <input type="email" name="email" id="email"
                                value="{{ old('email', auth()->user()->email) }}"
                                class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                required>
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-slate-700 mb-2">Nomor Telepon</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-phone text-slate-400"></i>
                            </div>
                            <input type="text" name="phone" id="phone"
                                value="{{ old('phone', auth()->user()->phone ?? '') }}"
                                class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                placeholder="Optional">
                        </div>
                        @error('phone')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address" class="block text-sm font-semibold text-slate-700 mb-2">Alamat</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 pt-3 pointer-events-none">
                                <i class="fas fa-map-marker-alt text-slate-400"></i>
                            </div>
                            <textarea name="address" id="address" rows="3"
                                class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                placeholder="Optional">{{ old('address', auth()->user()->address ?? '') }}</textarea>
                        </div>
                        @error('address')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <div class="flex items-center justify-end pt-4">
                        <button type="submit"
                            class="px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all shadow-lg shadow-blue-500/25">
                            <i class="fas fa-save mr-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Change Password -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mt-6">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-lg font-bold text-slate-800">Ubah Password</h2>
                    <p class="text-sm text-slate-500">Perbarui password akun Anda</p>
                </div>

                <form method="POST" action="{{ route('user.profile.update') }}" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Current Password -->
                    <div x-data="{ showCurrent: false }">
                        <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-2">Password Saat
                            Ini</label>
                        <div class="relative group">
                            <div
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none group-focus-within:text-blue-600">
                                <i class="fas fa-lock text-slate-400"></i>
                            </div>
                            <input :type="showCurrent ? 'text' : 'password'" name="current_password" id="current_password"
                                class="w-full pl-11 pr-12 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                placeholder="Masukkan password saat ini">
                            <button type="button" @click="showCurrent = !showCurrent"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-blue-600">
                                <i class="fas" :class="showCurrent ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <!-- New Password -->
                    <div x-data="{ showNew: false }">
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password Baru</label>
                        <div class="relative group">
                            <div
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none group-focus-within:text-blue-600">
                                <i class="fas fa-lock text-slate-400"></i>
                            </div>
                            <input :type="showNew ? 'text' : 'password'" name="password" id="password"
                                class="w-full pl-11 pr-12 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                placeholder="Masukkan password baru">
                            <button type="button" @click="showNew = !showNew"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-blue-600">
                                <i class="fas" :class="showNew ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">Minimal 8 karakter</p>
                    </div>

                    <!-- Confirm Password -->
                    <div x-data="{ showConfirm: false }">
                        <label for="password_confirmation"
                            class="block text-sm font-semibold text-slate-700 mb-2">Konfirmasi Password</label>
                        <div class="relative group">
                            <div
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none group-focus-within:text-blue-600">
                                <i class="fas fa-lock text-slate-400"></i>
                            </div>
                            <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation"
                                id="password_confirmation"
                                class="w-full pl-11 pr-12 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                                placeholder="Konfirmasi password baru">
                            <button type="button" @click="showConfirm = !showConfirm"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-blue-600">
                                <i class="fas" :class="showConfirm ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="flex items-center justify-end pt-4">
                        <button type="submit"
                            class="px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all shadow-lg shadow-blue-500/25">
                            <i class="fas fa-key mr-2"></i>Ubah Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Profile Summary -->
        <div class="lg:col-span-1">
            <!-- Profile Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden sticky top-24">
                <div class="p-6 bg-gradient-to-r from-blue-500 to-indigo-600 text-white">
                    <div class="flex items-center space-x-4">
                        <div
                            class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-2xl font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="font-bold text-lg">{{ auth()->user()->name }}</h3>
                            <p class="text-blue-100 text-sm">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between py-3 border-b border-slate-100">
                            <div class="flex items-center space-x-3 text-slate-600">
                                <i class="fas fa-user-tag w-5"></i>
                                <span class="text-sm">Status</span>
                            </div>
                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                                Aktif
                            </span>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-slate-100">
                            <div class="flex items-center space-x-3 text-slate-600">
                                <i class="fas fa-calendar-alt w-5"></i>
                                <span class="text-sm">Anggota Sejak</span>
                            </div>
                            <span class="text-sm font-medium text-slate-800">
                                {{ auth()->user()->created_at->format('d M Y') }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <div class="flex items-center space-x-3 text-slate-600">
                                <i class="fas fa-history w-5"></i>
                                <span class="text-sm">Total Pinjaman</span>
                            </div>
                            <span class="text-sm font-bold text-blue-600">
                                {{ auth()->user()->transactions()->count() }}
                            </span>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="mt-6 pt-6 border-t border-slate-100">
                        <h4 class="text-sm font-semibold text-slate-700 mb-4">Tautan Cepat</h4>
                        <div class="space-y-2">
                            <a href="{{ route('user.dashboard') }}"
                                class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-50 transition text-slate-600">
                                <i class="fas fa-home w-5"></i>
                                <span class="text-sm">Dashboard</span>
                            </a>
                            <a href="{{ route('user.books.index') }}"
                                class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-50 transition text-slate-600">
                                <i class="fas fa-book-open w-5"></i>
                                <span class="text-sm">Jelajahi Buku</span>
                            </a>
                            <a href="{{ route('user.my-loans') }}"
                                class="flex items-center space-x-3 p-3 rounded-xl hover:bg-slate-50 transition text-slate-600">
                                <i class="fas fa-history w-5"></i>
                                <span class="text-sm">Riwayat Pinjaman</span>
                            </a>
                        </div>
                    </div>

                    <!-- Logout -->
                    <div class="mt-6 pt-6 border-t border-slate-100">
                        <form method="POST" action="{{ route('user.logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center justify-center space-x-2 p-3 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition font-medium">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
