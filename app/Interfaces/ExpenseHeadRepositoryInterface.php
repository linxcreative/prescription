<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface ExpenseHeadRepositoryInterface extends BaseRepositoryInterface
{
    public function getActiveHeads(): Collection;
}
