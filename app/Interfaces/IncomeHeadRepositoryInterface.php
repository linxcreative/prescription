<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface IncomeHeadRepositoryInterface extends BaseRepositoryInterface
{
    public function getActiveHeads(): Collection;
    public function getHeadWithDetails(int $id): ?Model;
}
