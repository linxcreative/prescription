<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'expense_no',
        'expense_date',
        'amount',
        'expense_head_id',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'expense_date' => 'date',
    ];

    public function expenseHead()
    {
        return $this->belongsTo(ExpenseHead::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
