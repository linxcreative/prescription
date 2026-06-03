<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Patient extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'patient_code',
        'name',
        'mobile',
        'age',
        'gender',
        'date_of_birth',
        'address',
        'blood_group',
        'occupation',
        'reference',
        'status',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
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
