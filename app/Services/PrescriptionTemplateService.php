<?php

namespace App\Services;

use App\Models\PrescriptionTemplate;
use App\Repositories\PrescriptionTemplateRepository;
use Illuminate\Support\Facades\DB;

class PrescriptionTemplateService
{
    public function __construct(
        protected PrescriptionTemplateRepository $templateRepo
    ) {}

    public function createTemplate(array $data, array $relations = []): PrescriptionTemplate
    {
        return DB::transaction(function () use ($data, $relations) {
            $data['doctor_id'] = $data['doctor_id'] ?? auth()->id();

            $template = $this->templateRepo->create($data);
            $this->syncRelations($template, $relations);

            return $template;
        });
    }

    public function updateTemplate(PrescriptionTemplate $template, array $data, array $relations = []): PrescriptionTemplate
    {
        return DB::transaction(function () use ($template, $data, $relations) {
            $this->templateRepo->update($template, $data);
            $this->syncRelations($template, $relations);
            return $template->fresh();
        });
    }

    protected function syncRelations(PrescriptionTemplate $template, array $relations): void
    {
        if (isset($relations['diagnoses'])) {
            $template->diagnoses()->sync($relations['diagnoses']);
        }
        if (isset($relations['investigations'])) {
            $template->investigations()->sync($relations['investigations']);
        }
        if (isset($relations['procedures'])) {
            $template->procedures()->sync($relations['procedures']);
        }
        if (isset($relations['advices'])) {
            $template->advices()->sync($relations['advices']);
        }
        if (isset($relations['follow_ups'])) {
            $template->followUps()->sync($relations['follow_ups']);
        }
        if (isset($relations['medicines'])) {
            $template->medicines()->delete();
            foreach ($relations['medicines'] as $med) {
                $template->medicines()->create([
                    'medicine_id' => $med['medicine_id'],
                    'eye' => $med['eye'] ?? null,
                    'dosage' => $med['dosage'] ?? null,
                    'frequency' => $med['frequency'] ?? null,
                    'duration' => $med['duration'] ?? null,
                    'instruction' => $med['instruction'] ?? null,
                ]);
            }
        }
    }

    public function duplicateTemplate(int $id, int $newDoctorId): PrescriptionTemplate
    {
        $original = $this->templateRepo->findOrFail($id);

        return DB::transaction(function () use ($original, $newDoctorId) {
            $data = $original->only([
                'template_name', 'template_category', 'description', 'status'
            ]);
            $data['template_name'] = $data['template_name'] . ' (Copy)';
            $data['doctor_id'] = $newDoctorId;
            $data['is_favorite'] = false;

            $relations = [
                'diagnoses' => $original->diagnoses->pluck('id')->toArray(),
                'investigations' => $original->investigations->pluck('id')->toArray(),
                'procedures' => $original->procedures->pluck('id')->toArray(),
                'advices' => $original->advices->pluck('id')->toArray(),
                'follow_ups' => $original->followUps->pluck('id')->toArray(),
                'medicines' => $original->medicines->toArray(),
            ];

            return $this->createTemplate($data, $relations);
        });
    }

    public function toggleFavorite(int $id): bool
    {
        $template = $this->templateRepo->findOrFail($id);
        $template->update(['is_favorite' => !$template->is_favorite]);
        return $template->is_favorite;
    }
}
