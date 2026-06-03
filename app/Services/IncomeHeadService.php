<?php

namespace App\Services;

use App\Interfaces\IncomeHeadDetailRepositoryInterface;
use App\Interfaces\IncomeHeadRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

class IncomeHeadService
{
    public function __construct(
        protected IncomeHeadRepositoryInterface $incomeHeadRepository,
        protected IncomeHeadDetailRepositoryInterface $incomeHeadDetailRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->incomeHeadRepository->all();
    }

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->incomeHeadRepository->paginate($perPage);
    }

    public function find(int $id): ?Model
    {
        return $this->incomeHeadRepository->find($id);
    }

    public function create(array $data): Model
    {
        return $this->incomeHeadRepository->create($data);
    }

    public function update(int $id, array $data): Model
    {
        return $this->incomeHeadRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->incomeHeadRepository->delete($id);
    }

    public function getActiveHeads(): Collection
    {
        return $this->incomeHeadRepository->getActiveHeads();
    }

    public function createWithDetail(array $headData, array $detailData): Model
    {
        $head = $this->incomeHeadRepository->create($headData);

        $this->incomeHeadDetailRepository->create([
            'income_head_id' => $head->id,
            'total_fee' => $detailData['total_fee'],
            'doctor_share' => $detailData['doctor_share'],
            'hospital_share' => $detailData['hospital_share'],
        ]);

        return $head;
    }

    public function updateWithDetail(int $id, array $headData, array $detailData): Model
    {
        $head = $this->incomeHeadRepository->update($id, $headData);

        $detail = $this->incomeHeadDetailRepository->getDetailByHead($id);

        if ($detail) {
            $this->incomeHeadDetailRepository->update($detail->id, [
                'total_fee' => $detailData['total_fee'],
                'doctor_share' => $detailData['doctor_share'],
                'hospital_share' => $detailData['hospital_share'],
            ]);
        } else {
            $this->incomeHeadDetailRepository->create([
                'income_head_id' => $head->id,
                'total_fee' => $detailData['total_fee'],
                'doctor_share' => $detailData['doctor_share'],
                'hospital_share' => $detailData['hospital_share'],
            ]);
        }

        return $head;
    }
}
