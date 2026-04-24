<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the user dashboard.
     */
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'borrowed_books' => $user->transactions()->where('status', 'borrowed')->count(),
            'pending_requests' => $user->transactions()->where('status', 'pending')->count(),
            'returned_books' => $user->transactions()->where('status', 'returned')->count(),
            'total_fines' => $user->getTotalUnpaidFines(),
        ];

        $recentTransactions = $user->transactions()
            ->with('book')
            ->latest()
            ->take(5)
            ->get();

        $availableBooks = Book::where('available_stock', '>', 0)
            ->latest()
            ->take(6)
            ->get();

        return view('user.dashboard', compact('stats', 'recentTransactions', 'availableBooks'));
    }
}

