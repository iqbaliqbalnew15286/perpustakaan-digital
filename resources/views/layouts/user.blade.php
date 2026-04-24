<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Library Management System - User Panel">
    <title>@yield('title', 'Dashboard') - Perpustakaan Digital</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f7ff',
                            100: '#e0effe',
                            200: '#bae0fd',
                            300: '#7cc8fb',
                            400: '#38acf8',
                            500: '#0e91e9',
                            600: '#0274c7',
                            700: '#035ca1',
                            800: '#074f85',
                            900: '#0c426e',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }

        body {
            background-color: #f8fafc;
            background-image:
                radial-gradient(at 0% 0%, rgba(59, 130, 246, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(99, 102, 241, 0.05) 0px, transparent 50%);
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px) saturate(180%);
            -webkit-backdrop-filter: blur(12px) saturate(180%);
        }

        .nav-link-active {
            position: relative;
            color: #2563eb !important;
            background: rgba(37, 99, 235, 0.05);
        }

        .nav-link-active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 3px;
            background: #2563eb;
            border-radius: 10px 10px 0 0;
        }

        .btn-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #4f46e5 100%);
            transition: all 0.3s ease;
        }

        .btn-gradient:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4);
        }
    </style>
</head>

<body class="min-h-screen flex flex-col font-sans antialiased text-slate-900">
    <nav class="glass-nav shadow-sm border-b border-white/20 sticky top-0 z-50" x-data="{ mobileMenuOpen: false, userDropdown: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                        <div class="w-11 h-11 btn-gradient rounded-2xl flex items-center justify-center shadow-lg group-hover:rotate-6 transition-transform duration-300">
                            <i class="fas fa-book-reader text-white text-xl"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-extrabold text-xl tracking-tight text-slate-800 leading-none">LibreDesk</span>
                            <span class="text-[10px] font-bold text-blue-600 uppercase tracking-[0.2em]">User Panel</span>
                        </div>
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-1">
                    @php
                        $navItems = [
                            ['route' => 'home', 'label' => 'Beranda', 'icon' => 'fa-house'],
                            ['route' => 'user.dashboard', 'label' => 'Dashboard', 'icon' => 'fa-chart-pie'],
                            ['route' => 'user.books.index', 'label' => 'Jelajahi', 'icon' => 'fa-magnifying-glass'],
                            ['route' => 'user.my-loans', 'label' => 'Peminjaman', 'icon' => 'fa-clock-rotate-left'],
                        ];
                    @endphp

                    @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                        class="px-5 py-2.5 rounded-2xl text-sm font-bold tracking-tight transition-all duration-200 flex items-center space-x-2 {{ request()->routeIs($item['route']) ? 'nav-link-active text-blue-600' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-100/50' }}">
                        <i class="fas {{ $item['icon'] }} text-base"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                    @endforeach

                    <div class="h-8 w-[1px] bg-slate-200 mx-4"></div>

                    <div class="relative" x-data="{ dropdownOpen: false }">
                        <button @click="dropdownOpen = !dropdownOpen"
                            class="flex items-center space-x-3 p-1.5 pr-4 rounded-2xl hover:bg-slate-100/80 transition-all border border-transparent hover:border-slate-200">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-slate-100 to-white flex items-center justify-center text-blue-600 shadow-inner border border-slate-200 font-bold">
                                {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                            </div>
                            <div class="text-left hidden lg:block">
                                <p class="text-xs font-black text-slate-800 leading-none mb-1">{{ auth()->user()->name ?? 'Guest User' }}</p>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Verified Member</p>
                            </div>
                            <i class="fas fa-chevron-down text-[10px] text-slate-400 transition-transform duration-300" :class="dropdownOpen ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="dropdownOpen" @click.away="dropdownOpen = false" x-cloak
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                            class="absolute right-0 mt-3 w-64 bg-white/95 backdrop-blur-xl rounded-[2rem] shadow-2xl shadow-blue-900/10 border border-slate-100 p-2 z-50">

                            <div class="px-5 py-4 border-b border-slate-50">
                                <p class="text-sm font-black text-slate-800">{{ auth()->user()->name ?? 'User' }}</p>
                                <p class="text-xs font-medium text-slate-500 truncate">{{ auth()->user()->email ?? '' }}</p>
                            </div>

                            <div class="p-2 space-y-1">
                                <a href="{{ route('user.profile.edit') }}"
                                    class="flex items-center px-4 py-3 text-sm font-bold text-slate-600 hover:bg-blue-50 hover:text-blue-600 rounded-2xl transition-all">
                                    <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center mr-3 group-hover:bg-white">
                                        <i class="fas fa-user-gear text-xs"></i>
                                    </div>
                                    Pengaturan Profil
                                </a>

                                <form method="POST" action="{{ route('user.logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full flex items-center px-4 py-3 text-sm font-bold text-red-500 hover:bg-red-50 rounded-2xl transition-all">
                                        <div class="w-8 h-8 rounded-lg bg-red-50/50 flex items-center justify-center mr-3">
                                            <i class="fas fa-arrow-right-from-bracket text-xs"></i>
                                        </div>
                                        Keluar Sesi
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-600 flex items-center justify-center hover:bg-blue-50 hover:text-blue-600 transition-all">
                        <i class="fas fa-bars-staggered text-xl" x-show="!mobileMenuOpen"></i>
                        <i class="fas fa-xmark text-xl" x-show="mobileMenuOpen"></i>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="mobileMenuOpen" x-transition x-cloak class="md:hidden bg-white border-t border-slate-100 shadow-2xl">
            <div class="px-4 pt-4 pb-6 space-y-2">
                @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}"
                    class="flex items-center px-5 py-4 rounded-2xl text-base font-bold {{ request()->routeIs($item['route']) ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-50' }}">
                    <i class="fas {{ $item['icon'] }} w-8 text-lg"></i> {{ $item['label'] }}
                </a>
                @endforeach
                <div class="pt-4 mt-4 border-t border-slate-100">
                    <a href="{{ route('user.profile.edit') }}" class="flex items-center px-5 py-4 rounded-2xl text-base font-bold text-slate-600">
                        <i class="fas fa-user-gear w-8 text-lg"></i> Pengaturan
                    </a>
                    <form method="POST" action="{{ route('user.logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-5 py-4 rounded-2xl text-base font-bold text-red-500">
                            <i class="fas fa-sign-out-alt w-8 text-lg"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">
        <div class="max-w-4xl mx-auto">
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                    class="mb-8 p-5 bg-white border-l-4 border-emerald-500 shadow-sm rounded-2xl flex items-center justify-between animate-bounce-short">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center mr-4 text-emerald-600">
                            <i class="fas fa-check-double"></i>
                        </div>
                        <div>
                            <p class="text-sm font-black text-slate-800">Berhasil!</p>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-tighter">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button @click="show = false" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times"></i></button>
                </div>
            @endif

            @if (session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                    class="mb-8 p-5 bg-white border-l-4 border-red-500 shadow-sm rounded-2xl flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-4 text-red-600">
                            <i class="fas fa-triangle-exclamation"></i>
                        </div>
                        <div>
                            <p class="text-sm font-black text-slate-800">Ups, Ada Masalah</p>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-tighter">{{ session('error') }}</p>
                        </div>
                    </div>
                    <button @click="show = false" class="text-slate-400 hover:text-slate-600"><i class="fas fa-times"></i></button>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="mt-auto py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/50 backdrop-blur-sm border border-slate-200/60 rounded-[2.5rem] p-10">
                <div class="flex flex-col md:flex-row justify-between items-center space-y-6 md:space-y-0">
                    <div class="flex flex-col items-center md:items-start space-y-2">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 btn-gradient rounded-xl flex items-center justify-center">
                                <i class="fas fa-book-reader text-white text-xs"></i>
                            </div>
                            <span class="font-black text-slate-800 tracking-tight">LibreDesk.</span>
                        </div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest text-center md:text-left">
                            Sistem Manajemen Perpustakaan Pintar & Terpadu
                        </p>
                    </div>

                    <div class="flex items-center space-x-8">
                        <a href="#" class="text-xs font-black text-slate-400 hover:text-blue-600 uppercase tracking-tighter transition-colors">Privacy</a>
                        <a href="#" class="text-xs font-black text-slate-400 hover:text-blue-600 uppercase tracking-tighter transition-colors">Terms</a>
                        <a href="#" class="text-xs font-black text-slate-400 hover:text-blue-600 uppercase tracking-tighter transition-colors">Help Center</a>
                    </div>

                    <div class="text-center md:text-right">
                        <p class="text-xs font-bold text-slate-500">
                            &copy; {{ date('Y') }} LibreDesk Team.
                        </p>
                        <p class="text-[10px] font-medium text-slate-400 mt-1">Version 2.4.0-build</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
