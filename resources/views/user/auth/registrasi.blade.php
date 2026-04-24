<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Perpustakaan Digital</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        .bg-pattern {
            background-color: #1e3a8a;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cg fill-rule='evenodd'%3E%3Cg fill='%231d4ed8' fill-opacity='0.15'%3E%3Cpath d='M92.4 44.4C91 44.5 90 45.5 90 47v2c0 1.5 1 2.5 2.4 2.6 1.4.1 2.6-1 2.6-2.4V47c0-1.4-1.2-2.5-2.6-2.6zM9 44.4C7.5 44.5 6.5 45.5 6.5 47v2c0 1.5 1 2.5 2.4 2.6 1.4.1 2.6-1 2.6-2.4V47c0-1.4-1.2-2.5-2.6-2.6zM27 73.4c-1.4.1-2.5 1.1-2.5 2.6v2c0 1.4 1.1 2.5 2.5 2.6 1.4.1 2.5-1 2.5-2.4v-2c0-1.4-1.1-2.5-2.5-2.6zm54 0c-1.4.1-2.5 1.1-2.5 2.6v2c0 1.4 1.1 2.5 2.5 2.6 1.4.1 2.5-1 2.5-2.4v-2c0-1.4-1.1-2.5-2.5-2.6zM45 10.4c-1.4.1-2.5 1.1-2.5 2.6v2c0 1.4 1.1 2.5 2.5 2.6 1.4.1 2.5-1 2.5-2.4v-2c0-1.4-1.1-2.5-2.5-2.6zm54 0c-1.4.1-2.5 1.1-2.5 2.6v2c0 1.4 1.1 2.5 2.5 2.6 1.4.1 2.5-1 2.5-2.4v-2c0-1.4-1.1-2.5-2.5-2.6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">

        <!-- Left Side - Branding -->
        <div
            class="hidden md:flex md:w-1/2 lg:w-3/5 bg-pattern relative items-center justify-center p-12 overflow-hidden">
            <div class="absolute top-0 left-0 w-96 h-96 bg-blue-400/20 rounded-full blur-[120px] -ml-20 -mt-20"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-indigo-400/20 rounded-full blur-[120px] -mr-20 -mb-20">
            </div>

            <div class="relative z-10 text-center lg:text-left max-w-xl">
                <div
                    class="w-20 h-20 bg-white/10 backdrop-blur-md rounded-3xl flex items-center justify-center shadow-2xl mb-8 mx-auto lg:mx-0 border border-white/20">
                    <i class="fas fa-user-plus text-4xl text-white"></i>
                </div>
                <h2 class="text-4xl lg:text-5xl font-extrabold text-white leading-tight mb-6">
                    Bergabung dengan <span class="text-blue-300">Perpustakaan Digital</span>
                </h2>
                <p class="text-blue-100 text-lg mb-8 leading-relaxed">
                    Daftar sekarang untuk menikmati akses ke ribuan koleksi buku, pinjam buku secara online, dan pantau
                    riwayat peminjaman Anda dengan mudah.
                </p>

                <div class="space-y-4">
                    <div
                        class="flex items-center space-x-4 bg-white/10 backdrop-blur-md border border-white/20 p-4 rounded-2xl">
                        <div class="w-10 h-10 bg-blue-500/30 rounded-xl flex items-center justify-center">
                            <i class="fas fa-book text-blue-300"></i>
                        </div>
                        <div class="text-left">
                            <p class="text-white font-semibold">Akses Koleksi Buku</p>
                            <p class="text-blue-200 text-sm">Ribuan buku dari berbagai kategori</p>
                        </div>
                    </div>
                    <div
                        class="flex items-center space-x-4 bg-white/10 backdrop-blur-md border border-white/20 p-4 rounded-2xl">
                        <div class="w-10 h-10 bg-green-500/30 rounded-xl flex items-center justify-center">
                            <i class="fas fa-laptop text-green-300"></i>
                        </div>
                        <div class="text-left">
                            <p class="text-white font-semibold">Peminjaman Online</p>
                            <p class="text-blue-200 text-sm">Pinjam buku dari mana saja</p>
                        </div>
                    </div>
                    <div
                        class="flex items-center space-x-4 bg-white/10 backdrop-blur-md border border-white/20 p-4 rounded-2xl">
                        <div class="w-10 h-10 bg-purple-500/30 rounded-xl flex items-center justify-center">
                            <i class="fas fa-bell text-purple-300"></i>
                        </div>
                        <div class="text-left">
                            <p class="text-white font-semibold">Notifikasi Otomatis</p>
                            <p class="text-blue-200 text-sm">Tenggat waktu & status peminjaman</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Register Form -->
        <div class="flex-1 flex items-center justify-center p-8 bg-white">
            <div class="w-full max-w-md">
                <!-- Mobile Logo -->
                <div class="md:hidden text-center mb-8">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-xl shadow-blue-500/30 mb-4 mx-auto">
                        <i class="fas fa-user-plus text-2xl text-white"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-900">Perpustakaan Digital</h1>
                </div>

                <div class="mb-8">
                    <h1 class="text-3xl font-extrabold text-slate-900 mb-2">Daftar Akun</h1>
                    <p class="text-slate-500">Isi data di bawah untuk membuat akun anggota</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Nama
                            Lengkap</label>
                        <div class="relative group">
                            <div
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none group-focus-within:text-blue-600 transition-colors">
                                <i class="fas fa-user text-slate-400"></i>
                            </div>
                            <input type="text" name="name" id="name"
                                class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all placeholder:text-slate-400 text-slate-800"
                                placeholder="John Doe" value="{{ old('name') }}" required autofocus>
                        </div>
                        @error('name')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-circle-exclamation mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Alamat
                            Email</label>
                        <div class="relative group">
                            <div
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none group-focus-within:text-blue-600 transition-colors">
                                <i class="fas fa-envelope text-slate-400"></i>
                            </div>
                            <input type="email" name="email" id="email"
                                class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all placeholder:text-slate-400 text-slate-800"
                                placeholder="nama@email.com" value="{{ old('email') }}" required>
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-circle-exclamation mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div x-data="{ show: false }">
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Kata Sandi</label>
                        <div class="relative group">
                            <div
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none group-focus-within:text-blue-600 transition-colors">
                                <i class="fas fa-lock text-slate-400"></i>
                            </div>
                            <input :type="show ? 'text' : 'password'" name="password" id="password"
                                class="block w-full pl-11 pr-12 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all placeholder:text-slate-400 text-slate-800"
                                placeholder="Min. 8 karakter" required>

                            <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-blue-600 transition-colors">
                                <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-circle-exclamation mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div x-data="{ show: false }">
                        <label for="password_confirmation"
                            class="block text-sm font-semibold text-slate-700 mb-2">Konfirmasi Kata Sandi</label>
                        <div class="relative group">
                            <div
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none group-focus-within:text-blue-600 transition-colors">
                                <i class="fas fa-lock text-slate-400"></i>
                            </div>
                            <input :type="show ? 'text' : 'password'" name="password_confirmation"
                                id="password_confirmation"
                                class="block w-full pl-11 pr-12 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all placeholder:text-slate-400 text-slate-800"
                                placeholder="Ulangi kata sandi" required>

                            <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-blue-600 transition-colors">
                                <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-circle-exclamation mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Terms -->
                    <div class="flex items-start">
                        <input type="checkbox" id="terms" name="terms"
                            class="w-4 h-4 mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500" required>
                        <label for="terms" class="ml-2 text-sm text-slate-600">
                            Saya setuju dengan <a href="#" class="text-blue-600 hover:underline">Syarat &
                                Ketentuan</a> dan <a href="#" class="text-blue-600 hover:underline">Kebijakan
                                Privasi</a>
                        </label>
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold py-3.5 px-6 rounded-xl shadow-lg shadow-blue-500/25 transform transition active:scale-[0.98] hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Daftar Sekarang
                    </button>
                </form>

                <!-- Login Link -->
                <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                    <p class="text-sm text-slate-600">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                            Masuk Sekarang
                        </a>
                    </p>
                </div>

                <!-- Back Link -->
                <div class="mt-6 text-center">
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-blue-600 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Beranda
                    </a>
                </div>

                <p class="mt-8 text-center text-xs text-slate-400 font-medium">
                    &copy; {{ date('Y') }} Perpustakaan Digital. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</body>

</html>
