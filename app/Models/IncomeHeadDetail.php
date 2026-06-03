<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class IncomeHeadDetail extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'income_head_id',
        'total_fee',
        'doctor_share',
        'hospital_share',
    ];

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
