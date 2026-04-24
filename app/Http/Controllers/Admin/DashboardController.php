<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_categories' => Category::count(),
            'total_members' => User::where('role', 'user')->count(),
            'total_transactions' => Transaction::count(),
            'pending_transactions' => Transaction::where('status', 'pending')->count(),
            'borrowed_books' => Transaction::where('status', 'borrowed')->count(),
            'returned_books' => Transaction::where('status', 'returned')->count(),
            'total_fines' => Transaction::where('status', 'returned')->sum('fine_amount'),
        ];

        $recentTransactions = Transaction::with(['user', 'book'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentTransactions'));
    }
}

