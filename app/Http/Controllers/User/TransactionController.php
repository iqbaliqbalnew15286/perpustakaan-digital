<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    /**
     * Display user's loan history.
     */
    public function index(Request $request)
    {
        $status = $request->status;

        $transactions = auth()->user()
            ->transactions()
            ->with('book')
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        return view('user.my-loans', compact('transactions', 'status'));
    }

    /**
     * Request to borrow a book.
     */
    public function borrow(Request $request, Book $book)
    {
        $user = auth()->user();

        // Check if user is blocked
        if ($user->isBlocked()) {
            return back()->with('error', 'Akun Anda diblokir. Hubungi admin untuk informasi lebih lanjut.');
        }

        // Check if user has unpaid fines
        if ($user->getTotalUnpaidFines() > 0) {
            return back()->with('error', 'Anda memiliki denda yang belum dibayar. Silakan lunasi terlebih dahulu.');
        }

        // Check if book is available
        if ($book->available_stock < 1) {
            return back()->with('error', 'Buku tidak tersedia.');
        }

        // Check if user already has this book borrowed/pending
        $existingTransaction = $user
            ->transactions()
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'borrowed'])
            ->first();

        if ($existingTransaction) {
            return back()->with('error', 'Anda sudah memiliki buku ini.');
        }

        // Check borrowing limit (e.g., max 3 books)
        $currentBorrows = $user
            ->transactions()
            ->where('status', 'borrowed')
            ->count();

        if ($currentBorrows >= 3) {
            return back()->with('error', 'Anda telah mencapai batas maksimal peminjaman (3 buku).');
        }

        // Create transaction request
        $transaction = Transaction::create([
            'id' => (string) Str::uuid(),
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrow_date' => now(),
            'due_date' => now()->addDays($book->max_borrow_days ?? 7),
            'status' => 'pending',
            'fine_status' => 'unpaid',
        ]);

        return redirect()->route('user.my-loans')
            ->with('success', 'Permintaan peminjaman berhasil提交. Mohon tunggu persetujuan admin.');
    }

    /**
     * Return a borrowed book.
     */
    public function returnBook(Transaction $transaction)
    {
        $user = auth()->user();

        // Verify ownership
        if ($transaction->user_id !== $user->id) {
            return back()->with('error', 'Transaksi tidak ditemukan.');
        }

        // Only borrowed books can be returned
        if ($transaction->status !== 'borrowed') {
            return back()->with('error', 'Buku ini tidak sedang dipinjam.');
        }

        // Calculate fine if overdue
        $fineAmount = 0;
        if (now()->gt($transaction->due_date)) {
            $daysLate = now()->diffInDays($transaction->due_date);
            $finePerDay = $transaction->book->fine_per_day ?? 1000;
            $fineAmount = $daysLate * $finePerDay;
        }

        // Update transaction
        $transaction->update([
            'return_date' => now(),
            'status' => 'returned',
            'fine_amount' => $fineAmount,
            'fine_status' => $fineAmount > 0 ? 'unpaid' : 'paid',
        ]);

        // Update book stock
        $transaction->book->increment('available_stock');

        if ($fineAmount > 0) {
            return redirect()->route('user.my-loans')
                ->with('warning', 'Buku berhasil dikembalikan. Denda keterlambatan: Rp ' . number_format($fineAmount, 0, ',', '.') . '. Silakan upload bukti pembayaran.');
        }

        return redirect()->route('user.my-loans')
            ->with('success', 'Buku berhasil dikembalikan tanpa denda.');
    }

    /**
     * Upload fine payment proof.
     */
    public function uploadFinePayment(Request $request, Transaction $transaction)
    {
        $user = auth()->user();

        // Verify ownership
        if ($transaction->user_id !== $user->id) {
            return back()->with('error', 'Transaksi tidak ditemukan.');
        }

        // Validate
        $request->validate([
            'fine_payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif,pdf|max:2048',
        ]);

        // Only transactions with fine can upload payment proof
        if ($transaction->fine_amount <= 0) {
            return back()->with('error', 'Tidak ada denda untuk transaksi ini.');
        }

        // Upload file
        if ($request->hasFile('fine_payment_proof')) {
            // Delete old file if exists
            if ($transaction->fine_payment_proof) {
                Storage::delete('public/fine_proofs/' . $transaction->fine_payment_proof);
            }

            $file = $request->file('fine_payment_proof');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/fine_proofs', $filename);

            $transaction->update([
                'fine_payment_proof' => $filename,
                'fine_status' => 'pending', // Wait for admin verification
            ]);

            return back()->with('success', 'Bukti pembayaran berhasil diupload. Mohon tunggu verifikasi admin.');
        }

        return back()->with('error', 'Gagal upload bukti pembayaran.');
    }
}

