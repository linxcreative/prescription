<?php

namespace App\Repositories;

use App\Models\Procedure;

class ProcedureRepository extends MasterRepository
{
    public function __construct()
    {
        parent::__construct(new Procedure);
    }

    public function search(string $term, string $column = 'procedure_name'): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->where('procedure_name', 'like', "%{$term}%")
            ->orWhere('procedure_code', 'like', "%{$term}%")
            ->where('status', true)
            ->get();
    }
}
