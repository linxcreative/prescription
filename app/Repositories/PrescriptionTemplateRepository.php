<?php

namespace App\Repositories;

use App\Models\PrescriptionTemplate;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PrescriptionTemplateRepository
{
    public function __construct(protected PrescriptionTemplate $model) {}

    public function forDoctor(int $doctorId): LengthAwarePaginator
    {
        return $this->model->where('doctor_id', $doctorId)
            ->orWhere('is_global', true)
            ->latest()->paginate(20);
    }

    public function findOrFail(int $id): PrescriptionTemplate
    {
        return $this->model->with([
            'diagnoses', 'investigations', 'procedures',
            'advices', 'medicines.medicine', 'followUps'
        ])->findOrFail($id);
    }

    public function create(array $data): PrescriptionTemplate
    {
        return $this->model->create($data);
    }

    public function update(PrescriptionTemplate $template, array $data): PrescriptionTemplate
    {
        $template->update($data);
        return $template;
    }

    public function delete(PrescriptionTemplate $template): bool
    {
        return $template->delete();
    }

    public function search(string $term, int $doctorId): Collection
    {
        return $this->model->where(function ($q) use ($doctorId) {
                $q->where('doctor_id', $doctorId)->orWhere('is_global', true);
            })
            ->where('template_name', 'like', "%{$term}%")
            ->get();
    }
}
