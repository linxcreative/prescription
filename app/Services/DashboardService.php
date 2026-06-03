<?php

namespace App\Services;

use App\Interfaces\AppointmentRepositoryInterface;
use App\Interfaces\JournalRepositoryInterface;
use App\Interfaces\PatientRepositoryInterface;
use App\Models\Appointment;
use App\Models\Journal;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function __construct(
        protected AppointmentRepositoryInterface $appointmentRepository,
        protected JournalRepositoryInterface $journalRepository,
        protected PatientRepositoryInterface $patientRepository
    ) {}

    public function getDashboardData(): array
    {
        $today = Carbon::today()->toDateString();

        $todayAppointments = $this->appointmentRepository->getTodayAppointments()->count();
        $confirmedAppointments = $this->appointmentRepository->getAppointmentsByStatus(Appointment::CONFIRMED)->count();
        $pendingAppointments = $this->appointmentRepository->getAppointmentsByStatus(Appointment::BOOKED)->count();

        $todayIncome = Journal::whereDate('voucher_date', $today)
            ->whereIn('account_head', ['Service Income', 'Hospital Income'])
            ->where('credit_amount', '>', 0)
            ->sum('credit_amount');

        $todayExpense = Journal::whereDate('voucher_date', $today)
            ->where('account_head', 'like', '%Expense%')
            ->where('debit_amount', '>', 0)
            ->sum('debit_amount');

        $doctorWiseCollection = $this->appointmentRepository->getDoctorWiseCollection($today);
        $recentAppointments = $this->appointmentRepository->getAppointmentsByDate($today)->take(10);

        return [
            'todayAppointments' => $todayAppointments,
            'confirmedAppointments' => $confirmedAppointments,
            'pendingAppointments' => $pendingAppointments,
            'todayIncome' => $todayIncome,
            'todayExpense' => $todayExpense,
            'netCollection' => $todayIncome - $todayExpense,
            'doctorWiseCollection' => $doctorWiseCollection,
            'recentAppointments' => $recentAppointments,
            'todayDate' => $today,
        ];
    }
}
