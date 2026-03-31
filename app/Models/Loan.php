<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id', 'loan_code', 'loan_date', 'due_date',
        'return_date', 'status', 'notes', 'approved_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class);
    }

    public function fine()
    {
        return $this->hasOne(Fine::class);
    }
}
