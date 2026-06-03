<?php

namespace App\Http\Controllers\Admin\Prescription;

use App\Http\Controllers\Controller;
use App\Models\Advice;
use App\Models\Diagnosis;
use App\Models\FollowUp;
use App\Models\Investigation;
use App\Models\Medicine;
use App\Models\PrescriptionTemplate;
use App\Models\Procedure;
use App\Repositories\PrescriptionTemplateRepository;
use App\Services\PrescriptionTemplateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PrescriptionTemplateController extends Controller
{
    public function __construct(
        protected PrescriptionTemplateService $templateService,
        protected PrescriptionTemplateRepository $templateRepo
    ) {}

    public function index(Request $request)
    {
        $query = PrescriptionTemplate::withCount(['diagnoses', 'medicines'])
            ->where(function ($q) {
                $q->where('doctor_id', auth()->id())->orWhere('is_global', true);
            });

        if ($request->filled('category')) {
            $query->where('template_category', $request->category);
        }
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($sub) use ($q) {
                $sub->where('template_name', 'like', "%{$q}%")
                    ->orWhere('template_category', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        $templates = $query->latest()->get();
        $categories = PrescriptionTemplate::where(function ($q) {
                $q->where('doctor_id', auth()->id())->orWhere('is_global', true);
            })
            ->whereNotNull('template_category')
            ->distinct('template_category')
            ->pluck('template_category');

        return view('admin.prescription.templates.index', compact('templates', 'categories'));
    }

    public function create()
    {
        $diagnoses = Diagnosis::where('status', true)->get();
        $investigations = Investigation::where('status', true)->get();
        $procedures = Procedure::where('status', true)->get();
        $advices = Advice::where('status', true)->get();
        $medicines = Medicine::where('status', true)->orderBy('brand_name')->get();
        $followUps = FollowUp::where('status', true)->get();

        return view('admin.prescription.templates.create', compact(
            'diagnoses', 'investigations', 'procedures', 'advices', 'medicines', 'followUps'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'template_name' => ['required', 'string', 'max:255'],
            'template_category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'is_favorite' => ['nullable', 'boolean'],
            'diagnosis_ids' => ['nullable', 'array'],
            'diagnosis_ids.*' => ['integer', 'exists:diagnoses,id'],
            'investigation_ids' => ['nullable', 'array'],
            'investigation_ids.*' => ['integer', 'exists:investigations,id'],
            'procedure_ids' => ['nullable', 'array'],
            'procedure_ids.*' => ['integer', 'exists:procedures,id'],
            'advice_ids' => ['nullable', 'array'],
            'advice_ids.*' => ['integer', 'exists:advices,id'],
            'followup_ids' => ['nullable', 'array'],
            'followup_ids.*' => ['integer', 'exists:follow_ups,id'],
            'medicine_ids' => ['nullable', 'array'],
            'medicine_ids.*' => ['integer', 'exists:medicines,id'],
            'medicine_eye' => ['nullable', 'array'],
            'medicine_eye.*' => ['nullable', 'string', 'max:10'],
            'dosage' => ['nullable', 'array'],
            'dosage.*' => ['nullable', 'string', 'max:100'],
            'frequency' => ['nullable', 'array'],
            'frequency.*' => ['nullable', 'string', 'max:100'],
            'duration' => ['nullable', 'array'],
            'duration.*' => ['nullable', 'string', 'max:100'],
            'instruction' => ['nullable', 'array'],
            'instruction.*' => ['nullable', 'string'],
        ]);

        $data['doctor_id'] = auth()->id();
        $data['is_favorite'] = $request->boolean('is_favorite');

        $relations = [
            'diagnoses' => $request->input('diagnosis_ids', []),
            'investigations' => $request->input('investigation_ids', []),
            'procedures' => $request->input('procedure_ids', []),
            'advices' => $request->input('advice_ids', []),
            'follow_ups' => $request->input('followup_ids', []),
            'medicines' => $this->buildMedicinesArray($request),
        ];

        $this->templateService->createTemplate($data, $relations);

        return redirect()->route('admin.prescription.templates.index')
            ->with('success', 'Template created successfully.');
    }

    public function show(int $id): JsonResponse
    {
        $template = $this->templateRepo->findOrFail($id);

        return response()->json([
            'template' => $template,
            'diagnoses' => $template->diagnoses,
            'investigations' => $template->investigations,
            'procedures' => $template->procedures,
            'advices' => $template->advices,
            'medicines' => $template->medicines->load('medicine'),
            'follow_ups' => $template->followUps,
        ]);
    }

    public function edit($id)
    {
        $template = $this->templateRepo->findOrFail($id);
        $diagnoses = Diagnosis::where('status', true)->get();
        $investigations = Investigation::where('status', true)->get();
        $procedures = Procedure::where('status', true)->get();
        $advices = Advice::where('status', true)->get();
        $medicines = Medicine::where('status', true)->orderBy('brand_name')->get();
        $followUps = FollowUp::where('status', true)->get();

        return view('admin.prescription.templates.edit', compact(
            'template', 'diagnoses', 'investigations', 'procedures', 'advices', 'medicines', 'followUps'
        ));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $template = $this->templateRepo->findOrFail($id);

        $data = $request->validate([
            'template_name' => ['required', 'string', 'max:255'],
            'template_category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'is_favorite' => ['nullable', 'boolean'],
            'diagnosis_ids' => ['nullable', 'array'],
            'diagnosis_ids.*' => ['integer', 'exists:diagnoses,id'],
            'investigation_ids' => ['nullable', 'array'],
            'investigation_ids.*' => ['integer', 'exists:investigations,id'],
            'procedure_ids' => ['nullable', 'array'],
            'procedure_ids.*' => ['integer', 'exists:procedures,id'],
            'advice_ids' => ['nullable', 'array'],
            'advice_ids.*' => ['integer', 'exists:advices,id'],
            'followup_ids' => ['nullable', 'array'],
            'followup_ids.*' => ['integer', 'exists:follow_ups,id'],
            'medicine_ids' => ['nullable', 'array'],
            'medicine_ids.*' => ['integer', 'exists:medicines,id'],
            'medicine_eye' => ['nullable', 'array'],
            'medicine_eye.*' => ['nullable', 'string', 'max:10'],
            'dosage' => ['nullable', 'array'],
            'dosage.*' => ['nullable', 'string', 'max:100'],
            'frequency' => ['nullable', 'array'],
            'frequency.*' => ['nullable', 'string', 'max:100'],
            'duration' => ['nullable', 'array'],
            'duration.*' => ['nullable', 'string', 'max:100'],
            'instruction' => ['nullable', 'array'],
            'instruction.*' => ['nullable', 'string'],
        ]);

        $data['is_favorite'] = $request->boolean('is_favorite');

        $relations = [
            'diagnoses' => $request->input('diagnosis_ids', []),
            'investigations' => $request->input('investigation_ids', []),
            'procedures' => $request->input('procedure_ids', []),
            'advices' => $request->input('advice_ids', []),
            'follow_ups' => $request->input('followup_ids', []),
            'medicines' => $this->buildMedicinesArray($request),
        ];

        $this->templateService->updateTemplate($template, $data, $relations);

        return redirect()->route('admin.prescription.templates.index')
            ->with('success', 'Template updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        $template = $this->templateRepo->findOrFail($id);
        $this->templateService->deleteTemplate($template);

        return redirect()->route('admin.prescription.templates.index')
            ->with('success', 'Template deleted successfully.');
    }

    public function duplicate(int $id): RedirectResponse
    {
        $this->templateService->duplicateTemplate($id, auth()->id());

        return redirect()->route('admin.prescription.templates.index')
            ->with('success', 'Template duplicated successfully.');
    }

    public function toggleFavorite(int $id): RedirectResponse
    {
        $this->templateService->toggleFavorite($id);

        return redirect()->back()->with('success', 'Template favorite status updated.');
    }

    protected function buildMedicinesArray(Request $request): array
    {
        $medicines = [];
        $ids = $request->input('medicine_ids', []);
        if (empty($ids)) return $medicines;

        $eyes = $request->input('medicine_eye', []);
        $dosages = $request->input('dosage', []);
        $frequencies = $request->input('frequency', []);
        $durations = $request->input('duration', []);
        $instructions = $request->input('instruction', []);

        foreach ($ids as $i => $medicineId) {
            $medicines[] = [
                'medicine_id' => $medicineId,
                'eye' => $eyes[$i] ?? null,
                'dosage' => $dosages[$i] ?? null,
                'frequency' => $frequencies[$i] ?? null,
                'duration' => $durations[$i] ?? null,
                'instruction' => $instructions[$i] ?? null,
            ];
        }

        return $medicines;
    }
}
