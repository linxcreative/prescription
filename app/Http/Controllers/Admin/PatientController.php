<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuickPatientRequest;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::withCount('appointments')->paginate(10);

        return view('admin.patients.index', compact('patients'));
    }

    public function create()
    {
        return view('admin.patients.create');
    }

    public function store(StorePatientRequest $request)
    {
        try {
            $data = $request->validated();
            $data['patient_code'] = 'PAT-' . strtoupper(uniqid());
            Patient::create($data);

            return redirect()->route('admin.patients.index')
                ->with('success', 'Patient created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create patient: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($id)
    {
        $patient = Patient::with('appointments.doctor', 'appointments.incomeHead')->findOrFail($id);

        return view('admin.patients.show', compact('patient'));
    }

    public function edit($id)
    {
        $patient = Patient::findOrFail($id);

        return view('admin.patients.edit', compact('patient'));
    }

    public function update(UpdatePatientRequest $request, $id)
    {
        try {
            $patient = Patient::findOrFail($id);
            $patient->update($request->validated());

            return redirect()->route('admin.patients.index')
                ->with('success', 'Patient updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update patient: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $patient = Patient::findOrFail($id);
            $patient->delete();

            return redirect()->route('admin.patients.index')
                ->with('success', 'Patient deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete patient: ' . $e->getMessage());
        }
    }

    public function quickRegister(QuickPatientRequest $request)
    {
        try {
            $data = $request->validated();
            $data['patient_code'] = 'PAT-' . strtoupper(uniqid());

            $patient = Patient::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Patient registered successfully.',
                'patient' => $patient
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to register patient: ' . $e->getMessage()
            ], 500);
        }
    }

    public function search(Request $request)
    {
        $query = $request->get('q', $request->get('mobile', ''));

        $patients = Patient::where('mobile', 'like', "%{$query}%")
            ->orWhere('name', 'like', "%{$query}%")
            ->take(20)
            ->get();

        return response()->json($patients);
    }
}
