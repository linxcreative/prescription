<?php

namespace App\Repositories;

use App\Models\Investigation;

class InvestigationRepository extends MasterRepository
{
    public function __construct()
    {
        parent::__construct(new Investigation);
    }

    public function search(string $term, string $column = 'investigation_name'): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->where('investigation_name', 'like', "%{$term}%")
            ->orWhere('investigation_code', 'like', "%{$term}%")
            ->where('status', true)
            ->get();
    }
}
