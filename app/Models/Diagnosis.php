<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Diagnosis extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'diagnosis_code',
        'diagnosis_name',
        'description',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function getNameAttribute(): string
    {
        return $this->diagnosis_name;
    }
}
