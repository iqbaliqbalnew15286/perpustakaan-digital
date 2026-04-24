@extends('layouts.user')

@section('title', 'Beranda')

@section('content')
    <section class="mb-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-6">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 mb-1">
                    @auth('web')
                        Good Morning, {{ explode(' ', auth()->user()->name)[0] }}
                    @else
                        Welcome, Tamu
                    @endauth
                </h1>
                <p class="text-gray-500 text-sm">
                    We've found 12 new books you might love based on your reading history.
                </p>
            </div>
            <a href="#"
                class="text-sm font-bold text-blue-600 hover:text-blue-800 flex items-center mt-4 sm:mt-0 transition-colors">
                View Reading Insights <i class="fas fa-arrow-trend-up ml-2"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <div
                class="lg:col-span-8 relative rounded-[2rem] overflow-hidden bg-gray-900 min-h-[320px] shadow-sm flex flex-col justify-end p-8 lg:p-10 group">
                <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?q=80&w=1200&auto=format&fit=crop"
                    class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:scale-105 transition-transform duration-700"
                    alt="Bookshelf Background">

                <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/50 to-transparent"></div>

                <div class="relative z-10 max-w-lg">
                    <span
                        class="inline-block px-3 py-1 bg-blue-600 text-white text-[10px] font-bold uppercase tracking-widest rounded-full mb-4">
                        Editor's Pick
                    </span>

                    <h2 class="text-4xl font-bold text-white mb-3">The Silent Patient</h2>

                    <p class="text-gray-300 text-sm mb-8 leading-relaxed max-w-md">
                        A shocking psychological thriller of a woman's act of violence against her husband—and of the
                        therapist obsessed with uncovering her motive.
                    </p>

                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        <button
                            class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl transition-colors shadow-lg shadow-blue-600/30">
                            Start Reading
                        </button>
                        <button
                            class="px-6 py-3 bg-[#4A3B32]/90 hover:bg-[#4A3B32] backdrop-blur-md text-white text-sm font-bold rounded-xl transition-colors border border-white/10">
                            Add to List
                        </button>
                    </div>
                </div>
            </div>

            <div
                class="lg:col-span-4 bg-[#EEF2FF] rounded-[2rem] p-8 flex flex-col justify-between border border-blue-100 shadow-sm">
                <div>
                    <div class="flex items-center text-blue-600 text-sm font-bold mb-4">
                        <i class="fas fa-sparkles mr-2"></i> Smart Recommendation
                    </div>

                    <h3 class="text-xl font-bold text-gray-900 mb-6 leading-tight">
                        Because you read "Atomic Habits"
                    </h3>

                    <div class="flex items-center space-x-4 bg-white/60 backdrop-blur-sm p-4 rounded-2xl">
                        <div
                            class="w-16 h-24 bg-gray-800 rounded-lg shadow-md flex-shrink-0 overflow-hidden border border-gray-200">
                            <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?q=80&w=200&auto=format&fit=crop"
                                class="w-full h-full object-cover" alt="The Power of Habit">
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-base leading-tight">The Power of Habit</h4>
                            <p class="text-xs text-gray-500 mt-1 italic">Charles Duhigg</p>
                            <div class="flex text-yellow-400 text-[10px] mt-2 space-x-0.5">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <button
                    class="w-full mt-6 py-3 bg-[#E0E7FF] hover:bg-blue-100 text-blue-700 text-sm font-bold rounded-xl transition-colors border border-blue-200/50">
                    Quick Borrow
                </button>
            </div>

        </div>
    </section>

    <section class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-900">Trending Now</h2>
            <div class="flex space-x-2">
                <button
                    class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center text-gray-400 hover:text-gray-900 hover:border-gray-300 transition-colors">
                    <i class="fas fa-chevron-left text-xs"></i>
                </button>
                <button
                    class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center text-gray-900 hover:bg-gray-50 transition-colors">
                    <i class="fas fa-chevron-right text-xs"></i>
                </button>
            </div>
        </div>

        <style>
            .hide-scrollbar::-webkit-scrollbar {
                display: none;
            }

            .hide-scrollbar {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }
        </style>

        <div class="flex space-x-6 overflow-x-auto pb-6 hide-scrollbar cursor-grab active:cursor-grabbing">
            @php
                // Ambil data buku dari database
                $trendingBooks = \App\Models\Book::latest()->take(6)->get();
            @endphp

            @forelse($trendingBooks as $book)
                <div class="flex-none w-[160px] group cursor-pointer">
                    <div
                        class="w-full h-[240px] rounded-2xl overflow-hidden shadow-sm border border-gray-100 group-hover:shadow-xl group-hover:-translate-y-1 transition-all duration-300 mb-4 bg-gray-50 flex items-center justify-center">
                        <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://ui-avatars.com/api/?name=' . urlencode($book->title) . '&background=f3f4f6&color=111827&size=512' }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            alt="{{ $book->title }}">
                    </div>
                    <h4
                        class="font-bold text-gray-900 text-sm leading-tight group-hover:text-blue-600 transition-colors line-clamp-1">
                        {{ $book->title }}</h4>
                    <p class="text-xs text-gray-500 mt-1 line-clamp-1">{{ $book->author ?? 'Unknown Author' }}</p>
                </div>
            @empty
                <div class="w-full py-10 text-center text-gray-400 text-sm">
                    Belum ada buku yang trending saat ini.
                </div>
            @endforelse
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-20">

        <div>
            <h2 class="text-xl font-bold text-gray-900 mb-6">Recent Activities</h2>
            <div class="space-y-4">

                <div
                    class="bg-white p-5 rounded-2xl flex items-center justify-between border border-gray-100 shadow-sm hover:shadow-md transition-shadow cursor-pointer">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-green-600">
                            <i class="fas fa-arrow-down text-sm"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm">Returned "Educated"</p>
                            <p class="text-xs text-gray-500 mt-0.5">2 hours ago • Overdue: None</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-gray-400">+12 pts</span>
                </div>

                <div
                    class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow cursor-pointer flex flex-col justify-center">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600">
                                <i class="fas fa-book-open text-sm"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 text-sm">Started "Dune"</p>
                                <p class="text-xs text-gray-500 mt-0.5">Yesterday • Page 42 of 612</p>
                            </div>
                        </div>
                        <div class="w-16 bg-gray-100 rounded-full h-1.5 relative">
                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 15%"></div>
                            <div class="absolute top-1/2 -translate-y-1/2 w-2 h-2 bg-blue-600 rounded-full"
                                style="left: 15%"></div>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-white p-5 rounded-2xl flex items-center justify-between border border-gray-100 shadow-sm hover:shadow-md transition-shadow cursor-pointer">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center text-orange-500">
                            <i class="far fa-calendar-alt text-sm"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm">Reservation Ready</p>
                            <p class="text-xs text-gray-500 mt-0.5">Pickup: Central Branch</p>
                        </div>
                    </div>
                    <a href="#" class="text-xs font-bold text-blue-600 hover:underline">Details</a>
                </div>

            </div>
        </div>

        <div>
            <h2 class="text-xl font-bold text-gray-900 mb-6">Your Reading Lists</h2>
            <div class="grid grid-cols-2 gap-4 h-[calc(100%-3rem)]">

                <div
                    class="bg-blue-600 rounded-3xl p-6 flex flex-col justify-between cursor-pointer hover:bg-blue-700 transition-colors shadow-sm min-h-[140px]">
                    <i class="fas fa-sparkles text-white/90 text-xl"></i>
                    <div class="mt-6">
                        <h3 class="font-bold text-white text-base">AI Curated Picks</h3>
                        <p class="text-white/70 text-xs mt-1">24 Books • Personal</p>
                    </div>
                </div>

                <div
                    class="bg-white rounded-3xl p-6 flex flex-col justify-between cursor-pointer border border-gray-100 shadow-sm hover:shadow-md transition-shadow min-h-[140px]">
                    <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-400">
                        <i class="fas fa-plus text-sm"></i>
                    </div>
                    <div class="mt-6">
                        <h3 class="font-bold text-gray-900 text-base">Create New List</h3>
                        <p class="text-gray-500 text-xs mt-1">Organize your reading</p>
                    </div>
                </div>

                <div
                    class="bg-white rounded-3xl p-6 flex flex-col justify-between cursor-pointer border border-gray-100 shadow-sm hover:shadow-md transition-shadow min-h-[140px]">
                    <div class="flex -space-x-3">
                        <div class="w-8 h-10 bg-[#f5e6d3] rounded shadow-sm border border-white"></div>
                        <div class="w-8 h-10 bg-[#e2efe1] rounded shadow-sm border border-white"></div>
                    </div>
                    <div class="mt-6">
                        <h3 class="font-bold text-gray-900 text-sm">Summer Reads</h3>
                        <p class="text-gray-500 text-xs mt-1">8 Books</p>
                    </div>
                </div>

                <div
                    class="bg-white rounded-3xl p-6 flex flex-col justify-between cursor-pointer border border-gray-100 shadow-sm hover:shadow-md transition-shadow min-h-[140px]">
                    <div class="w-6 h-6 text-blue-600 flex items-center justify-center">
                        <i class="fas fa-certificate text-xl"></i>
                        <i class="fas fa-check text-white text-[10px] absolute"></i>
                    </div>
                    <div class="mt-6">
                        <h3 class="font-bold text-gray-900 text-sm">Must Reads 2024</h3>
                        <p class="text-gray-500 text-xs mt-1">15 Books</p>
                    </div>
                </div>

            </div>
        </div>

    </section>

    <section class="mb-20">
        <div
            class="bg-white rounded-[2rem] p-8 lg:p-16 border border-gray-100 shadow-sm flex flex-col lg:flex-row gap-12 items-center">

            <div class="flex-1">
                <div class="flex items-center text-blue-600 text-sm font-bold mb-4">
                    <i class="fas fa-layer-group mr-2"></i> Core Features
                </div>
                <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 tracking-tight leading-tight mb-8">
                    Pengalaman Baca Premium untuk Semua Anggota.
                </h2>

                <div class="grid sm:grid-cols-2 gap-6">
                    <div
                        class="p-6 bg-gray-50 rounded-2xl border border-gray-100 hover:border-blue-100 hover:bg-blue-50/50 transition-colors">
                        <div
                            class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-blue-600 mb-4 shadow-sm border border-gray-100">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-2">Instan Approval</h4>
                        <p class="text-gray-500 text-xs leading-relaxed">Pinjam buku tanpa harus menunggu lama, sistem kami
                            bekerja secara otomatis 24/7.</p>
                    </div>

                    <div
                        class="p-6 bg-gray-50 rounded-2xl border border-gray-100 hover:border-blue-100 hover:bg-blue-50/50 transition-colors">
                        <div
                            class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-blue-600 mb-4 shadow-sm border border-gray-100">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-2">Sistem Aman</h4>
                        <p class="text-gray-500 text-xs leading-relaxed">Data peminjaman dan privasi Anda terenkripsi
                            dengan standar keamanan tinggi.</p>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-[400px]">
                <div class="bg-gray-900 p-8 rounded-[2rem] shadow-xl relative mt-4 lg:mt-0 group">
                    <i
                        class="fas fa-quote-right text-6xl text-gray-800 absolute top-6 right-6 z-0 transition-transform group-hover:scale-110"></i>

                    <div class="relative z-10">
                        <div class="flex items-center space-x-4 mb-6">
                            <img src="https://ui-avatars.com/api/?name=Ahmad+Syarif&background=f3f4f6&color=111827"
                                alt="Ahmad Syarif" class="w-12 h-12 rounded-full border-2 border-gray-700">
                            <div>
                                <p class="font-bold text-white text-sm">Ahmad Syarif</p>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mt-0.5">Verified
                                    Reader</p>
                            </div>
                        </div>
                        <p class="text-gray-300 text-sm leading-relaxed italic">
                            "Platform ini benar-benar mengubah cara saya membaca. Meminjam buku jadi sangat praktis dan
                            tampilan dashboard-nya sangat modern serta responsif!"
                        </p>

                        <div class="flex text-yellow-400 text-xs mt-6 space-x-1">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="mb-20 grid lg:grid-cols-2 gap-12 items-center">
        <div class="order-2 lg:order-1 relative">
            <div class="aspect-[4/3] rounded-[2rem] overflow-hidden shadow-lg border border-gray-100">
                <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?q=80&w=1000&auto=format&fit=crop"
                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                    alt="Library Interior">
            </div>
            <div
                class="absolute -bottom-6 -right-6 bg-white p-4 rounded-2xl shadow-xl border border-gray-100 hidden md:flex items-center space-x-4">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-green-600">
                    <i class="fas fa-leaf"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Initiative</p>
                    <p class="font-bold text-gray-900 text-sm">100% Paperless</p>
                </div>
            </div>
        </div>

        <div class="order-1 lg:order-2 pl-0 lg:pl-8">
            <div class="flex items-center text-blue-600 text-sm font-bold mb-4">
                <i class="fas fa-fingerprint mr-2"></i> Our Identity
            </div>
            <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 tracking-tight leading-tight mb-6">
                Membangun Jembatan Ilmu di Era Digital.
            </h2>
            <p class="text-gray-500 leading-relaxed mb-8 text-sm">
                Kami percaya bahwa pengetahuan harus mudah diakses oleh siapa saja. Melalui platform ini, kami mendigitalkan
                ribuan koleksi literasi untuk memastikan Anda bisa belajar kapan saja, di mana saja, tanpa hambatan fisik.
            </p>

            <div class="grid grid-cols-2 gap-6 mb-8">
                <div class="p-5 bg-gray-50 rounded-2xl border border-gray-100">
                    <p class="text-xl font-extrabold text-gray-900">Digital First</p>
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest mt-1">Approach</p>
                </div>
                <div class="p-5 bg-gray-50 rounded-2xl border border-gray-100">
                    <p class="text-xl font-extrabold text-gray-900">Eco Friendly</p>
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest mt-1">Environment</p>
                </div>
            </div>

            <button class="flex items-center space-x-3 text-gray-900 hover:text-blue-600 transition-colors group">
                <div
                    class="w-10 h-10 rounded-full border border-gray-200 group-hover:border-blue-600 flex items-center justify-center transition-colors">
                    <i class="fas fa-play text-xs ml-0.5"></i>
                </div>
                <span class="font-bold text-sm">Tonton Video Kami</span>
            </button>
        </div>
    </section>

    <section class="bg-gray-900 rounded-[2rem] p-12 lg:p-24 text-center relative overflow-hidden mb-12 shadow-xl">
        <div class="absolute inset-0 opacity-5"
            style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 24px 24px;"></div>

        <div class="relative z-10 max-w-2xl mx-auto">
            <h2 class="text-4xl lg:text-5xl font-extrabold text-white mb-6 tracking-tight">Siap Menjelajahi Dunia?</h2>
            <p class="text-gray-400 mb-10 text-sm md:text-base">
                Bergabunglah dengan ribuan pembaca lainnya dan rasakan kemudahan akses literasi tanpa batas sekarang juga.
            </p>

            @auth
                <a href="{{ route('user.dashboard') }}"
                    class="inline-flex items-center justify-center px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold transition-colors shadow-lg shadow-blue-600/30">
                    Buka Dashboard Anda <i class="fas fa-arrow-right ml-2"></i>
                </a>
            @else
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center justify-center px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold transition-colors shadow-lg shadow-blue-600/30">
                        Daftar Akun Baru
                    </a>
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center justify-center px-8 py-3.5 bg-gray-800 hover:bg-gray-700 border border-gray-700 text-white rounded-xl font-bold transition-colors">
                        Masuk Sekarang
                    </a>
                </div>
            @endauth
        </div>
    </section>
@endsection
