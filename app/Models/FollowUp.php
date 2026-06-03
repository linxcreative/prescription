<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class FollowUp extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'followup_name',
        'days',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function getNameAttribute(): string
    {
        return $this->followup_name;
    }
}
