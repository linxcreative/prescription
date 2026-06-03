<?php

namespace App\Services;

use App\Interfaces\DoctorCalendarRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class DoctorCalendarService
{
    public function __construct(
        protected DoctorCalendarRepositoryInterface $doctorCalendarRepository
    ) {}

    public function getDoctorCalendars(int $doctorId, string $month): Collection
    {
        return $this->doctorCalendarRepository->getDoctorCalendars($doctorId, $month);
    }

    public function updateAvailability(int $doctorId, string $date, bool $isAvailable, ?string $remarks = null): void
    {
        $existing = $this->doctorCalendarRepository->findWhere([
            'doctor_id' => $doctorId,
            'appointment_date' => $date,
        ])->first();

        if ($existing) {
            $this->doctorCalendarRepository->update($existing->id, [
                'is_available' => $isAvailable,
                'remarks' => $remarks,
            ]);
        } else {
            $this->doctorCalendarRepository->create([
                'doctor_id' => $doctorId,
                'appointment_date' => $date,
                'is_available' => $isAvailable,
                'remarks' => $remarks,
            ]);
        }
    }

    public function checkAvailability(int $doctorId, string $date): bool
    {
        return $this->doctorCalendarRepository->checkAvailability($doctorId, $date);
    }
}
