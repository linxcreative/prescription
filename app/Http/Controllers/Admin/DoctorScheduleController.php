<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDoctorScheduleRequest;
use App\Models\DoctorSchedule;

class DoctorScheduleController extends Controller
{
    public function index($doctor_id)
    {
        $schedules = DoctorSchedule::where('doctor_id', $doctor_id)->get();

        if (request()->wantsJson()) {
            return response()->json($schedules);
        }

        return view('admin.doctors.schedules', compact('schedules', 'doctor_id'));
    }

    public function store(StoreDoctorScheduleRequest $request)
    {
        try {
            DoctorSchedule::create($request->validated());

            return redirect()->back()
                ->with('success', 'Schedule created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create schedule: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function update(StoreDoctorScheduleRequest $request, $id)
    {
        try {
            $schedule = DoctorSchedule::findOrFail($id);
            $schedule->update($request->validated());

            return redirect()->back()
                ->with('success', 'Schedule updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update schedule: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $schedule = DoctorSchedule::findOrFail($id);
            $schedule->delete();

            return redirect()->back()
                ->with('success', 'Schedule deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete schedule: ' . $e->getMessage());
        }
    }
}
