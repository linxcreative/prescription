<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface DoctorCalendarRepositoryInterface extends BaseRepositoryInterface
{
    public function checkAvailability(int $doctorId, string $date): bool;
    public function getDoctorCalendars(int $doctorId, string $month): Collection;
}
