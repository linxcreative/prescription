<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Advice extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $table = 'advices';

    protected $fillable = [
        'advice_text',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function getNameAttribute(): string
    {
        return $this->advice_text;
    }
}
