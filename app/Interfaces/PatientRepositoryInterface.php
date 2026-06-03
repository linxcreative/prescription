<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface PatientRepositoryInterface extends BaseRepositoryInterface
{
    public function findByMobile(string $mobile): ?Model;
    public function searchPatients(string $query): Collection;
    public function generatePatientCode(): string;
}
