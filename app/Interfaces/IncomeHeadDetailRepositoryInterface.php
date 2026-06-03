<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Model;

interface IncomeHeadDetailRepositoryInterface extends BaseRepositoryInterface
{
    public function getDetailByHead(int $incomeHeadId): ?Model;
}
