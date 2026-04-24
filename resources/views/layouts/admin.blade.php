<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - LibAdmin Pro</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -0.02em;
            background-color: #f8fafc;
        }
        [x-cloak] { display: none !important; }

        .sidebar-transition { transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); }

        /* Glassmorphism Effect */
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Active State Floating */
        .nav-item-active {
            background: white;
            color: #2563eb !important;
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.1), 0 4px 6px -2px rgba(37, 99, 235, 0.05);
            transform: translateX(4px);
        }

        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(0px); }
        }
        .animate-float { animation: float 3s ease-in-out infinite; }
    </style>
</head>
<body class="text-slate-900 overflow-hidden">

    <div x-data="{ sidebarOpen: true, profileOpen: false, notificationsOpen: false }" class="h-screen flex">

        <aside
            :class="sidebarOpen ? 'w-80' : 'w-24'"
            class="sidebar-transition bg-[#F1F5F9]/50 border-r border-slate-200 flex flex-col z-50 relative px-4">

            <div class="h-20 flex items-center px-4 mb-4 flex-shrink-0">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-tr from-blue-600 to-indigo-500 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-200 animate-float">
                        <i class="fas fa-layer-group text-white text-xl"></i>
                    </div>
                    <div x-show="sidebarOpen" x-transition.opacity class="flex flex-col">
                        <span class="font-extrabold text-xl text-slate-800 tracking-tight leading-none">LibAdmin</span>
                        <span class="text-[10px] font-bold text-blue-600 uppercase tracking-[0.2em] mt-1">Management</span>
                    </div>
                </div>
            </div>

            <nav class="flex-1 space-y-2 overflow-y-auto custom-scrollbar pr-2">
                @php
                    $menu = [
                        ['route' => 'admin.dashboard', 'icon' => 'fa-compass', 'label' => 'Overview'],
                        ['route' => 'admin.books.index', 'icon' => 'fa-book-bookmark', 'label' => 'Inventory'],
                        ['route' => 'admin.categories.index', 'icon' => 'fa-shapes', 'label' => 'Categories'],
                        ['route' => 'admin.transactions.index', 'icon' => 'fa-arrow-right-arrow-left', 'label' => 'Circulation'],
                        ['route' => 'admin.members.index', 'icon' => 'fa-user-astronaut', 'label' => 'Members'],
                        ['route' => 'admin.reports.index', 'icon' => 'fa-chart-mixed', 'alt' => 'fa-chart-pie', 'label' => 'Analytics'],
                    ];
                @endphp

                @foreach($menu as $item)
                <a href="{{ route($item['route']) }}"
                   class="flex items-center space-x-4 px-5 py-4 rounded-2xl transition-all duration-300 group {{ request()->routeIs($item['route']) ? 'nav-item-active' : 'text-slate-500 hover:text-slate-900 hover:bg-white/50' }}">
                    <div class="w-6 flex justify-center">
                        <i class="fas {{ $item['alt'] ?? $item['icon'] }} text-xl {{ request()->routeIs($item['route']) ? 'text-blue-600' : 'opacity-40 group-hover:opacity-100 group-hover:text-blue-500' }}"></i>
                    </div>
                    <span x-show="sidebarOpen" class="font-bold text-[15px] tracking-tight whitespace-nowrap">{{ $item['label'] }}</span>
                </a>
                @endforeach
            </nav>

            <div x-show="sidebarOpen" class="mb-6 p-4 bg-blue-600 rounded-3xl relative overflow-hidden shadow-xl shadow-blue-200">
                <div class="relative z-10">
                    <p class="text-blue-100 text-xs font-bold uppercase tracking-widest opacity-80">Library Pro</p>
                    <p class="text-white text-sm mt-1 font-medium leading-relaxed">Upgrade to Get More Features</p>
                    <button class="mt-3 w-full py-2 bg-white text-blue-600 rounded-xl text-xs font-extrabold hover:bg-blue-50 transition">UPGRADE NOW</button>
                </div>
                <div class="absolute -right-4 -bottom-4 w-20 h-20 bg-blue-500 rounded-full opacity-50"></div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 bg-[#f8fafc]">

            <header class="h-24 flex items-center justify-between px-10 flex-shrink-0">
                <div class="flex items-center space-x-6">
                    <button @click="sidebarOpen = !sidebarOpen" class="group relative w-12 h-12 flex items-center justify-center rounded-2xl bg-white shadow-sm border border-slate-200 hover:border-blue-400 transition-all">
                        <div class="flex flex-col items-end space-y-1">
                            <span class="block w-6 h-0.5 bg-slate-600 group-hover:w-4 transition-all"></span>
                            <span class="block w-4 h-0.5 bg-slate-600 group-hover:w-6 transition-all"></span>
                        </div>
                    </button>
                    <div>
                        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">@yield('header')</h1>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-0.5">Management Panel</p>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <a href="/" target="_blank" class="hidden md:flex items-center space-x-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-600 hover:text-blue-600 hover:border-blue-200 hover:bg-blue-50/50 transition-all font-bold text-sm">
                        <i class="fas fa-external-link-alt text-xs"></i>
                        <span>Lihat Web</span>
                    </a>

                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-slate-200 text-slate-400 hover:text-blue-600 hover:shadow-md transition-all relative">
                            <i class="far fa-bell text-xl"></i>
                            <span class="absolute top-3 right-3 w-2.5 h-2.5 bg-orange-500 rounded-full border-4 border-white"></span>
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-4 w-80 bg-white rounded-3xl shadow-2xl border border-slate-100 p-6 z-50">
                            <h3 class="font-bold text-slate-800 mb-4">Notifications</h3>
                            <p class="text-sm text-slate-400 italic">No new notifications today.</p>
                        </div>
                    </div>

                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-3 p-1.5 pr-4 rounded-2xl bg-white border border-slate-200 hover:shadow-md transition-all">
                            <div class="relative">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::guard('admin')->user()->name ?? 'Admin') }}&background=2563eb&color=fff"
                                     class="w-9 h-9 rounded-xl shadow-lg shadow-blue-100" alt="">
                                <div class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-500 border-2 border-white rounded-full"></div>
                            </div>
                            <div class="hidden lg:block text-left">
                                <p class="text-xs font-extrabold text-slate-900 leading-none capitalize">{{ Auth::guard('admin')->user()->name ?? 'Administrator' }}</p>
                                <p class="text-[10px] font-bold text-blue-600 mt-1 uppercase tracking-tighter">Super Admin</p>
                            </div>
                            <i class="fas fa-chevron-down text-[10px] text-slate-300 transition-transform" :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" @click.away="open = false" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="transform opacity-0 translate-y-4 scale-95"
                             x-transition:enter-end="transform opacity-100 translate-y-0 scale-100"
                             class="absolute right-0 mt-4 w-64 bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden z-50">

                            <div class="p-6 pb-2">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Account</p>
                                <p class="text-sm font-extrabold text-slate-800">{{ Auth::guard('admin')->user()->email ?? 'admin@elib.com' }}</p>
                            </div>

                            <div class="p-4 space-y-1">
                                <a href="#" class="flex items-center space-x-3 px-4 py-3 text-sm font-bold text-slate-600 hover:bg-slate-50 hover:text-blue-600 rounded-2xl transition">
                                    <i class="far fa-user-circle text-lg opacity-50"></i> <span>My Profile</span>
                                </a>

                                <hr class="my-2 border-slate-100 mx-4">

                                <form action="{{ route('admin.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-4 text-sm font-extrabold text-red-500 hover:bg-red-50 rounded-2xl transition group">
                                        <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center group-hover:bg-red-500 group-hover:text-white transition-colors">
                                            <i class="fas fa-power-off"></i>
                                        </div>
                                        <span>Logout Akun</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto custom-scrollbar">
                <div class="p-10 max-w-[1600px] mx-auto">

                    @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                         class="mb-10 flex items-center p-5 bg-emerald-500 text-white rounded-[2rem] shadow-xl shadow-emerald-200 border-none relative overflow-hidden">
                        <div class="relative z-10 flex items-center">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest opacity-80">Success</p>
                                <p class="text-sm font-bold">{{ session('success') }}</p>
                            </div>
                        </div>
                        <button @click="show = false" class="ml-auto relative z-10 opacity-50 hover:opacity-100">
                            <i class="fas fa-times"></i>
                        </button>
                        <div class="absolute -right-4 -top-4 w-20 h-20 bg-white/10 rounded-full"></div>
                    </div>
                    @endif

                    <div class="transition-all duration-700">
                        @yield('content')
                    </div>

                   
                </div>
            </main>

        </div>
    </div>

    @stack('scripts')
</body>
</html>
