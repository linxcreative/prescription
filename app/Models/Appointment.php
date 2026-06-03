<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Appointment extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    const BOOKED = 'Booked';
    const CONFIRMED = 'Confirmed';
    const COMPLETED = 'Completed';
    const CANCELLED = 'Cancelled';
    const REFUNDED = 'Refunded';

    protected $fillable = [
        'appointment_no',
        'patient_id',
        'doctor_id',
        'income_head_id',
        'appointment_date',
        'appointment_time',
        'total_fee',
        'doctor_amount',
        'hospital_amount',
        'status',
        'notes',
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'appointment_time' => 'string',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function incomeHead()
    {
        return $this->belongsTo(IncomeHead::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
