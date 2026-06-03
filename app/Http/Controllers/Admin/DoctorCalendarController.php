<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDoctorCalendarRequest;
use App\Models\DoctorCalendar;

class DoctorCalendarController extends Controller
{
    public function index($doctor_id)
    {
        $calendars = DoctorCalendar::where('doctor_id', $doctor_id)->get();

        if (request()->wantsJson()) {
            return response()->json($calendars);
        }

        return view('admin.doctors.calendars', compact('calendars', 'doctor_id'));
    }

    public function store(StoreDoctorCalendarRequest $request)
    {
        try {
            DoctorCalendar::create($request->validated());

            return redirect()->back()
                ->with('success', 'Calendar entry created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create calendar entry: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function update(StoreDoctorCalendarRequest $request, $id)
    {
        try {
            $calendar = DoctorCalendar::findOrFail($id);
            $calendar->update($request->validated());

            return redirect()->back()
                ->with('success', 'Calendar entry updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update calendar entry: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $calendar = DoctorCalendar::findOrFail($id);
            $calendar->delete();

            return redirect()->back()
                ->with('success', 'Calendar entry deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete calendar entry: ' . $e->getMessage());
        }
    }
}
