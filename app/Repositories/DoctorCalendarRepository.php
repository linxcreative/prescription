<?php

namespace App\Repositories;

use App\Interfaces\DoctorCalendarRepositoryInterface;
use App\Models\DoctorCalendar;
use Illuminate\Database\Eloquent\Collection;

class DoctorCalendarRepository extends BaseRepository implements DoctorCalendarRepositoryInterface
{
    public function __construct(DoctorCalendar $model)
    {
        parent::__construct($model);
    }

    public function checkAvailability(int $doctorId, string $date): bool
    {
        $calendar = $this->model
            ->where('doctor_id', $doctorId)
            ->where('appointment_date', $date)
            ->first();

        return $calendar ? (bool) $calendar->is_available : true;
    }

    public function getDoctorCalendars(int $doctorId, string $month): Collection
    {
        return $this->model
            ->where('doctor_id', $doctorId)
            ->whereRaw("DATE_FORMAT(appointment_date, '%Y-%m') = ?", [$month])
            ->get();
    }
}
