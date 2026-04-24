<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $type = $request->type ?? 'overview';

        // Get statistics based on report type
        $stats = [
            'total_books' => Book::count(),
            'total_members' => User::where('role', 'user')->count(),
            'total_transactions' => Transaction::count(),
            'pending_transactions' => Transaction::where('status', 'pending')->count(),
            'borrowed_books' => Transaction::where('status', 'borrowed')->count(),
            'returned_books' => Transaction::where('status', 'returned')->count(),
            'rejected_transactions' => Transaction::where('status', 'rejected')->count(),
            'total_fines' => Transaction::where('status', 'returned')->sum('fine_amount'),
        ];

        // Monthly transactions for chart
        $monthlyTransactions = Transaction::select(
            DB::raw('MONTH(borrow_date) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->whereYear('borrow_date', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Popular books
        $popularBooks = Book::withCount('transactions')
            ->orderBy('transactions_count', 'desc')
            ->take(10)
            ->get();

        // Recent transactions
        $recentTransactions = Transaction::with(['user', 'book'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.reports.index', compact('stats', 'monthlyTransactions', 'popularBooks', 'recentTransactions', 'type'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.reports.create');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $type)
    {
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-t');

        $transactions = Transaction::with(['user', 'book'])
            ->whereBetween('borrow_date', [$startDate, $endDate])
            ->latest()
            ->get();

        return view('admin.reports.show', compact('transactions', 'type', 'startDate', 'endDate'));
    }

    /**
     * Export report data.
     */
    public function export(Request $request, $type)
    {
        // This would typically generate PDF/Excel
        // For now, just redirect back with message
        return back()->with('info', 'Export feature coming soon.');
    }
}

