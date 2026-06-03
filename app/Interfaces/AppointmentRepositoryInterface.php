<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface AppointmentRepositoryInterface extends BaseRepositoryInterface
{
    public function generateAppointmentNo(): string;
    public function getTodayAppointments(): Collection;
    public function getAppointmentsByDate(string $date): Collection;
    public function getAppointmentsByDoctor(int $doctorId, string $date): Collection;
    public function checkDuplicateSlot(int $doctorId, string $date, string $time): bool;
    public function countAppointmentsByDoctorDate(int $doctorId, string $date): int;
    public function getAppointmentsByStatus(string $status): Collection;
    public function getDoctorWiseCollection(string $date): Collection;
}
