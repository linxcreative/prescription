<?php

namespace App\Services;

use App\Interfaces\DoctorRepositoryInterface;
use App\Models\DoctorSchedule;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

class DoctorService
{
    public function __construct(
        protected DoctorRepositoryInterface $doctorRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->doctorRepository->all();
    }

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->doctorRepository->paginate($perPage);
    }

    public function find(int $id): ?Model
    {
        return $this->doctorRepository->find($id);
    }

    public function create(array $data): Model
    {
        $scheduleData = $data['schedule_data'] ?? null;
        unset($data['schedule_data']);

        $doctor = $this->doctorRepository->create($data);

        if ($scheduleData && is_array($scheduleData)) {
            foreach ($scheduleData as $schedule) {
                $doctor->schedules()->create([
                    'day_of_week' => $schedule['day_of_week'],
                    'start_time' => $schedule['start_time'],
                    'end_time' => $schedule['end_time'],
                    'max_patient' => $schedule['max_patient'],
                ]);
            }
        }

        return $doctor;
    }

    public function update(int $id, array $data): Model
    {
        $scheduleData = $data['schedule_data'] ?? null;
        unset($data['schedule_data']);

        $doctor = $this->doctorRepository->update($id, $data);

        if ($scheduleData && is_array($scheduleData)) {
            $doctor->schedules()->delete();
            foreach ($scheduleData as $schedule) {
                $doctor->schedules()->create([
                    'day_of_week' => $schedule['day_of_week'],
                    'start_time' => $schedule['start_time'],
                    'end_time' => $schedule['end_time'],
                    'max_patient' => $schedule['max_patient'],
                ]);
            }
        }

        return $doctor;
    }

    public function delete(int $id): bool
    {
        return $this->doctorRepository->delete($id);
    }

    public function getActiveDoctors(): Collection
    {
        return $this->doctorRepository->getActiveDoctors();
    }

    public function getDoctorWithSchedule(int $id): ?Model
    {
        return $this->doctorRepository->getDoctorWithSchedule($id);
    }
}
