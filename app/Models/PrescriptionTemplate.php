<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class PrescriptionTemplate extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'doctor_id',
        'template_name',
        'template_category',
        'description',
        'is_favorite',
        'is_global',
        'status',
    ];

    protected $casts = [
        'is_favorite' => 'boolean',
        'is_global' => 'boolean',
        'status' => 'boolean',
    ];

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function diagnoses()
    {
        return $this->belongsToMany(Diagnosis::class, 'template_diagnoses', 'template_id', 'diagnosis_id');
    }

    public function investigations()
    {
        return $this->belongsToMany(Investigation::class, 'template_investigations', 'template_id', 'investigation_id');
    }

    public function procedures()
    {
        return $this->belongsToMany(Procedure::class, 'template_procedures', 'template_id', 'procedure_id');
    }

    public function advices()
    {
        return $this->belongsToMany(Advice::class, 'template_advices', 'template_id', 'advice_id');
    }

    public function medicines()
    {
        return $this->hasMany(TemplateMedicine::class, 'template_id');
    }

    public function followUps()
    {
        return $this->belongsToMany(FollowUp::class, 'template_follow_ups', 'template_id', 'follow_up_id');
    }

    public function getNameAttribute()
    {
        return $this->template_name;
    }

    public function getCategoryAttribute()
    {
        return $this->template_category;
    }

    public function scopeMine($query)
    {
        return $query->where('doctor_id', auth()->id());
    }

    public function scopeGlobal($query)
    {
        return $query->where('is_global', true);
    }
}
