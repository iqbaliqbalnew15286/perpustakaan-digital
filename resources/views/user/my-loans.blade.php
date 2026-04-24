@extends('layouts.user')

@section('title', 'Peminjaman Saya')

@section('content')
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800 mb-2">Peminjaman Saya</h1>
        <p class="text-slate-500">Kelola dan pantau status peminjaman buku Anda</p>
    </div>

    <!-- Stats Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-500 uppercase font-medium">Dipinjam</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $transactions->where('status', 'borrowed')->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-book text-blue-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-500 uppercase font-medium">Menunggu</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $transactions->where('status', 'pending')->count() }}
                    </p>
                </div>
                <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-500 uppercase font-medium">Dikembalikan</p>
                    <p class="text-2xl font-bold text-green-600">{{ $transactions->where('status', 'returned')->count() }}
                    </p>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-500 uppercase font-medium">Ditolak</p>
                    <p class="text-2xl font-bold text-red-600">{{ $transactions->where('status', 'rejected')->count() }}</p>
                </div>
                <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-times-circle text-red-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mb-6">
        <div class="border-b border-slate-100">
            <div class="flex overflow-x-auto">
                <a href="{{ route('user.my-loans') }}"
                    class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors
                    {{ !request('status') ? 'border-blue-500 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                    Semua
                </a>
                <a href="{{ route('user.my-loans', ['status' => 'pending']) }}"
                    class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors
                    {{ request('status') == 'pending' ? 'border-yellow-500 text-yellow-600' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                    Menunggu
                </a>
                <a href="{{ route('user.my-loans', ['status' => 'borrowed']) }}"
                    class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors
                    {{ request('status') == 'borrowed' ? 'border-blue-500 text-blue-600' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                    Dipinjam
                </a>
                <a href="{{ route('user.my-loans', ['status' => 'returned']) }}"
                    class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors
                    {{ request('status') == 'returned' ? 'border-green-500 text-green-600' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                    Dikembalikan
                </a>
                <a href="{{ route('user.my-loans', ['status' => 'rejected']) }}"
                    class="px-6 py-4 text-sm font-medium whitespace-nowrap border-b-2 transition-colors
                    {{ request('status') == 'rejected' ? 'border-red-500 text-red-600' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
                    Ditolak
                </a>
            </div>
        </div>
    </div>

    <!-- Transactions List -->
    @if ($transactions->count() > 0)
        <div class="space-y-4">
            @foreach ($transactions as $transaction)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 hover:shadow-md transition-all">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <!-- Book Info -->
                        <div class="flex items-start space-x-4">
                            <div
                                class="w-16 h-20 bg-slate-100 rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                                @if ($transaction->book && $transaction->book->cover)
                                    <img src="{{ asset('storage/' . $transaction->book->cover) }}"
                                        alt="{{ $transaction->book->title }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fas fa-book text-2xl text-slate-400"></i>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800 text-lg">
                                    {{ $transaction->book->title ?? 'Buku tidak tersedia' }}</h3>
                                <p class="text-sm text-slate-500">{{ $transaction->book->author ?? '-' }}</p>
                                <div class="flex items-center gap-4 mt-2 text-sm text-slate-500">
                                    <span><i class="fas fa-calendar mr-1"></i>Pinjam:
                                        {{ $transaction->borrow_date->format('d M Y') }}</span>
                                    <span><i class="fas fa-calendar mr-1"></i>Jatuh Tempo:
                                        {{ $transaction->due_date->format('d M Y') }}</span>
                                    @if ($transaction->return_date)
                                        <span><i class="fas fa-calendar-check mr-1"></i>Kembali:
                                            {{ $transaction->return_date->format('d M Y') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Status & Actions -->
                        <div class="flex items-center gap-4 flex-wrap">
                            <!-- Status Badge -->
                            @switch($transaction->status)
                                @case('pending')
                                    <div class="flex flex-col items-end">
                                        <span class="px-4 py-2 bg-yellow-100 text-yellow-700 font-semibold rounded-xl text-sm">
                                            <i class="fas fa-clock mr-2"></i>Menunggu
                                        </span>
                                        <p class="text-xs text-yellow-600 mt-1">Menunggu persetujuan admin</p>
                                    </div>
                                @break

                                @case('borrowed')
                                    <div class="flex flex-col items-end">
                                        <span class="px-4 py-2 bg-blue-100 text-blue-700 font-semibold rounded-xl text-sm">
                                            <i class="fas fa-book mr-2"></i>Dipinjam
                                        </span>
                                        @if ($transaction->due_date)
                                            <?php
                                            $due = \Carbon\Carbon::parse($transaction->due_date);
                                            $now = \Carbon\Carbon::now();
                                            $daysLeft = $now->diffInDays($due, false);
                                            ?>
                                            @if ($daysLeft < 0)
                                                <p class="text-xs text-red-600 mt-1">Terlambat {{ abs($daysLeft) }} hari</p>
                                            @elseif($daysLeft == 0)
                                                <p class="text-xs text-red-600 mt-1">Jatuh tempo hari ini</p>
                                            @else
                                                <p class="text-xs text-blue-600 mt-1">Tersisa {{ $daysLeft }} hari</p>
                                            @endif
                                        @endif
                                    </div>
                                @break

                                @case('returned')
                                    <div class="flex flex-col items-end">
                                        <span class="px-4 py-2 bg-green-100 text-green-700 font-semibold rounded-xl text-sm">
                                            <i class="fas fa-check-circle mr-2"></i>Dikembalikan
                                        </span>
                                        <p class="text-xs text-green-600 mt-1">{{ $transaction->return_date->format('d M Y') }}</p>
                                    </div>
                                @break

                                @case('rejected')
                                    <div class="flex flex-col items-end">
                                        <span class="px-4 py-2 bg-red-100 text-red-700 font-semibold rounded-xl text-sm">
                                            <i class="fas fa-times-circle mr-2"></i>Ditolak
                                        </span>
                                    </div>
                                @break
                            @endswitch
                        </div>
                    </div>

                    <!-- Fine Section -->
                    @if ($transaction->fine_amount > 0)
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                <div class="flex items-center space-x-3">
                                    <div class="flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <span class="font-bold">Denda: Rp
                                            {{ number_format($transaction->fine_amount, 0, ',', '.') }}</span>
                                    </div>

                                    <!-- Fine Status Badge -->
                                    @switch($transaction->fine_status)
                                        @case('unpaid')
                                            <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">
                                                Belum Bayar
                                            </span>
                                        @break

                                        @case('pending')
                                            <span
                                                class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-semibold rounded-full">
                                                Menunggu Verifikasi
                                            </span>
                                        @break

                                        @case('paid')
                                            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">
                                                Lunas
                                            </span>
                                        @break
                                    @endswitch
                                </div>

                                <!-- Fine Payment Upload -->
                                @if ($transaction->fine_status !== 'paid')
                                    <div x-data="{ uploading: false }">
                                        <form action="{{ route('user.transactions.upload-fine', $transaction->id) }}"
                                            method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
                                            @csrf
                                            <input type="file" name="fine_payment_proof" accept="image/*,.pdf"
                                                class="text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                                @change="uploading = true; $el.form.submit()">
                                        </form>
                                        @if ($transaction->fine_payment_proof)
                                            <a href="{{ asset('storage/fine_proofs/' . $transaction->fine_payment_proof) }}"
                                                target="_blank" class="text-blue-600 hover:underline text-sm">
                                                <i class="fas fa-eye mr-1"></i>Lihat Bukti
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap gap-3">
                        @if ($transaction->status == 'borrowed')
                            <!-- Return Book Button with Modal Trigger -->
                            <button type="button"
                                class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition text-sm font-medium"
                                onclick="document.getElementById('returnModal-{{ $transaction->id }}').classList.remove('hidden')">
                                <i class="fas fa-undo mr-2"></i>Kembalikan Buku
                            </button>

                            <!-- Return Book Confirmation Modal -->
                            <div id="returnModal-{{ $transaction->id }}"
                                class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title"
                                role="dialog" aria-modal="true">
                                <div
                                    class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                    <!-- Background overlay -->
                                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                                        aria-hidden="true"
                                        onclick="document.getElementById('returnModal-{{ $transaction->id }}').classList.add('hidden')">
                                    </div>

                                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                                        aria-hidden="true">&#8203;</span>

                                    <!-- Modal content -->
                                    <div
                                        class="relative inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                                        <div class="bg-white px-6 pt-6 pb-6">
                                            <div class="sm:flex sm:items-start">
                                                <div
                                                    class="mx-auto flex-shrink-0 flex items-center justify-center h-14 w-14 rounded-full bg-green-100 sm:mx-0 sm:h-14 sm:w-14">
                                                    <i class="fas fa-undo text-green-600 text-xl"></i>
                                                </div>
                                                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                                    <h3 class="text-lg leading-6 font-bold text-gray-900"
                                                        id="modal-title">
                                                        Kembalikan Buku
                                                    </h3>
                                                    <div class="mt-2">
                                                        <p class="text-sm text-gray-500">
                                                            Apakah Anda yakin ingin mengembalikan buku
                                                            <strong>"{{ $transaction->book->title ?? 'ini' }}"</strong>?
                                                        </p>
                                                        @if ($transaction->due_date)
                                                            <?php
                                                            $due = \Carbon\Carbon::parse($transaction->due_date);
                                                            $now = \Carbon\Carbon::now();
                                                            $daysLeft = $now->diffInDays($due, false);
                                                            ?>
                                                            @if ($daysLeft < 0)
                                                                <p class="mt-2 text-sm text-red-600 font-medium">
                                                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                                                    Buku terlambat {{ abs($daysLeft) }} hari
                                                                </p>
                                                            @elseif($daysLeft == 0)
                                                                <p class="mt-2 text-sm text-red-600 font-medium">
                                                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                                                    Jatuh tempo hari ini
                                                                </p>
                                                            @else
                                                                <p class="mt-2 text-sm text-green-600 font-medium">
                                                                    <i class="fas fa-check-circle mr-1"></i>
                                                                    Tersisa {{ $daysLeft }} hari
                                                                </p>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse">
                                            <form action="{{ route('user.transactions.return', $transaction->id) }}"
                                                method="POST" class="sm:mr-3">
                                                @csrf
                                                <button type="submit"
                                                    class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-5 py-3 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                                                    <i class="fas fa-check mr-2"></i>Ya, Kembalikan
                                                </button>
                                            </form>
                                            <button type="button"
                                                class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-5 py-3 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm"
                                                onclick="document.getElementById('returnModal-{{ $transaction->id }}').classList.add('hidden')">
                                                Batal
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- View Book Button -->
                            @if ($transaction->book)
                                <a href="{{ route('user.books.show', $transaction->book->id) }}"
                                    class="inline-flex items-center px-4 py-2 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 transition text-sm font-medium">
                                    <i class="fas fa-eye mr-2"></i>Lihat Buku
                                </a>
                            @endif

                            <!-- Read Content Button -->
                            @if ($transaction->book && $transaction->book->content)
                                <a href="{{ asset('storage/' . $transaction->book->content) }}" target="_blank"
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition text-sm font-medium">
                                    <i class="fas fa-book-open mr-2"></i>Baca Buku
                                </a>
                            @endif
                        @elseif($transaction->status == 'returned' && $transaction->book)
                            <a href="{{ route('user.books.show', $transaction->book->id) }}"
                                class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-600 rounded-xl hover:bg-blue-100 transition text-sm font-medium">
                                <i class="fas fa-redo mr-2"></i>Pinjam Lagi
                            </a>
                        @elseif($transaction->status == 'pending' && $transaction->book)
                            <a href="{{ route('user.books.show', $transaction->book->id) }}"
                                class="inline-flex items-center px-4 py-2 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 transition text-sm font-medium">
                                <i class="fas fa-eye mr-2"></i>Lihat Buku
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $transactions->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-12 text-center">
            <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-inbox text-3xl text-slate-400"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Belum Ada Peminjaman</h3>
            <p class="text-slate-500 mb-6">Mulai jelajahi koleksi buku kami dan pinjam buku favorit Anda</p>
            <a href="{{ route('user.books.index') }}"
                class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition">
                <i class="fas fa-book-open mr-2"></i>Jelajahi Buku
            </a>
        </div>
    @endif
@endsection
