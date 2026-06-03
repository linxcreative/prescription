<?php

namespace App\Services;

use App\Interfaces\PatientRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

class PatientService
{
    public function __construct(
        protected PatientRepositoryInterface $patientRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->patientRepository->all();
    }

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->patientRepository->paginate($perPage);
    }

    public function find(int $id): ?Model
    {
        return $this->patientRepository->find($id);
    }

    public function create(array $data): Model
    {
        return $this->patientRepository->create($data);
    }

    public function update(int $id, array $data): Model
    {
        return $this->patientRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->patientRepository->delete($id);
    }

    public function findByMobile(string $mobile): ?Model
    {
        return $this->patientRepository->findByMobile($mobile);
    }

    public function searchPatients(string $query): Collection
    {
        return $this->patientRepository->searchPatients($query);
    }

    public function quickRegister(array $data): Model
    {
        $data['patient_code'] = $this->patientRepository->generatePatientCode();
        return $this->patientRepository->create($data);
    }
}
