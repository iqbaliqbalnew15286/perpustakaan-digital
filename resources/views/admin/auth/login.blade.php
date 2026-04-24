<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - E-Library System</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }

        .bg-pattern {
            background-color: #0f172a;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cg fill-rule='evenodd'%3E%3Cg fill='%231e293b' fill-opacity='0.4'%3E%3Cpath d='M92.4 44.4C91 44.5 90 45.5 90 47v2c0 1.5 1 2.5 2.4 2.6 1.4.1 2.6-1 2.6-2.4V47c0-1.4-1.2-2.5-2.6-2.6zM9 44.4C7.5 44.5 6.5 45.5 6.5 47v2c0 1.5 1 2.5 2.4 2.6 1.4.1 2.6-1 2.6-2.4V47c0-1.4-1.2-2.5-2.6-2.6zM27 73.4c-1.4.1-2.5 1.1-2.5 2.6v2c0 1.4 1.1 2.5 2.5 2.6 1.4.1 2.5-1 2.5-2.4v-2c0-1.4-1.1-2.5-2.5-2.6zm54 0c-1.4.1-2.5 1.1-2.5 2.6v2c0 1.4 1.1 2.5 2.5 2.6 1.4.1 2.5-1 2.5-2.4v-2c0-1.4-1.1-2.5-2.5-2.6zM45 10.4c-1.4.1-2.5 1.1-2.5 2.6v2c0 1.4 1.1 2.5 2.5 2.6 1.4.1 2.5-1 2.5-2.4v-2c0-1.4-1.1-2.5-2.5-2.6zm54 0c-1.4.1-2.5 1.1-2.5 2.6v2c0 1.4 1.1 2.5 2.5 2.6 1.4.1 2.5-1 2.5-2.4v-2c0-1.4-1.1-2.5-2.5-2.6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>

<body class="bg-slate-50 antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">

        <div class="hidden md:flex md:w-1/2 lg:w-3/5 bg-pattern relative items-center justify-center p-12 overflow-hidden">
            <div class="absolute top-0 left-0 w-96 h-96 bg-indigo-600/20 rounded-full blur-[120px] -ml-20 -mt-20"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-600/20 rounded-full blur-[120px] -mr-20 -mb-20"></div>

            <div class="relative z-10 text-center lg:text-left max-w-xl">
                <div class="w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-2xl shadow-indigo-500/40 mb-8 mx-auto lg:mx-0">
                    <i class="fas fa-book-open text-3xl text-white"></i>
                </div>
                <h2 class="text-4xl lg:text-5xl font-extrabold text-white leading-tight mb-6">
                    Kelola Koleksi <span class="text-indigo-400">Perpustakaan</span> dengan Lebih Cerdas.
                </h2>
                <p class="text-slate-400 text-lg mb-8 leading-relaxed">
                    Panel administrasi terpusat untuk memantau sirkulasi buku, manajemen anggota, dan laporan statistik dalam satu dashboard yang intuitif.
                </p>

                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-slate-800/40 backdrop-blur-md border border-slate-700/50 p-4 rounded-xl text-left">
                        <p class="text-indigo-400 font-bold text-xl mb-1">99.9%</p>
                        <p class="text-slate-400 text-sm">System Uptime</p>
                    </div>
                    <div class="bg-slate-800/40 backdrop-blur-md border border-slate-700/50 p-4 rounded-xl text-left">
                        <p class="text-indigo-400 font-bold text-xl mb-1">Real-time</p>
                        <p class="text-slate-400 text-sm">Data Sync</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex-1 flex items-center justify-center p-8 bg-white">
            <div class="w-full max-w-md">
                <div class="md:hidden text-center mb-8">
                    <div class="w-14 h-14 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-xl shadow-indigo-500/30 mb-4 mx-auto">
                        <i class="fas fa-book-open text-2xl text-white"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-900">Perpustakaan</h1>
                </div>

                <div class="mb-10 text-center md:text-left">
                    <h1 class="text-3xl font-extrabold text-slate-900 mb-2">Selamat Datang</h1>
                    <p class="text-slate-500 italic">Silakan masuk menggunakan akun administrator Anda.</p>
                </div>

                <form method="POST" action="{{ route('admin.login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Alamat Email</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none group-focus-within:text-indigo-600 transition-colors">
                                <i class="fas fa-envelope text-slate-400"></i>
                            </div>
                            <input type="email" name="email" id="email"
                                class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition-all placeholder:text-slate-400"
                                placeholder="admin@pusnas.com"
                                value="{{ old('email') }}" required autofocus>
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600 flex items-center italic">
                                <i class="fas fa-circle-exclamation mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div x-data="{ show: false }">
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none group-focus-within:text-indigo-600 transition-colors">
                                <i class="fas fa-lock text-slate-400"></i>
                            </div>
                            <input :type="show ? 'text' : 'password'" name="password" id="password"
                                class="block w-full pl-11 pr-12 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition-all placeholder:text-slate-400"
                                placeholder="••••••••"
                                required>

                            <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-indigo-600 transition-colors">
                                <i class="fas" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600 flex items-center italic">
                                <i class="fas fa-circle-exclamation mr-1"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-slate-600 font-medium">Biarkan saya tetap masuk</span>
                        </label>
                    </div>

                    <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg shadow-indigo-600/20 transform transition active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Masuk Sekarang
                    </button>
                </form>

                <div class="mt-10 pt-6 border-t border-slate-100">
                    <a href="{{ route('home') }}" class="group flex items-center justify-center text-sm font-semibold text-slate-500 hover:text-indigo-600 transition-colors">
                        <i class="fas fa-arrow-left mr-2 transform group-hover:-translate-x-1 transition-transform"></i>
                        Kembali ke Beranda
                    </a>
                </div>

                <p class="mt-8 text-center text-xs text-slate-400 font-medium">
                    &copy; {{ date('Y') }} E-Library System. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</body>

</html>
