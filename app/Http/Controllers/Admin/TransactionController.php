<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->status;

        $transactions = Transaction::with(['user', 'book'])
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        return view('admin.transactions.index', compact('transactions', 'status'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::where('role', 'user')->get();
        $books = Book::where('available_stock', '>', 0)->get();

        return view('admin.transactions.create', compact('users', 'books'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'book_id' => ['required', 'exists:books,id'],
            'borrow_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after:borrow_date'],
        ]);

        $book = Book::findOrFail($validated['book_id']);

        // Check if book has available stock
        if ($book->available_stock < 1) {
            return back()->with('error', 'Book is not available for borrowing.');
        }

        // Check if user has unpaid fines
        if (Transaction::hasUnpaidFines($validated['user_id'])) {
            return back()->with('error', 'User has unpaid fines. Cannot borrow more books.');
        }

        // Create transaction with UUID
        $transaction = Transaction::create([
            'id' => (string) Str::uuid(),
            'user_id' => $validated['user_id'],
            'book_id' => $validated['book_id'],
            'borrow_date' => $validated['borrow_date'],
            'due_date' => $validated['due_date'],
            'status' => 'pending',
        ]);

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaction created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'book']);
        return view('admin.transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        $users = User::where('role', 'user')->get();
        $books = Book::all();

        return view('admin.transactions.edit', compact('transaction', 'users', 'books'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'book_id' => ['required', 'exists:books,id'],
            'borrow_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after:borrow_date'],
            'return_date' => ['nullable', 'date', 'after:borrow_date'],
            'status' => ['required', 'in:pending,borrowed,returned,rejected'],
            'fine_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $transaction->update($validated);

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaction updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        if (in_array($transaction->status, ['borrowed'])) {
            return back()->with('error', 'Cannot delete active transaction.');
        }

        $transaction->delete();

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaction deleted successfully.');
    }

    /**
     * Approve a pending transaction.
     */
    public function approve(Transaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Only pending transactions can be approved.');
        }

        $book = $transaction->book;

        if ($book->available_stock < 1) {
            return back()->with('error', 'Book is not available.');
        }

        // Update transaction status
        $transaction->update(['status' => 'borrowed']);

        // Decrease available stock
        $book->decrement('available_stock');

        return redirect()->back()
            ->with('success', 'Transaction approved successfully.');
    }

    /**
     * Reject a pending transaction.
     */
    public function reject(Transaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return back()->with('error', 'Only pending transactions can be rejected.');
        }

        $transaction->update(['status' => 'rejected']);

        return redirect()->back()
            ->with('success', 'Transaction rejected successfully.');
    }

    /**
     * Process book return.
     */
    public function return(Transaction $transaction)
    {
        if ($transaction->status !== 'borrowed') {
            return back()->with('error', 'Only borrowed transactions can be returned.');
        }

        // Calculate fine
        $fine = $transaction->calculateFine();

        // Update transaction
        $transaction->update([
            'status' => 'returned',
            'return_date' => now(),
            'fine_amount' => $fine,
            'fine_status' => $fine > 0 ? 'unpaid' : 'paid',
        ]);

        // Increase available stock
        $transaction->book->increment('available_stock');

        // Auto-block user if they don't pay fine within 3 days
        if ($fine > 0) {
            return redirect()->back()
                ->with('warning', 'Buku dikembalikan. Denda: Rp ' . number_format($fine, 0, ',', '.') . '. User harus upload bukti pembayaran dalam 3 hari.');
        }

        return redirect()->back()
            ->with('success', 'Book returned successfully.');
    }

    /**
     * Verify fine payment.
     */
    public function verifyFine(Request $request, Transaction $transaction)
    {
        $request->validate([
            'action' => ['required', 'in:approve,reject'],
        ]);

        if (!$transaction->fine_payment_proof) {
            return back()->with('error', 'Tidak ada bukti pembayaran untuk diverifikasi.');
        }

        if ($request->action === 'approve') {
            $transaction->update(['fine_status' => 'paid']);

            // Unblock user if all fines are paid
            $user = $transaction->user;
            $unpaidFines = $user->transactions()
                ->where('fine_status', 'unpaid')
                ->count();

            if ($unpaidFines === 0 && $user->isBlocked() && $user->block_reason === 'Tidak membayar denda') {
                $user->unblock();
            }

            return redirect()->back()->with('success', 'Pembayaran denda berhasil diverifikasi.');
        } else {
            // Reset to unpaid so user can upload again
            $transaction->update(['fine_status' => 'unpaid']);
            return redirect()->back()->with('error', 'Pembayaran denda ditolak. User harus upload ulang.');
        }
    }

    /**
     * Block a user.
     */
    public function blockUser(Request $request, User $user)
    {
        $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $user->block($request->reason);

        return redirect()->back()->with('success', 'User berhasil diblokir.');
    }

    /**
     * Unblock a user.
     */
    public function unblockUser(User $user)
    {
        $user->unblock();

        return redirect()->back()->with('success', 'User berhasil diaktifkan kembali.');
    }
}

