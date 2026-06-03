<?php

namespace App\Services;

use App\Repositories\Contracts\MasterRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class MasterService
{
    public function __construct(
        protected MasterRepositoryInterface $repository
    ) {}

    public function all(): Collection
    {
        return $this->repository->all();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage);
    }

    public function getActive(): Collection
    {
        return $this->repository->getActive();
    }

    public function find(int $id)
    {
        return $this->repository->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data)
    {
        $model = $this->repository->findOrFail($id);
        return $this->repository->update($model, $data);
    }

    public function delete(int $id): bool
    {
        $model = $this->repository->findOrFail($id);
        return $this->repository->delete($model);
    }

    public function toggleStatus(int $id): bool
    {
        return $this->repository->toggleStatus($id);
    }

    public function search(string $term): Collection
    {
        return $this->repository->search($term);
    }
}
