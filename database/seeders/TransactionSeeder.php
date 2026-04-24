<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some users and books for transactions
        $users = User::where('role', 'user')->get();
        $books = Book::all();

        if ($users->isEmpty() || $books->isEmpty()) {
            $this->command->warn('Please run UserSeeder and BookSeeder first!');
            return;
        }

        $transactions = [
            // Returned transactions
            [
                'user_id' => $users[0]->id,
                'book_id' => $books[0]->id,
                'borrow_date' => now()->subDays(30),
                'due_date' => now()->subDays(23),
                'return_date' => now()->subDays(25),
                'status' => 'returned',
                'fine_amount' => 0,
                'notes' => 'Dikembalikan tepat waktu',
            ],
            [
                'user_id' => $users[1]->id,
                'book_id' => $books[1]->id,
                'borrow_date' => now()->subDays(25),
                'due_date' => now()->subDays(18),
                'return_date' => now()->subDays(20),
                'status' => 'returned',
                'fine_amount' => 2000,
                'notes' => 'Terlambat 2 hari',
            ],
            [
                'user_id' => $users[2]->id,
                'book_id' => $books[2]->id,
                'borrow_date' => now()->subDays(20),
                'due_date' => now()->subDays(13),
                'return_date' => now()->subDays(15),
                'status' => 'returned',
                'fine_amount' => 0,
                'notes' => 'Dikembalikan tepat waktu',
            ],
            [
                'user_id' => $users[3]->id,
                'book_id' => $books[3]->id,
                'borrow_date' => now()->subDays(15),
                'due_date' => now()->subDays(8),
                'return_date' => now()->subDays(10),
                'status' => 'returned',
                'fine_amount' => 0,
                'notes' => 'Dikembalikan tepat waktu',
            ],
            [
                'user_id' => $users[4]->id,
                'book_id' => $books[4]->id,
                'borrow_date' => now()->subDays(10),
                'due_date' => now()->subDays(3),
                'return_date' => now()->subDays(5),
                'status' => 'returned',
                'fine_amount' => 0,
                'notes' => 'Dikembalikan tepat waktu',
            ],

            // Borrowed transactions (still active)
            [
                'user_id' => $users[5]->id,
                'book_id' => $books[5]->id,
                'borrow_date' => now()->subDays(5),
                'due_date' => now()->addDays(2),
                'return_date' => null,
                'status' => 'borrowed',
                'fine_amount' => 0,
                'notes' => 'Masih dalam masa peminjaman',
            ],
            [
                'user_id' => $users[6]->id,
                'book_id' => $books[6]->id,
                'borrow_date' => now()->subDays(3),
                'due_date' => now()->addDays(4),
                'return_date' => null,
                'status' => 'borrowed',
                'fine_amount' => 0,
                'notes' => 'Masih dalam masa peminjaman',
            ],
            [
                'user_id' => $users[7]->id,
                'book_id' => $books[7]->id,
                'borrow_date' => now()->subDays(2),
                'due_date' => now()->addDays(5),
                'return_date' => null,
                'status' => 'borrowed',
                'fine_amount' => 0,
                'notes' => 'Masih dalam masa peminjaman',
            ],

            // Pending transactions (waiting for approval)
            [
                'user_id' => $users[8]->id,
                'book_id' => $books[8]->id,
                'borrow_date' => now()->subDays(1),
                'due_date' => now()->addDays(6),
                'return_date' => null,
                'status' => 'pending',
                'fine_amount' => 0,
                'notes' => 'Menunggu persetujuan admin',
            ],
            [
                'user_id' => $users[9]->id,
                'book_id' => $books[9]->id,
                'borrow_date' => now(),
                'due_date' => now()->addDays(7),
                'return_date' => null,
                'status' => 'pending',
                'fine_amount' => 0,
                'notes' => 'Menunggu persetujuan admin',
            ],

            // Rejected transaction
            [
                'user_id' => $users[0]->id,
                'book_id' => $books[10]->id,
                'borrow_date' => now()->subDays(10),
                'due_date' => now()->subDays(3),
                'return_date' => null,
                'status' => 'rejected',
                'fine_amount' => 0,
                'notes' => 'Stok buku tidak tersedia',
            ],
        ];

        foreach ($transactions as $transactionData) {
            Transaction::create([
                'id' => (string) Str::uuid(),
                ...$transactionData,
            ]);
        }
    }
}

