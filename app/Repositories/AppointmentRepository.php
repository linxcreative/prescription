<?php

namespace App\Repositories;

use App\Interfaces\AppointmentRepositoryInterface;
use App\Models\Appointment;
use Illuminate\Database\Eloquent\Collection;

class AppointmentRepository extends BaseRepository implements AppointmentRepositoryInterface
{
    public function __construct(Appointment $model)
    {
        parent::__construct($model);
    }

    public function generateAppointmentNo(): string
    {
        $lastAppointment = $this->model->orderBy('id', 'desc')->first();

        if (!$lastAppointment) {
            return 'AP-0001';
        }

        $lastNo = $lastAppointment->appointment_no;
        $number = (int) substr($lastNo, 3);
        $newNumber = $number + 1;

        return 'AP-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function getTodayAppointments(): Collection
    {
        return $this->model
            ->whereDate('appointment_date', today())
            ->with(['patient', 'doctor', 'incomeHead'])
            ->get();
    }

    public function getAppointmentsByDate(string $date): Collection
    {
        return $this->model
            ->whereDate('appointment_date', $date)
            ->with(['patient', 'doctor', 'incomeHead'])
            ->get();
    }

    public function getAppointmentsByDoctor(int $doctorId, string $date): Collection
    {
        return $this->model
            ->where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $date)
            ->with(['patient', 'incomeHead'])
            ->get();
    }

    public function checkDuplicateSlot(int $doctorId, string $date, string $time): bool
    {
        return $this->model
            ->where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $date)
            ->where('appointment_time', $time)
            ->whereNotIn('status', [Appointment::CANCELLED, Appointment::REFUNDED])
            ->exists();
    }

    public function countAppointmentsByDoctorDate(int $doctorId, string $date): int
    {
        return $this->model
            ->where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $date)
            ->whereNotIn('status', [Appointment::CANCELLED, Appointment::REFUNDED])
            ->count();
    }

    public function getAppointmentsByStatus(string $status): Collection
    {
        return $this->model
            ->where('status', $status)
            ->with(['patient', 'doctor', 'incomeHead'])
            ->get();
    }

    public function getDoctorWiseCollection(string $date): Collection
    {
        return $this->model
            ->whereDate('appointment_date', $date)
            ->whereNotIn('status', [Appointment::CANCELLED, Appointment::REFUNDED])
            ->with(['doctor', 'incomeHead.details'])
            ->get()
            ->groupBy('doctor_id');
    }
}
