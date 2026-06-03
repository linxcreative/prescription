<?php

namespace App\Repositories;

use App\Models\Advice;

class AdviceRepository extends MasterRepository
{
    public function __construct()
    {
        parent::__construct(new Advice);
    }

    public function search(string $term, string $column = 'advice_text'): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->where('advice_text', 'like', "%{$term}%")
            ->where('status', true)
            ->get();
    }
}
