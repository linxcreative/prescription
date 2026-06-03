<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface DoctorRepositoryInterface extends BaseRepositoryInterface
{
    public function findByCode(string $code): ?Model;
    public function getActiveDoctors(): Collection;
    public function getDoctorWithSchedule(int $doctorId): ?Model;
}
