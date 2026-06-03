<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Journal;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function appointmentReport(Request $request)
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

        $appointments = $query->latest()->get();
        $doctors = Doctor::where('status', true)->get();

        return view('admin.reports.appointments', compact('appointments', 'doctors'));
    }

    public function patientReport(Request $request)
    {
        $query = Patient::withCount(['appointments' => function ($q) use ($request) {
            if ($request->filled('date_from')) {
                $q->whereDate('appointment_date', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $q->whereDate('appointment_date', '<=', $request->date_to);
            }
        }]);

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $patients = $query->latest()->get();

        $newPatients = $patients->filter(fn($p) => $p->appointments_count <= 1);
        $followUpPatients = $patients->filter(fn($p) => $p->appointments_count > 1);

        return view('admin.reports.patients', compact('patients', 'newPatients', 'followUpPatients'));
    }

    public function incomeReport(Request $request)
    {
        $query = Journal::where('credit_amount', '>', 0);

        if ($request->filled('date_from')) {
            $query->whereDate('voucher_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('voucher_date', '<=', $request->date_to);
        }

        $groupBy = $request->get('group_by', 'daily');

        if ($groupBy === 'monthly') {
            $incomeData = $query->select(
                    DB::raw("DATE_FORMAT(voucher_date, '%Y-%m') as period"),
                    DB::raw('SUM(credit_amount) as total'),
                    'account_head'
                )
                ->groupBy('period', 'account_head')
                ->orderBy('period')
                ->get();
        } else {
            $incomeData = $query->select(
                    DB::raw('voucher_date as period'),
                    DB::raw('SUM(credit_amount) as total'),
                    'account_head'
                )
                ->groupBy('period', 'account_head')
                ->orderBy('period')
                ->get();
        }

        $totalIncome = $incomeData->sum('total');

        return view('admin.reports.income', compact('incomeData', 'totalIncome', 'groupBy'));
    }

    public function expenseReport(Request $request)
    {
        $query = Journal::where('debit_amount', '>', 0);

        if ($request->filled('date_from')) {
            $query->whereDate('voucher_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('voucher_date', '<=', $request->date_to);
        }

        $groupBy = $request->get('group_by', 'daily');

        if ($groupBy === 'monthly') {
            $expenseData = $query->select(
                    DB::raw("DATE_FORMAT(voucher_date, '%Y-%m') as period"),
                    DB::raw('SUM(debit_amount) as total'),
                    'account_head'
                )
                ->groupBy('period', 'account_head')
                ->orderBy('period')
                ->get();
        } else {
            $expenseData = $query->select(
                    DB::raw('voucher_date as period'),
                    DB::raw('SUM(debit_amount) as total'),
                    'account_head'
                )
                ->groupBy('period', 'account_head')
                ->orderBy('period')
                ->get();
        }

        $totalExpense = $expenseData->sum('total');

        return view('admin.reports.expense', compact('expenseData', 'totalExpense', 'groupBy'));
    }

    public function doctorEarningReport(Request $request)
    {
        $query = Appointment::select(
                'doctor_id',
                DB::raw('SUM(total_fee) as total_fee'),
                DB::raw('SUM(doctor_amount) as total_doctor_share'),
                DB::raw('SUM(hospital_amount) as total_hospital_share'),
                DB::raw('COUNT(*) as total_appointments')
            )
            ->whereIn('status', [Appointment::CONFIRMED, Appointment::COMPLETED])
            ->groupBy('doctor_id');

        if ($request->filled('date_from')) {
            $query->whereDate('appointment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('appointment_date', '<=', $request->date_to);
        }

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        $earnings = $query->get();
        $doctors = Doctor::where('status', true)->get();

        return view('admin.reports.doctor-earnings', compact('earnings', 'doctors'));
    }

    public function cashBook(Request $request)
    {
        $from = $request->get('date_from', Carbon::now()->startOfMonth()->toDateString());
        $to = $request->get('date_to', Carbon::now()->endOfMonth()->toDateString());

        $journals = Journal::whereBetween('voucher_date', [$from, $to])
            ->orderBy('voucher_date')
            ->orderBy('created_at')
            ->get();

        $openingBalance = Journal::where('voucher_date', '<', $from)
            ->selectRaw('COALESCE(SUM(credit_amount), 0) - COALESCE(SUM(debit_amount), 0) as balance')
            ->value('balance');

        $totalIncome = $journals->sum('credit_amount');
        $totalExpense = $journals->sum('debit_amount');
        $closingBalance = $openingBalance + $totalIncome - $totalExpense;

        return view('admin.reports.cash-book', compact(
            'journals', 'openingBalance', 'totalIncome', 'totalExpense', 'closingBalance', 'from', 'to'
        ));
    }

    public function journalReport(Request $request)
    {
        $query = Journal::query();

        if ($request->filled('date_from')) {
            $query->whereDate('voucher_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('voucher_date', '<=', $request->date_to);
        }

        if ($request->filled('voucher_no')) {
            $query->where('voucher_no', $request->voucher_no);
        }

        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        $journals = $query->orderBy('voucher_date')->orderBy('created_at')->paginate(30);

        return view('admin.reports.journal', compact('journals'));
    }
}
