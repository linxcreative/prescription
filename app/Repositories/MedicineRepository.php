<?php

namespace App\Repositories;

use App\Models\Medicine;

class MedicineRepository extends MasterRepository
{
    public function __construct()
    {
        parent::__construct(new Medicine);
    }

    public function search(string $term, string $column = 'brand_name'): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->search($term)->where('status', true)->get();
    }

    public function searchByBrand(string $term): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->where('brand_name', 'like', "%{$term}%")
            ->where('status', true)->get();
    }

    public function searchByGeneric(string $term): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->where('generic_name', 'like', "%{$term}%")
            ->where('status', true)->get();
    }
}
