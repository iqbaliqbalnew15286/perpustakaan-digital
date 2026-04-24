<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Transaction extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'user_id',
        'book_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'fine_amount',
        'fine_payment_proof',
        'fine_status',
        'notes',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
        'fine_amount' => 'float',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    /**
     * Get the user that owns the Transaction
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the book that owns the Transaction
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Calculate fine for late return
     */
    public function calculateFine(): float
    {
        if ($this->return_date && $this->return_date > $this->due_date) {
            $daysLate = $this->return_date->diffInDays($this->due_date);
            $finePerDay = $this->book->fine_per_day ?? 1000;
            return (float) ($daysLate * $finePerDay);
        }

        return 0;
    }

    /**
     * Check if transaction is overdue
     */
    public function isOverdue(): bool
    {
        return $this->status === 'borrowed' && now()->gt($this->due_date);
    }

    /**
     * Check if user can borrow (no pending fines)
     */
    public static function hasUnpaidFines(int $userId): bool
    {
        return static::where('user_id', $userId)
            ->where('status', 'returned')
            ->where('fine_amount', '>', 0)
            ->exists();
    }
}

