<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Prescription extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'prescription_no',
        'prescription_date',
        'patient_name',
        'age',
        'gender',
        'mobile',
        'address',
        'doctor_id',
        'clinical_note',
        'followup_date',
        'status',
        'va_od_unaided',
        'va_od_corrected',
        'va_os_unaided',
        'va_os_corrected',
        'refraction_od_sph',
        'refraction_od_cyl',
        'refraction_od_axis',
        'refraction_od_add',
        'refraction_os_sph',
        'refraction_os_cyl',
        'refraction_os_axis',
        'refraction_os_add',
        'iop_od',
        'iop_os',
        'slit_lamp_findings',
        'fundus_findings',
    ];

    protected $casts = [
        'prescription_date' => 'date',
        'followup_date' => 'date',
    ];

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function diagnoses()
    {
        return $this->belongsToMany(Diagnosis::class, 'prescription_diagnoses');
    }

    public function investigations()
    {
        return $this->belongsToMany(Investigation::class, 'prescription_investigations');
    }

    public function procedures()
    {
        return $this->belongsToMany(Procedure::class, 'prescription_procedures');
    }

    public function advices()
    {
        return $this->belongsToMany(Advice::class, 'prescription_advices');
    }

    public function medicines()
    {
        return $this->hasMany(PrescriptionMedicine::class);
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
