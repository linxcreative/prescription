<?php

namespace App\Repositories;

use App\Interfaces\IncomeHeadRepositoryInterface;
use App\Models\IncomeHead;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class IncomeHeadRepository extends BaseRepository implements IncomeHeadRepositoryInterface
{
    public function __construct(IncomeHead $model)
    {
        parent::__construct($model);
    }

    public function getActiveHeads(): Collection
    {
        return $this->model->where('status', true)->get();
    }

    public function getHeadWithDetails(int $id): ?Model
    {
        return $this->model->with('details')->find($id);
    }
}
