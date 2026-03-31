<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookCopy extends Model
{
    protected $fillable = [
        'book_id',
        'copy_code',
        'rack_code',
        'rack_position',
        'condition',
        'status',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available' && $this->condition !== 'lost';
    }
}
