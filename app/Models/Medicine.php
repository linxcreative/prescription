<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Medicine extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'generic_name',
        'brand_name',
        'strength',
        'dosage_form',
        'manufacturer',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('generic_name', 'like', "%{$term}%")
              ->orWhere('brand_name', 'like', "%{$term}%")
              ->orWhere('manufacturer', 'like', "%{$term}%");
        });
    }
}
