<?php

namespace App\Repositories;

use App\Models\Prescription;
use App\Repositories\Contracts\BaseRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class PrescriptionRepository implements BaseRepositoryInterface
{
    public function __construct(protected Prescription $model) {}

    public function all(array $columns = ['*']): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->with(['doctor', 'diagnoses', 'medicines.medicine'])->latest()->get($columns);
    }

    public function paginate(int $perPage = 15, array $columns = ['*']): LengthAwarePaginator
    {
        return $this->model->with(['doctor', 'diagnoses', 'medicines.medicine'])
            ->latest()->paginate($perPage, $columns);
    }

    public function find(int $id): ?Prescription
    {
        return $this->model->with([
            'doctor', 'diagnoses', 'investigations', 'procedures',
            'advices', 'medicines.medicine', 'createdBy'
        ])->find($id);
    }

    public function findOrFail(int $id): Prescription
    {
        return $this->model->with([
            'doctor', 'diagnoses', 'investigations', 'procedures',
            'advices', 'medicines.medicine', 'createdBy'
        ])->findOrFail($id);
    }

    public function create(array $data): Prescription
    {
        return $this->model->create($data);
    }

    public function update(\Illuminate\Database\Eloquent\Model $model, array $data): Prescription
    {
        $model->update($data);
        return $model;
    }

    public function delete(\Illuminate\Database\Eloquent\Model $model): bool
    {
        return $model->delete();
    }

    public function forceDelete(\Illuminate\Database\Eloquent\Model $model): bool
    {
        return $model->forceDelete();
    }

    public function search(string $term, string $column = 'patient_name'): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->where('prescription_no', 'like', "%{$term}%")
            ->orWhere('patient_name', 'like', "%{$term}%")
            ->orWhere('mobile', 'like', "%{$term}%")
            ->with(['doctor', 'diagnoses'])
            ->get();
    }

    public function searchByDoctor(int $doctorId, string $term = ''): LengthAwarePaginator
    {
        $query = $this->model->where('doctor_id', $doctorId);
        if ($term) {
            $query->where(function ($q) use ($term) {
                $q->where('patient_name', 'like', "%{$term}%")
                  ->orWhere('prescription_no', 'like', "%{$term}%")
                  ->orWhere('mobile', 'like', "%{$term}%");
            });
        }
        return $query->with(['doctor', 'diagnoses'])->latest()->paginate(15);
    }

    public function filter(array $filters): LengthAwarePaginator
    {
        $query = $this->model->with(['doctor', 'diagnoses', 'medicines.medicine']);

        if (!empty($filters['doctor_id'])) {
            $query->where('doctor_id', $filters['doctor_id']);
        }
        if (!empty($filters['date_from'])) {
            $query->whereDate('prescription_date', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('prescription_date', '<=', $filters['date_to']);
        }
        if (!empty($filters['diagnosis_id'])) {
            $query->whereHas('diagnoses', fn($q) => $q->where('diagnosis_id', $filters['diagnosis_id']));
        }
        if (!empty($filters['investigation_id'])) {
            $query->whereHas('investigations', fn($q) => $q->where('investigation_id', $filters['investigation_id']));
        }
        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function ($q) use ($s) {
                $q->where('patient_name', 'like', "%{$s}%")
                  ->orWhere('prescription_no', 'like', "%{$s}%")
                  ->orWhere('mobile', 'like', "%{$s}%");
            });
        }

        return $query->latest()->paginate(15);
    }
}
