<?php

namespace App\Repositories;

use App\Interfaces\DoctorRepositoryInterface;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class DoctorRepository extends BaseRepository implements DoctorRepositoryInterface
{
    public function __construct(Doctor $model)
    {
        parent::__construct($model);
    }

    public function findByCode(string $code): ?Model
    {
        return $this->model->where('doctor_code', $code)->first();
    }

    public function getActiveDoctors(): Collection
    {
        return $this->model->where('status', true)->get();
    }

    public function getDoctorWithSchedule(int $doctorId): ?Model
    {
        return $this->model->with('schedules')->find($doctorId);
    }
}
