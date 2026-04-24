<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of available books.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $categoryId = $request->category;

        $books = Book::with('category')
            // Show all books (including out of stock) - user can still browse
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(20); // Show 20 books per page for more data

        $categories = Category::all();

        return view('user.books.index', compact('books', 'categories', 'search', 'categoryId'));
    }

    /**
     * Display the specified book.
     */
    public function show(Book $book)
    {
        $book->load('category');

        // Get related books from same category
        $relatedBooks = Book::with('category')
            ->where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->where('available_stock', '>', 0)
            ->limit(5)
            ->get();

        // Check if user has already borrowed this book
        $hasBorrowed = auth()->user()
            ->transactions()
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'borrowed'])
            ->exists();

        return view('user.book-detail', compact('book', 'hasBorrowed', 'relatedBooks'));
    }
}

