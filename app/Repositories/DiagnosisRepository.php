<?php

namespace App\Repositories;

use App\Models\Diagnosis;

class DiagnosisRepository extends MasterRepository
{
    public function __construct()
    {
        parent::__construct(new Diagnosis);
    }

    public function search(string $term, string $column = 'diagnosis_name'): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->where('diagnosis_name', 'like', "%{$term}%")
            ->orWhere('diagnosis_code', 'like', "%{$term}%")
            ->where('status', true)
            ->get();
    }
}
