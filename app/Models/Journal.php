<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Journal extends Model
{
    use HasFactory;

    const APPOINTMENT_INCOME = 'Appointment Income';
    const DOCTOR_SHARE = 'Doctor Share';
    const HOSPITAL_SHARE = 'Hospital Share';
    const EXPENSE = 'Expense';
    const REFUND = 'Refund';

    protected $fillable = [
        'voucher_no',
        'voucher_date',
        'transaction_type',
        'account_head',
        'debit_amount',
        'credit_amount',
        'reference_type',
        'reference_id',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'voucher_date' => 'date',
        'debit_amount' => 'decimal:2',
        'credit_amount' => 'decimal:2',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
