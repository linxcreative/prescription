<?php

namespace App\Repositories;

use App\Interfaces\IncomeHeadDetailRepositoryInterface;
use App\Models\IncomeHeadDetail;
use Illuminate\Database\Eloquent\Model;

class IncomeHeadDetailRepository extends BaseRepository implements IncomeHeadDetailRepositoryInterface
{
    public function __construct(IncomeHeadDetail $model)
    {
        parent::__construct($model);
    }

    public function getDetailByHead(int $incomeHeadId): ?Model
    {
        return $this->model->where('income_head_id', $incomeHeadId)->first();
    }
}
