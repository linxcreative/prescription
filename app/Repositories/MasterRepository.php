<?php

namespace App\Repositories;

use App\Repositories\Contracts\MasterRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

abstract class MasterRepository extends BaseRepository implements MasterRepositoryInterface
{
    public function getActive(): Collection
    {
        return $this->model->where('status', true)->latest()->get();
    }

    public function toggleStatus(int $id): bool
    {
        $record = $this->findOrFail($id);
        $record->update(['status' => !$record->status]);
        return $record->status;
    }
}
