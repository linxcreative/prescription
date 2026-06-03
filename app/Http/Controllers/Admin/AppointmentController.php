<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\IncomeHead;
use App\Models\IncomeHeadDetail;
use App\Models\Journal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['patient', 'doctor', 'incomeHead']);

        if ($request->filled('date_from')) {
            $query->whereDate('appointment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('appointment_date', '<=', $request->date_to);
        }

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $appointments = $query->latest()->paginate(15);
        $doctors = Doctor::where('status', true)->get();

        return view('admin.appointments.index', compact('appointments', 'doctors'));
    }

    public function create()
    {
        $doctors = Doctor::where('status', true)->get();
        $incomeHeads = IncomeHead::where('status', true)->get();

        return view('admin.appointments.create', compact('doctors', 'incomeHeads'));
    }

    public function store(StoreAppointmentRequest $request)
    {
        try {
            $data = $request->validated();

            $feeDetail = IncomeHeadDetail::where('income_head_id', $data['income_head_id'])->first();

            $data['appointment_no'] = 'APT-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
            $data['total_fee'] = $feeDetail?->total_fee ?? 0;
            $data['doctor_amount'] = $feeDetail?->doctor_share ?? 0;
            $data['hospital_amount'] = $feeDetail?->hospital_share ?? 0;
            $data['status'] = Appointment::BOOKED;

            Appointment::create($data);

            return redirect()->route('admin.appointments.index')
                ->with('success', 'Appointment created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create appointment: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($id)
    {
        $appointment = Appointment::with(['patient', 'doctor', 'incomeHead', 'createdBy'])->findOrFail($id);

        return view('admin.appointments.show', compact('appointment'));
    }

    public function edit($id)
    {
        $appointment = Appointment::findOrFail($id);
        $doctors = Doctor::where('status', true)->get();
        $incomeHeads = IncomeHead::where('status', true)->get();

        return view('admin.appointments.edit', compact('appointment', 'doctors', 'incomeHeads'));
    }

    public function update(Request $request, $id)
    {
        try {
            $appointment = Appointment::findOrFail($id);
            $appointment->update($request->only([
                'patient_id', 'doctor_id', 'income_head_id',
                'appointment_date', 'appointment_time', 'notes',
            ]));

            return redirect()->route('admin.appointments.index')
                ->with('success', 'Appointment updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update appointment: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $appointment = Appointment::findOrFail($id);
            $appointment->delete();

            return redirect()->route('admin.appointments.index')
                ->with('success', 'Appointment deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete appointment: ' . $e->getMessage());
        }
    }

    public function confirm($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $appointment = Appointment::findOrFail($id);

                if ($appointment->status !== Appointment::BOOKED) {
                    throw new \Exception('Only booked appointments can be confirmed.');
                }

                $appointment->update(['status' => Appointment::CONFIRMED]);

                $this->createJournalEntries($appointment);
            });

            return redirect()->route('admin.appointments.index')
                ->with('success', 'Appointment confirmed successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to confirm appointment: ' . $e->getMessage());
        }
    }

    public function complete($id)
    {
        try {
            $appointment = Appointment::findOrFail($id);
            $appointment->update(['status' => Appointment::COMPLETED]);

            return redirect()->route('admin.appointments.index')
                ->with('success', 'Appointment completed successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to complete appointment: ' . $e->getMessage());
        }
    }

    public function cancel($id)
    {
        try {
            $appointment = Appointment::findOrFail($id);
            $appointment->update(['status' => Appointment::CANCELLED]);

            return redirect()->route('admin.appointments.index')
                ->with('success', 'Appointment cancelled successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to cancel appointment: ' . $e->getMessage());
        }
    }

    public function recentAppointments()
    {
        $appointments = Appointment::with(['patient:id,name', 'doctor:id,name'])
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($a) {
                return [
                    'appointment_no'   => $a->appointment_no,
                    'patient_name'     => $a->patient?->name,
                    'doctor_name'      => $a->doctor?->name,
                    'appointment_date' => $a->appointment_date,
                    'appointment_time' => $a->appointment_time,
                    'status'           => $a->status,
                    'total_fee'        => $a->total_fee,
                ];
            });

        return response()->json($appointments);
    }

    public function getDoctorDetails(Request $request)
    {
        $doctorId = $request->get('doctor_id');
        $date = $request->get('date');

        if (!$doctorId || !$date) {
            return response()->json(['error' => 'Missing parameters'], 400);
        }

        $dayOfWeek = (int) date('w', strtotime($date));

        $schedule = DoctorSchedule::where('doctor_id', $doctorId)
            ->where('day_of_week', $dayOfWeek)
            ->where('status', true)
            ->first();

        $appointmentCount = Appointment::where('doctor_id', $doctorId)
            ->where('appointment_date', $date)
            ->whereIn('status', [Appointment::BOOKED, Appointment::CONFIRMED])
            ->count();

        $available = $schedule ? ($appointmentCount < $schedule->max_patient) : false;

        return response()->json([
            'schedule' => $schedule,
            'appointment_count' => $appointmentCount,
            'max_patient' => $schedule?->max_patient ?? 0,
            'available' => $available,
        ]);
    }

    public function getIncomeHeadDetails(Request $request)
    {
        $incomeHeadId = $request->get('income_head_id');

        if (!$incomeHeadId) {
            return response()->json(['error' => 'Missing parameter'], 400);
        }

        $detail = IncomeHeadDetail::where('income_head_id', $incomeHeadId)->first();

        return response()->json($detail);
    }

    protected function createJournalEntries(Appointment $appointment): void
    {
        $voucherNo = 'VCH-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        Journal::create([
            'voucher_no' => $voucherNo,
            'voucher_date' => $appointment->appointment_date,
            'transaction_type' => 'Appointment Income',
            'account_head' => 'Cash',
            'debit_amount' => $appointment->total_fee,
            'credit_amount' => 0,
            'reference_type' => 'Appointment',
            'reference_id' => $appointment->id,
            'remarks' => 'Appointment fee received',
        ]);

        Journal::create([
            'voucher_no' => $voucherNo,
            'voucher_date' => $appointment->appointment_date,
            'transaction_type' => 'Appointment Income',
            'account_head' => 'Service Income',
            'debit_amount' => 0,
            'credit_amount' => $appointment->total_fee,
            'reference_type' => 'Appointment',
            'reference_id' => $appointment->id,
            'remarks' => 'Appointment income credited',
        ]);

        Journal::create([
            'voucher_no' => $voucherNo,
            'voucher_date' => $appointment->appointment_date,
            'transaction_type' => 'Doctor Share',
            'account_head' => 'Service Income',
            'debit_amount' => $appointment->doctor_amount,
            'credit_amount' => 0,
            'reference_type' => 'Appointment',
            'reference_id' => $appointment->id,
            'remarks' => 'Doctor share allocation',
        ]);

        Journal::create([
            'voucher_no' => $voucherNo,
            'voucher_date' => $appointment->appointment_date,
            'transaction_type' => 'Doctor Share',
            'account_head' => 'Doctor Payable',
            'debit_amount' => 0,
            'credit_amount' => $appointment->doctor_amount,
            'reference_type' => 'Appointment',
            'reference_id' => $appointment->id,
            'remarks' => 'Doctor share payable',
        ]);

        Journal::create([
            'voucher_no' => $voucherNo,
            'voucher_date' => $appointment->appointment_date,
            'transaction_type' => 'Hospital Share',
            'account_head' => 'Service Income',
            'debit_amount' => $appointment->hospital_amount,
            'credit_amount' => 0,
            'reference_type' => 'Appointment',
            'reference_id' => $appointment->id,
            'remarks' => 'Hospital share allocation',
        ]);

        Journal::create([
            'voucher_no' => $voucherNo,
            'voucher_date' => $appointment->appointment_date,
            'transaction_type' => 'Hospital Share',
            'account_head' => 'Hospital Income',
            'debit_amount' => 0,
            'credit_amount' => $appointment->hospital_amount,
            'reference_type' => 'Appointment',
            'reference_id' => $appointment->id,
            'remarks' => 'Hospital share income',
        ]);
    }
}
