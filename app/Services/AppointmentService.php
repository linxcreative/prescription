<?php

namespace App\Services;

use App\Interfaces\AppointmentRepositoryInterface;
use App\Interfaces\DoctorCalendarRepositoryInterface;
use App\Interfaces\DoctorScheduleRepositoryInterface;
use App\Interfaces\JournalRepositoryInterface;
use App\Interfaces\PatientRepositoryInterface;
use App\Models\Appointment;
use App\Models\Journal;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class AppointmentService
{
    public function __construct(
        protected AppointmentRepositoryInterface $appointmentRepository,
        protected PatientRepositoryInterface $patientRepository,
        protected DoctorScheduleRepositoryInterface $doctorScheduleRepository,
        protected DoctorCalendarRepositoryInterface $doctorCalendarRepository,
        protected JournalRepositoryInterface $journalRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->appointmentRepository->all();
    }

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->appointmentRepository->paginate($perPage);
    }

    public function find(int $id): ?Model
    {
        return $this->appointmentRepository->find($id);
    }

    public function checkAvailability(int $doctorId, string $date): bool
    {
        return $this->doctorCalendarRepository->checkAvailability($doctorId, $date);
    }

    public function checkCapacity(int $doctorId, string $date): bool
    {
        $dayOfWeek = date('l', strtotime($date));
        $maxCapacity = $this->doctorScheduleRepository->checkCapacity($doctorId, $dayOfWeek);

        if ($maxCapacity === 0) {
            return false;
        }

        $currentCount = $this->appointmentRepository->countAppointmentsByDoctorDate($doctorId, $date);

        return $currentCount < $maxCapacity;
    }

    public function checkDuplicateSlot(int $doctorId, string $date, string $time): bool
    {
        return $this->appointmentRepository->checkDuplicateSlot($doctorId, $date, $time);
    }

    public function createAppointment(array $data): Model
    {
        $data['appointment_no'] = $this->appointmentRepository->generateAppointmentNo();
        $data['status'] = Appointment::BOOKED;

        return $this->appointmentRepository->create($data);
    }

    public function confirmAppointment(int $id): ?Model
    {
        return DB::transaction(function () use ($id) {
            $appointment = $this->appointmentRepository->find($id);

            if (!$appointment || $appointment->status !== Appointment::BOOKED) {
                return null;
            }

            $this->appointmentRepository->update($id, ['status' => Appointment::CONFIRMED]);

            $appointment = $this->appointmentRepository->find($id);

            $this->postAppointmentJournals($appointment);

            return $appointment;
        });
    }

    public function completeAppointment(int $id): ?Model
    {
        $appointment = $this->appointmentRepository->find($id);

        if (!$appointment) {
            return null;
        }

        return $this->appointmentRepository->update($id, ['status' => Appointment::COMPLETED]);
    }

    public function cancelAppointment(int $id): ?Model
    {
        return DB::transaction(function () use ($id) {
            $appointment = $this->appointmentRepository->find($id);

            if (!$appointment) {
                return null;
            }

            if ($appointment->status === Appointment::CONFIRMED) {
                $journals = $this->journalRepository->getByReference('Appointment', $id);

                foreach ($journals as $journal) {
                    $this->journalRepository->create([
                        'voucher_no' => $this->journalRepository->generateVoucherNo(),
                        'voucher_date' => $appointment->appointment_date,
                        'transaction_type' => Journal::REFUND,
                        'account_head' => $journal->account_head,
                        'debit_amount' => $journal->credit_amount > 0 ? $journal->credit_amount : 0,
                        'credit_amount' => $journal->debit_amount > 0 ? $journal->debit_amount : 0,
                        'reference_type' => 'Appointment',
                        'reference_id' => $id,
                        'remarks' => 'Reversal: ' . $journal->transaction_type,
                    ]);
                }
            }

            return $this->appointmentRepository->update($id, ['status' => Appointment::CANCELLED]);
        });
    }

    public function refundAppointment(int $id): ?Model
    {
        return DB::transaction(function () use ($id) {
            $appointment = $this->appointmentRepository->find($id);

            if (!$appointment) {
                return null;
            }

            if (in_array($appointment->status, [Appointment::CONFIRMED, Appointment::COMPLETED])) {
                $journals = $this->journalRepository->getByReference('Appointment', $id);

                foreach ($journals as $journal) {
                    $this->journalRepository->create([
                        'voucher_no' => $this->journalRepository->generateVoucherNo(),
                        'voucher_date' => $appointment->appointment_date,
                        'transaction_type' => Journal::REFUND,
                        'account_head' => $journal->account_head,
                        'debit_amount' => $journal->credit_amount > 0 ? $journal->credit_amount : 0,
                        'credit_amount' => $journal->debit_amount > 0 ? $journal->debit_amount : 0,
                        'reference_type' => 'Appointment',
                        'reference_id' => $id,
                        'remarks' => 'Refund reversal: ' . $journal->transaction_type,
                    ]);
                }
            }

            return $this->appointmentRepository->update($id, ['status' => Appointment::REFUNDED]);
        });
    }

    public function getTodayAppointments(): Collection
    {
        return $this->appointmentRepository->getTodayAppointments();
    }

    public function getByDate(string $date): Collection
    {
        return $this->appointmentRepository->getAppointmentsByDate($date);
    }

    public function getByDoctor(int $doctorId, string $date): Collection
    {
        return $this->appointmentRepository->getAppointmentsByDoctor($doctorId, $date);
    }

    public function getByStatus(string $status): Collection
    {
        return $this->appointmentRepository->getAppointmentsByStatus($status);
    }

    public function getDoctorWiseCollection(string $date): Collection
    {
        return $this->appointmentRepository->getDoctorWiseCollection($date);
    }

    protected function postAppointmentJournals(Model $appointment): void
    {
        $voucherNo = $this->journalRepository->generateVoucherNo();

        $this->journalRepository->create([
            'voucher_no' => $voucherNo,
            'voucher_date' => $appointment->appointment_date,
            'transaction_type' => Journal::APPOINTMENT_INCOME,
            'account_head' => 'Cash/Bank Account',
            'debit_amount' => $appointment->total_fee,
            'credit_amount' => 0,
            'reference_type' => 'Appointment',
            'reference_id' => $appointment->id,
            'remarks' => 'Appointment income received',
        ]);

        $this->journalRepository->create([
            'voucher_no' => $voucherNo,
            'voucher_date' => $appointment->appointment_date,
            'transaction_type' => Journal::APPOINTMENT_INCOME,
            'account_head' => 'Service Income',
            'debit_amount' => 0,
            'credit_amount' => $appointment->total_fee,
            'reference_type' => 'Appointment',
            'reference_id' => $appointment->id,
            'remarks' => 'Appointment income received',
        ]);

        $this->journalRepository->create([
            'voucher_no' => $voucherNo,
            'voucher_date' => $appointment->appointment_date,
            'transaction_type' => Journal::DOCTOR_SHARE,
            'account_head' => 'Service Income',
            'debit_amount' => $appointment->doctor_amount,
            'credit_amount' => 0,
            'reference_type' => 'Appointment',
            'reference_id' => $appointment->id,
            'remarks' => 'Doctor share allocation',
        ]);

        $this->journalRepository->create([
            'voucher_no' => $voucherNo,
            'voucher_date' => $appointment->appointment_date,
            'transaction_type' => Journal::DOCTOR_SHARE,
            'account_head' => 'Doctor Payable',
            'debit_amount' => 0,
            'credit_amount' => $appointment->doctor_amount,
            'reference_type' => 'Appointment',
            'reference_id' => $appointment->id,
            'remarks' => 'Doctor share allocation',
        ]);

        $this->journalRepository->create([
            'voucher_no' => $voucherNo,
            'voucher_date' => $appointment->appointment_date,
            'transaction_type' => Journal::HOSPITAL_SHARE,
            'account_head' => 'Service Income',
            'debit_amount' => $appointment->hospital_amount,
            'credit_amount' => 0,
            'reference_type' => 'Appointment',
            'reference_id' => $appointment->id,
            'remarks' => 'Hospital share allocation',
        ]);

        $this->journalRepository->create([
            'voucher_no' => $voucherNo,
            'voucher_date' => $appointment->appointment_date,
            'transaction_type' => Journal::HOSPITAL_SHARE,
            'account_head' => 'Hospital Income',
            'debit_amount' => 0,
            'credit_amount' => $appointment->hospital_amount,
            'reference_type' => 'Appointment',
            'reference_id' => $appointment->id,
            'remarks' => 'Hospital share allocation',
        ]);
    }
}
