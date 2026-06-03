<?php

namespace App\Services;

use App\Interfaces\ExpenseHeadRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

class ExpenseHeadService
{
    public function __construct(
        protected ExpenseHeadRepositoryInterface $expenseHeadRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->expenseHeadRepository->all();
    }

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->expenseHeadRepository->paginate($perPage);
    }

    public function find(int $id): ?Model
    {
        return $this->expenseHeadRepository->find($id);
    }

    public function create(array $data): Model
    {
        return $this->expenseHeadRepository->create($data);
    }

    public function update(int $id, array $data): Model
    {
        return $this->expenseHeadRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->expenseHeadRepository->delete($id);
    }

    public function getActiveHeads(): Collection
    {
        return $this->expenseHeadRepository->getActiveHeads();
    }
}
