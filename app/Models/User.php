<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'is_blocked',
        'block_reason',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Get all of the transactions for the User
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get all pending transactions
     */
    public function pendingTransactions(): HasMany
    {
        return $this->hasMany(Transaction::class)->where('status', 'pending');
    }

    /**
     * Get all borrowed transactions
     */
    public function borrowedTransactions(): HasMany
    {
        return $this->hasMany(Transaction::class)->where('status', 'borrowed');
    }

    /**
     * Check if user has unpaid fines
     */
    public function hasUnpaidFines(): bool
    {
        return $this->transactions()
            ->where('status', 'returned')
            ->where('fine_amount', '>', 0)
            ->exists();
    }

    /**
     * Get total unpaid fines
     */
    public function getTotalUnpaidFines(): float
    {
        return $this->transactions()
            ->where('status', 'returned')
            ->where('fine_status', '!=', 'paid')
            ->sum('fine_amount');
    }

    /**
     * Check if user is blocked
     */
    public function isBlocked(): bool
    {
        return $this->is_blocked === true;
    }

    /**
     * Block user
     */
    public function block(string $reason = null): void
    {
        $this->update([
            'is_blocked' => true,
            'block_reason' => $reason,
        ]);
    }

    /**
     * Unblock user
     */
    public function unblock(): void
    {
        $this->update([
            'is_blocked' => false,
            'block_reason' => null,
        ]);
    }

    /**
     * Check if user can borrow (not blocked and no unpaid fines)
     */
    public function canBorrow(): bool
    {
        return !$this->isBlocked() && !$this->hasUnpaidFines();
    }
}

