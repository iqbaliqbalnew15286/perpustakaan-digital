<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'publication_year',
        'isbn',
        'description',
        'cover',
        'content', // PDF atau link konten buku
        'rack_location',
        'stock',
        'available_stock',
        'category_id',
        'max_borrow_days',
        'fine_per_day',
    ];

    protected $casts = [
        'publication_year' => 'integer',
        'stock' => 'integer',
        'available_stock' => 'integer',
        'max_borrow_days' => 'integer',
        'fine_per_day' => 'decimal:2',
    ];

    /**
     * Get the category that owns the Book
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all of the transactions for the Book
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Check if book is available for borrowing
     */
    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }

    /**
     * Get available stock (stock minus currently borrowed)
     */
    public function getAvailableStock(): int
    {
        $borrowed = $this->transactions()
            ->whereIn('status', ['pending', 'borrowed'])
            ->sum('quantity');

        return $this->stock - $borrowed;
    }
}

