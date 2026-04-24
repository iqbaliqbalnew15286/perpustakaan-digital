<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $categoryId = $request->category;

        $books = Book::with('category')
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
            ->paginate(10);

        $categories = Category::all();

        return view('admin.books.index', compact('books', 'categories', 'search', 'categoryId'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'unique:books', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1000', 'max:2100'],
            'category_id' => ['required', 'exists:categories,id'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'cover' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'content' => ['nullable', 'file', 'mimes:pdf,txt', 'max:20480'], // PDF or text file (max 20MB)
            'max_borrow_days' => ['nullable', 'integer', 'min:1', 'max:30'],
            'fine_per_day' => ['nullable', 'numeric', 'min:0'],
        ]);

        // Map year to publication_year
        if ($request->has('year')) {
            $validated['publication_year'] = $request->year;
        }

        // Handle cover image upload
        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('book-covers', 'public');
            $validated['cover'] = $path;
        }

        // Handle content upload (PDF or text)
        if ($request->hasFile('content')) {
            $contentPath = $request->file('content')->store('book-content', 'public');
            $validated['content'] = $contentPath;
        }

        // Set defaults
        $validated['available_stock'] = $validated['stock'];
        $validated['max_borrow_days'] = $validated['max_borrow_days'] ?? 7;
        $validated['fine_per_day'] = $validated['fine_per_day'] ?? 1000;

        Book::create($validated);

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        $book->load(['category', 'transactions.user']);
        return view('admin.books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'unique:books,isbn,' . $book->id, 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1000', 'max:2100'],
            'category_id' => ['required', 'exists:categories,id'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'cover' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'content' => ['nullable', 'file', 'mimes:pdf,txt', 'max:20480'],
            'max_borrow_days' => ['nullable', 'integer', 'min:1', 'max:30'],
            'fine_per_day' => ['nullable', 'numeric', 'min:0'],
        ]);

        // Map year to publication_year
        if ($request->has('year')) {
            $validated['publication_year'] = $request->year;
        }

        // Handle cover image upload
        if ($request->hasFile('cover')) {
            // Delete old image if exists
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $path = $request->file('cover')->store('book-covers', 'public');
            $validated['cover'] = $path;
        }

        // Handle content upload (PDF or text)
        if ($request->hasFile('content')) {
            // Delete old content if exists
            if ($book->content) {
                Storage::disk('public')->delete($book->content);
            }
            $contentPath = $request->file('content')->store('book-content', 'public');
            $validated['content'] = $contentPath;
        }

        $book->update($validated);

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        // Delete cover image if exists
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        // Delete content file if exists
        if ($book->content) {
            Storage::disk('public')->delete($book->content);
        }

        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Book deleted successfully.');
    }
}

