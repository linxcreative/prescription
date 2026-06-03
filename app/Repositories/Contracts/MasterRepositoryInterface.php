<?php

namespace App\Repositories\Contracts;

interface MasterRepositoryInterface extends BaseRepositoryInterface
{
    public function getActive(): \Illuminate\Database\Eloquent\Collection;
    public function toggleStatus(int $id): bool;
}
