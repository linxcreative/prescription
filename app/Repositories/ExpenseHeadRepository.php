<?php

namespace App\Repositories;

use App\Interfaces\ExpenseHeadRepositoryInterface;
use App\Models\ExpenseHead;
use Illuminate\Database\Eloquent\Collection;

class ExpenseHeadRepository extends BaseRepository implements ExpenseHeadRepositoryInterface
{
    public function __construct(ExpenseHead $model)
    {
        parent::__construct($model);
    }

    public function getActiveHeads(): Collection
    {
        return $this->model->where('status', true)->get();
    }
}
