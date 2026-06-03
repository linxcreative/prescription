<?php

namespace App\Http\Controllers\Admin\Prescription;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\PrescriptionService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        protected PrescriptionService $prescriptionService
    ) {}

    public function daily(Request $request): View
    {
        $date = $request->get('date', today()->toDateString());
        $doctorId = $request->get('doctor_id');

        $query = \App\Models\Prescription::with(['doctor', 'diagnoses'])
            ->whereDate('prescription_date', $date);

        if ($doctorId) {
            $query->where('doctor_id', $doctorId);
        }

        $prescriptions = $query->latest()->get();
        $doctors = User::where('user_type', 'doctor')->where('is_active', true)->get();

        return view('admin.prescription.reports.daily', compact('prescriptions', 'date', 'doctorId', 'doctors'));
    }

    public function doctorWise(Request $request): View
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', now()->toDateString());

        $doctors = User::where('user_type', 'doctor')->where('is_active', true)
            ->get()
            ->map(function ($doctor) use ($dateFrom, $dateTo) {
                $stats = $this->prescriptionService->getDoctorStats($doctor->id, $dateFrom, $dateTo);
                $doctor->total_prescriptions = $stats['total'];
                return $doctor;
            });

        return view('admin.prescription.reports.doctor-wise', compact('doctors', 'dateFrom', 'dateTo'));
    }

    public function diagnosisStats(Request $request): View
    {
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $stats = $this->prescriptionService->getDiagnosisStats($dateFrom, $dateTo);

        return view('admin.prescription.reports.diagnosis-stats', compact('stats', 'dateFrom', 'dateTo'));
    }

    public function investigationStats(Request $request): View
    {
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');
        $stats = $this->prescriptionService->getInvestigationStats($dateFrom, $dateTo);

        return view('admin.prescription.reports.investigation-stats', compact('stats', 'dateFrom', 'dateTo'));
    }
}
