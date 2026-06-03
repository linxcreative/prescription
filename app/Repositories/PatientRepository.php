<?php

namespace App\Repositories;

use App\Interfaces\PatientRepositoryInterface;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class PatientRepository extends BaseRepository implements PatientRepositoryInterface
{
    public function __construct(Patient $model)
    {
        parent::__construct($model);
    }

    public function findByMobile(string $mobile): ?Model
    {
        return $this->model->where('mobile', $mobile)->first();
    }

    public function searchPatients(string $query): Collection
    {
        return $this->model
            ->where('name', 'LIKE', "%{$query}%")
            ->orWhere('mobile', 'LIKE', "%{$query}%")
            ->orWhere('patient_code', 'LIKE', "%{$query}%")
            ->get();
    }

    public function generatePatientCode(): string
    {
        $lastPatient = $this->model->orderBy('id', 'desc')->first();

        if (!$lastPatient) {
            return 'P-0001';
        }

        $lastCode = $lastPatient->patient_code;
        $number = (int) substr($lastCode, 2);
        $newNumber = $number + 1;

        return 'P-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}
