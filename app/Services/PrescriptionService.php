<?php

namespace App\Services;

use App\Models\Prescription;
use App\Models\PrescriptionMedicine;
use App\Repositories\PrescriptionRepository;
use Illuminate\Support\Facades\DB;

class PrescriptionService
{
    public function __construct(
        protected PrescriptionRepository $prescriptionRepo
    ) {}

    public function generatePrescriptionNo(): string
    {
        $prefix = 'RX-';
        $date = now()->format('Ymd');
        $last = Prescription::whereDate('created_at', today())->count();
        return $prefix . $date . '-' . str_pad($last + 1, 4, '0', STR_PAD_LEFT);
    }

    public function createPrescription(array $data, array $relations = []): Prescription
    {
        return DB::transaction(function () use ($data, $relations) {
            $data['prescription_no'] = $data['prescription_no'] ?? $this->generatePrescriptionNo();
            $data['prescription_date'] = $data['prescription_date'] ?? now()->toDateString();
            $data['doctor_id'] = $data['doctor_id'] ?? auth()->id();

            $prescription = $this->prescriptionRepo->create($data);

            $this->syncRelations($prescription, $relations);

            return $prescription;
        });
    }

    public function updatePrescription(Prescription $prescription, array $data, array $relations = []): Prescription
    {
        return DB::transaction(function () use ($prescription, $data, $relations) {
            $this->prescriptionRepo->update($prescription, $data);
            $this->syncRelations($prescription, $relations);
            return $prescription->fresh();
        });
    }

    protected function syncRelations(Prescription $prescription, array $relations): void
    {
        if (isset($relations['diagnoses'])) {
            $prescription->diagnoses()->sync($relations['diagnoses']);
        }
        if (isset($relations['investigations'])) {
            $prescription->investigations()->sync($relations['investigations']);
        }
        if (isset($relations['procedures'])) {
            $prescription->procedures()->sync($relations['procedures']);
        }
        if (isset($relations['advices'])) {
            $prescription->advices()->sync($relations['advices']);
        }
        if (isset($relations['medicines'])) {
            $prescription->medicines()->delete();
            foreach ($relations['medicines'] as $med) {
                $prescription->medicines()->create([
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

    public function deletePrescription(Prescription $prescription): bool
    {
        return DB::transaction(function () use ($prescription) {
            return $this->prescriptionRepo->delete($prescription);
        });
    }

    public function getDoctorStats(int $doctorId, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $query = Prescription::where('doctor_id', $doctorId);
        if ($dateFrom) $query->whereDate('prescription_date', '>=', $dateFrom);
        if ($dateTo) $query->whereDate('prescription_date', '<=', $dateTo);

        return [
            'total' => $query->count(),
            'today' => Prescription::where('doctor_id', $doctorId)
                ->whereDate('prescription_date', today())->count(),
        ];
    }

    public function getDiagnosisStats(?string $dateFrom = null, ?string $dateTo = null): array
    {
        $query = DB::table('prescription_diagnoses')
            ->join('diagnoses', 'diagnoses.id', '=', 'prescription_diagnoses.diagnosis_id')
            ->join('prescriptions', 'prescriptions.id', '=', 'prescription_diagnoses.prescription_id')
            ->select('diagnoses.diagnosis_name', DB::raw('count(*) as total'))
            ->groupBy('diagnoses.diagnosis_name');

        if ($dateFrom) $query->whereDate('prescriptions.prescription_date', '>=', $dateFrom);
        if ($dateTo) $query->whereDate('prescriptions.prescription_date', '<=', $dateTo);

        return $query->orderByDesc('total')->take(20)->get()->toArray();
    }

    public function getInvestigationStats(?string $dateFrom = null, ?string $dateTo = null): array
    {
        $query = DB::table('prescription_investigations')
            ->join('investigations', 'investigations.id', '=', 'prescription_investigations.investigation_id')
            ->join('prescriptions', 'prescriptions.id', '=', 'prescription_investigations.prescription_id')
            ->select('investigations.investigation_name', DB::raw('count(*) as total'))
            ->groupBy('investigations.investigation_name');

        if ($dateFrom) $query->whereDate('prescriptions.prescription_date', '>=', $dateFrom);
        if ($dateTo) $query->whereDate('prescriptions.prescription_date', '<=', $dateTo);

        return $query->orderByDesc('total')->take(20)->get()->toArray();
    }
}
