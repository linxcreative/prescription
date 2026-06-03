<?php

namespace App\Repositories;

use App\Interfaces\DoctorScheduleRepositoryInterface;
use App\Models\DoctorSchedule;
use Illuminate\Database\Eloquent\Collection;

class DoctorScheduleRepository extends BaseRepository implements DoctorScheduleRepositoryInterface
{
    public function __construct(DoctorSchedule $model)
    {
        parent::__construct($model);
    }

    public function getDoctorSchedule(int $doctorId): Collection
    {
        return $this->model->where('doctor_id', $doctorId)->get();
    }

    public function checkCapacity(int $doctorId, string $dayOfWeek): int
    {
        $schedule = $this->model
            ->where('doctor_id', $doctorId)
            ->where('day_of_week', $dayOfWeek)
            ->first();

        return $schedule ? (int) $schedule->max_patient : 0;
    }
}
