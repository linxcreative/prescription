<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Investigation extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'investigation_code',
        'investigation_name',
        'category',
        'remarks',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function getNameAttribute(): string
    {
        return $this->investigation_name;
    }
}
