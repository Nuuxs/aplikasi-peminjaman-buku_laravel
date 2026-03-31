<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'category_id', 'title', 'author', 'publisher',
        'isbn', 'published_year', 'total_stock',
        'available_stock', 'description', 'cover_image', 'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class);
    }

// untuk koded buku yang di buat
    public function copies()
    {
        return $this->hasMany(BookCopy::class);
    }



    public function availableCopies()
    {
        return $this->hasMany(BookCopy::class)->where('status', 'available');
    }
}
