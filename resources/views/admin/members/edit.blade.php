@extends('layouts.admin')

@section('title', 'Edit Anggota')
@section('header', 'Edit Data Anggota')

@section('content')
    <div x-data="{
        name: '{{ old('name', $member->name) }}',
        email: '{{ old('email', $member->email) }}',
        phone: '{{ old('phone', $member->phone) }}',
        address: '{{ old('address', $member->address) }}',
        isSubmitting: false,
        showPassword: false,
        showDeleteModal: false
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
                <span class="text-slate-800 font-medium">Edit</span>
            </nav>

            <!-- Form Card -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-8">
                    <form @submit.prevent="isSubmitting = true; $el.submit()" method="POST"
                        action="{{ route('admin.members.update', $member->id) }}">
                        @csrf
                        @method('PUT')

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

                            <!-- Password Field (Optional) -->
                            <div>
                                <label for="password" class="block text-sm font-bold text-slate-700 mb-3">
                                    Password Baru
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-lock text-slate-400"></i>
                                    </div>
                                    <input :type="showPassword ? 'text' : 'password'" name="password" id="password"
                                        placeholder="Kosongkan jika tidak diganti"
                                        class="w-full pl-12 pr-12 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all @error('password') border-red-500 @enderror">
                                    <button type="button" @click="showPassword = !showPassword"
                                        class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                        <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"
                                            class="text-slate-400 hover:text-slate-600"></i>
                                    </button>
                                </div>
                                <p class="mt-2 text-xs text-slate-400">Kosongkan jika tidak ingin mengubah password</p>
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
                                    class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all resize-none @error('address') border-red-500 @enderror">{{ old('address', $member->address) }}</textarea>
                            </div>
                            @error('address')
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
                                <img :src="'https://ui-avatars.com/api/?name=' + (name ? name : 'A') +
                                '&background=6366f1&color=fff&size=128'"
                                    class="w-14 h-14 rounded-xl mr-4" alt="Avatar">
                                <div>
                                    <h3 class="font-bold text-slate-800" x-text="name || 'Nama Anggota'">Nama Anggota</h3>
                                    <p class="text-sm text-slate-500" x-text="email || 'email@contoh.com'">email@contoh.com
                                    </p>
                                    <p class="text-xs text-slate-400" x-text="phone || '-'">-</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-between pt-6 border-t border-slate-100">
                            <button type="button" @click="showDeleteModal = true"
                                class="px-6 py-3 bg-red-50 hover:bg-red-100 text-red-600 font-semibold rounded-2xl transition-all">
                                <i class="fas fa-trash mr-2"></i>
                                Hapus Anggota
                            </button>
                            <div class="flex space-x-4">
                                <a href="{{ route('admin.members.index') }}"
                                    class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-2xl transition-all">
                                    <i class="fas fa-times mr-2"></i>
                                    Batal
                                </a>
                                <button type="submit" :disabled="isSubmitting"
                                    class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-2xl transition-all hover:shadow-lg hover:shadow-indigo-500/30 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span x-show="!isSubmitting">
                                        <i class="fas fa-save mr-2"></i>
                                        Update Anggota
                                    </span>
                                    <span x-show="isSubmitting" class="flex items-center">
                                        <i class="fas fa-spinner fa-spin mr-2"></i>
                                        Mengupdate...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div x-show="showDeleteModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                @click="showDeleteModal = false" class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

            <div x-show="showDeleteModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                class="relative bg-white rounded-3xl shadow-2xl p-8 max-w-md w-full">
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-triangle text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Konfirmasi Hapus Anggota</h3>
                    <p class="text-slate-500 mb-6">
                        Apakah Anda yakin ingin menghapus anggota <strong>"{{ $member->name }}"</strong>?
                        @if ($member->transactions()->whereIn('status', ['pending', 'borrowed'])->exists())
                            <br><span class="text-red-500 text-sm">Anggota ini masih memiliki transaksi aktif.</span>
                        @else
                            <br>Tindakan ini tidak dapat dibatalkan.
                        @endif
                    </p>
                    <div class="flex space-x-3">
                        <button @click="showDeleteModal = false"
                            class="flex-1 px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl transition-all">
                            Batal
                        </button>
                        @if (!$member->transactions()->whereIn('status', ['pending', 'borrowed'])->exists())
                            <form action="{{ route('admin.members.destroy', $member->id) }}" method="POST"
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
