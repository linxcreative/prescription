<?php

namespace App\Services;

use App\Interfaces\DoctorScheduleRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class DoctorScheduleService
{
    public function __construct(
        protected DoctorScheduleRepositoryInterface $doctorScheduleRepository
    ) {}

    public function getDoctorSchedule(int $doctorId): Collection
    {
        return $this->doctorScheduleRepository->getDoctorSchedule($doctorId);
    }

    public function updateSchedule(int $doctorId, array $schedules): void
    {
        $this->doctorScheduleRepository->findWhere(['doctor_id' => $doctorId])->each->delete();

        foreach ($schedules as $schedule) {
            $this->doctorScheduleRepository->create([
                'doctor_id' => $doctorId,
                'day_of_week' => $schedule['day_of_week'],
                'start_time' => $schedule['start_time'],
                'end_time' => $schedule['end_time'],
                'max_patient' => $schedule['max_patient'],
            ]);
        }
    }

    public function checkCapacity(int $doctorId, string $dayOfWeek): int
    {
        return $this->doctorScheduleRepository->checkCapacity($doctorId, $dayOfWeek);
    }
}
