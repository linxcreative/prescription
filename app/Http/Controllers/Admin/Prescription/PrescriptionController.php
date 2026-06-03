<?php

namespace App\Http\Controllers\Admin\Prescription;

use App\Http\Controllers\Controller;
use App\Http\Requests\Prescription\StorePrescriptionRequest;
use App\Models\Advice;
use App\Models\Appointment;
use App\Models\Diagnosis;
use App\Models\FollowUp;
use App\Models\Investigation;
use App\Models\Medicine;
use App\Models\Procedure;
use App\Models\User;
use App\Repositories\PrescriptionRepository;
use App\Services\PrescriptionService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PrescriptionController extends Controller
{
    public function __construct(
        protected PrescriptionService $prescriptionService,
        protected PrescriptionRepository $prescriptionRepo
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only(['doctor_id', 'date_from', 'date_to', 'search']);
        $prescriptions = $this->prescriptionRepo->filter($filters);
        $doctors = User::where('user_type', 'doctor')->where('is_active', true)->get();

        return Inertia::render('Prescription/Index', [
            'prescriptions' => $prescriptions,
            'filters' => $filters,
            'doctors' => $doctors,
        ]);
    }

    public function create(Request $request)
    {
        $doctors = User::where('user_type', 'doctor')->where('is_active', true)->get();

        $defaultDoctorId = null;
        $appointment = null;

        if (auth()->user()->isDoctor()) {
            $defaultDoctorId = auth()->id();
        }

        if ($request->filled('appointment_id')) {
            $appointment = Appointment::with('patient')->findOrFail($request->appointment_id);
            if ($appointment->doctor && !$defaultDoctorId) {
                $doctorUser = User::where('email', $appointment->doctor->email)
                    ->where('user_type', 'doctor')
                    ->first();
                if ($doctorUser) {
                    $defaultDoctorId = $doctorUser->id;
                }
            }
        }

        return Inertia::render('Prescription/Create', [
            'doctors' => $doctors,
            'defaultDoctorId' => $defaultDoctorId,
            'appointment' => $appointment,
        ]);
    }

    public function store(StorePrescriptionRequest $request)
    {
        $data = $request->safe()->except([
            'diagnoses', 'investigations', 'procedures', 'advices', 'medicines'
        ]);
        $relations = $request->only([
            'diagnoses', 'investigations', 'procedures', 'advices', 'medicines'
        ]);

        $prescription = $this->prescriptionService->createPrescription($data, $relations);

        if ($request->has('save_and_new')) {
            return redirect()->back()->with('success', 'Prescription created successfully.');
        }

        return redirect()->route('admin.prescription.prescriptions.show', $prescription)
            ->with('success', 'Prescription created successfully.');
    }

    public function show($id)
    {
        $prescription = $this->prescriptionRepo->findOrFail($id);

        return Inertia::render('Prescription/Show', [
            'prescription' => $prescription,
        ]);
    }

    public function edit($id)
    {
        $prescription = $this->prescriptionRepo->findOrFail($id);
        $diagnoses = Diagnosis::where('status', true)->get();
        $investigations = Investigation::where('status', true)->get();
        $procedures = Procedure::where('status', true)->get();
        $advices = Advice::where('status', true)->get();
        $medicines = Medicine::where('status', true)->orderBy('brand_name')->get();
        $followUps = FollowUp::where('status', true)->get();
        $doctors = User::where('user_type', 'doctor')->where('is_active', true)->get();

        return Inertia::render('Prescription/Edit', [
            'prescription' => $prescription,
            'diagnoses' => $diagnoses,
            'investigations' => $investigations,
            'procedures' => $procedures,
            'advices' => $advices,
            'medicines' => $medicines,
            'followUps' => $followUps,
            'doctors' => $doctors,
        ]);
    }

    public function update(StorePrescriptionRequest $request, $id)
    {
        $prescription = $this->prescriptionRepo->findOrFail($id);
        $data = $request->safe()->except([
            'diagnoses', 'investigations', 'procedures', 'advices', 'medicines'
        ]);
        $relations = $request->only([
            'diagnoses', 'investigations', 'procedures', 'advices', 'medicines'
        ]);

        $this->prescriptionService->updatePrescription($prescription, $data, $relations);

        return redirect()->route('admin.prescription.prescriptions.show', $prescription)
            ->with('success', 'Prescription updated successfully.');
    }

    public function destroy($id)
    {
        $prescription = $this->prescriptionRepo->findOrFail($id);
        $this->prescriptionService->deletePrescription($prescription);

        return redirect()->route('admin.prescription.prescriptions.index')
            ->with('success', 'Prescription deleted successfully.');
    }

    public function print($id)
    {
        $prescription = $this->prescriptionRepo->findOrFail($id);

        return Inertia::render('Prescription/Print', [
            'prescription' => $prescription,
        ]);
    }

    public function searchMedicines(Request $request)
    {
        $term = $request->get('q', '');
        $medicines = Medicine::where('status', true)
            ->where(function ($q) use ($term) {
                $q->where('brand_name', 'like', "%{$term}%")
                  ->orWhere('generic_name', 'like', "%{$term}%")
                  ->orWhere('manufacturer', 'like', "%{$term}%");
            })
            ->orderBy('brand_name')
            ->take(20)
            ->get(['id', 'brand_name', 'generic_name', 'strength', 'dosage_form']);

        return response()->json($medicines);
    }
}
