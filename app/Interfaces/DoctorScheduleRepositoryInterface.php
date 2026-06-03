<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface DoctorScheduleRepositoryInterface extends BaseRepositoryInterface
{
    public function getDoctorSchedule(int $doctorId): Collection;
    public function checkCapacity(int $doctorId, string $dayOfWeek): int;
}
