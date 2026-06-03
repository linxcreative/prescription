<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemplateMedicine extends Model
{
    protected $fillable = [
        'template_id',
        'medicine_id',
        'eye',
        'dosage',
        'frequency',
        'duration',
        'instruction',
    ];

    public function template()
    {
        return $this->belongsTo(PrescriptionTemplate::class, 'template_id');
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}
