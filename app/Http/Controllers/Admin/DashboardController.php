<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Journal;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();

        $todayAppointments = Appointment::whereDate('appointment_date', $today)->count();
        $confirmedAppointments = Appointment::whereDate('appointment_date', $today)->where('status', Appointment::CONFIRMED)->count();
        $pendingAppointments = Appointment::whereDate('appointment_date', $today)->where('status', Appointment::BOOKED)->count();

        $todayIncome = Journal::whereDate('voucher_date', $today)
            ->where('transaction_type', 'Appointment Income')
            ->sum('credit_amount');

        $todayExpense = Journal::whereDate('voucher_date', $today)
            ->where('transaction_type', 'Expense')
            ->sum('debit_amount');

        $todayDoctorShare = Journal::whereDate('voucher_date', $today)
            ->where('transaction_type', 'Doctor Share')
            ->sum('credit_amount');

        $todayHospitalShare = Journal::whereDate('voucher_date', $today)
            ->where('transaction_type', 'Hospital Share')
            ->sum('credit_amount');

        $monthlyIncome = collect();
        $monthlyExpense = collect();
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $start = $date->copy()->startOfMonth()->toDateString();
            $end = $date->copy()->endOfMonth()->toDateString();

            $income = Journal::whereBetween('voucher_date', [$start, $end])
                ->whereIn('transaction_type', ['Appointment Income', 'Hospital Share'])
                ->sum('credit_amount');

            $expense = Journal::whereBetween('voucher_date', [$start, $end])
                ->where('transaction_type', 'Expense')
                ->sum('debit_amount');

            $monthlyIncome->push([
                'month' => $date->format('M Y'),
                'income' => (float) $income,
                'expense' => (float) $expense,
            ]);
        }

        $doctorCollections = Doctor::select('doctors.id', 'doctors.name', DB::raw('count(appointments.id) as appointments_count'), DB::raw('coalesce(sum(appointments.total_fee),0) as total_fee'), DB::raw('coalesce(sum(appointments.doctor_amount),0) as doctor_amount'), DB::raw('coalesce(sum(appointments.hospital_amount),0) as hospital_amount'))
            ->leftJoin('appointments', function ($join) use ($today) {
                $join->on('doctors.id', '=', 'appointments.doctor_id')
                    ->whereDate('appointments.appointment_date', '=', $today);
            })
            ->groupBy('doctors.id', 'doctors.name')
            ->get();

        $recentAppointments = Appointment::with(['patient', 'doctor', 'incomeHead'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'todayAppointments',
            'confirmedAppointments',
            'pendingAppointments',
            'todayIncome',
            'todayExpense',
            'todayDoctorShare',
            'todayHospitalShare',
            'monthlyIncome',
            'doctorCollections',
            'recentAppointments'
        ));
    }
}
