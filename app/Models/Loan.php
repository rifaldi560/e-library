<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'due_date',
        'return_date'
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date'
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereNull('return_date');
    }

    public function scopeOverdue($query)
    {
        return $query->whereNull('return_date')->where('due_date', '<', now());
    }

    // Methods
    public function isActive()
    {
        return is_null($this->return_date);
    }

    public function isOverdue()
    {
        return $this->isActive() && $this->due_date->isPast();
    }

    // Helper methods untuk perhitungan hari
    public function getDaysRemaining()
    {
        if ($this->isOverdue()) {
            return 0; // Sudah overdue
        }

        // Hitung selisih hari dari sekarang ke due_date
        $days = floor(now()->diffInHours($this->due_date) / 24);
        return max(0, $days);
    }

    public function getDaysOverdue()
    {
        if (!$this->isOverdue()) {
            return 0;
        }

        // Hitung berapa hari terlambat
        $days = floor(now()->diffInHours($this->due_date) / 24);
        return max(1, $days);
    }

    public function getDaysBorrowed()
    {
        if (!$this->return_date) {
            // Masih dipinjam, hitung dari borrow_date sampai sekarang
            $days = floor(now()->diffInHours($this->borrow_date) / 24);
            return max(1, $days);
        }

        // Sudah dikembalikan, hitung dari borrow_date sampai return_date
        $days = floor($this->return_date->diffInHours($this->borrow_date) / 24);
        return max(1, $days);
    }
}
