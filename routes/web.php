<?php

use App\Http\Controllers\Admin\AccountingController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DoctorCalendarController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\DoctorScheduleController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ExpenseHeadController;
use App\Http\Controllers\Admin\IncomeHeadController;
use App\Http\Controllers\Admin\IncomeHeadDetailController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\Prescription\AdviceController;
use App\Http\Controllers\Admin\Prescription\DiagnosisController;
use App\Http\Controllers\Admin\Prescription\FollowUpController;
use App\Http\Controllers\Admin\Prescription\InvestigationController;
use App\Http\Controllers\Admin\Prescription\MedicineController;
use App\Http\Controllers\Admin\Prescription\PrescriptionController;
use App\Http\Controllers\Admin\Prescription\PrescriptionTemplateController;
use App\Http\Controllers\Admin\Prescription\ProcedureController;
use App\Http\Controllers\Admin\Prescription\ReportController as PrescriptionReportController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('doctors', DoctorController::class);
    Route::resource('doctors.schedules', DoctorScheduleController::class);
    Route::resource('doctors.calendars', DoctorCalendarController::class);

    Route::get('patients/search', [PatientController::class, 'search'])->name('patients.search');
    Route::post('patients/quick-register', [PatientController::class, 'quickRegister'])->name('patients.quick-register');
    Route::resource('patients', PatientController::class);

    Route::get('appointments/doctor-details', [AppointmentController::class, 'getDoctorDetails'])->name('appointments.doctor-details');
    Route::get('appointments/income-head-details', [AppointmentController::class, 'getIncomeHeadDetails'])->name('appointments.income-head-details');
    Route::resource('appointments', AppointmentController::class);
    Route::post('appointments/{appointment}/confirm', [AppointmentController::class, 'confirm'])->name('appointments.confirm');
    Route::post('appointments/{appointment}/complete', [AppointmentController::class, 'complete'])->name('appointments.complete');
    Route::post('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::get('appointments/recent-json', [AppointmentController::class, 'recentAppointments'])->name('appointments.recent-json');

    Route::resource('income-heads', IncomeHeadController::class);
    Route::resource('income-heads.details', IncomeHeadDetailController::class);

    Route::resource('expense-heads', ExpenseHeadController::class);
    Route::resource('expenses', ExpenseController::class);

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('appointments', [ReportController::class, 'appointmentReport'])->name('appointments');
        Route::get('patients', [ReportController::class, 'patientReport'])->name('patients');
        Route::get('income', [ReportController::class, 'incomeReport'])->name('income');
        Route::get('expense', [ReportController::class, 'expenseReport'])->name('expense');
        Route::get('doctor-earnings', [ReportController::class, 'doctorEarningReport'])->name('doctor-earnings');
        Route::get('cash-book', [ReportController::class, 'cashBook'])->name('cash-book');
        Route::get('journal', [ReportController::class, 'journalReport'])->name('journals');
    });

    Route::get('accounting/journals', [AccountingController::class, 'journalVouchers'])->name('accounting.journals');

    // Prescription Management System
    Route::prefix('prescription')->name('prescription.')->group(function () {
        // Master Modules
        Route::resource('diagnoses', DiagnosisController::class);
        Route::patch('diagnoses/{diagnosis}/toggle-status', [DiagnosisController::class, 'toggleStatus'])->name('diagnoses.toggle-status');
        Route::resource('investigations', InvestigationController::class);
        Route::patch('investigations/{investigation}/toggle-status', [InvestigationController::class, 'toggleStatus'])->name('investigations.toggle-status');
        Route::resource('procedures', ProcedureController::class);
        Route::patch('procedures/{procedure}/toggle-status', [ProcedureController::class, 'toggleStatus'])->name('procedures.toggle-status');
        Route::resource('medicines', MedicineController::class);
        Route::patch('medicines/{medicine}/toggle-status', [MedicineController::class, 'toggleStatus'])->name('medicines.toggle-status');
        Route::resource('advices', AdviceController::class);
        Route::patch('advices/{advice}/toggle-status', [AdviceController::class, 'toggleStatus'])->name('advices.toggle-status');
        Route::resource('follow-ups', FollowUpController::class);
        Route::patch('follow-ups/{follow_up}/toggle-status', [FollowUpController::class, 'toggleStatus'])->name('follow-ups.toggle-status');

        // Prescriptions
        Route::get('prescriptions/search-medicines', [PrescriptionController::class, 'searchMedicines'])->name('prescriptions.search-medicines');
        Route::get('prescriptions', [PrescriptionController::class, 'index'])->name('prescriptions.index');
        Route::get('prescriptions/create', [PrescriptionController::class, 'create'])->name('prescriptions.create');
        Route::post('prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');
        Route::get('prescriptions/{prescription}', [PrescriptionController::class, 'show'])->name('prescriptions.show');
        Route::get('prescriptions/{prescription}/edit', [PrescriptionController::class, 'edit'])->name('prescriptions.edit');
        Route::put('prescriptions/{prescription}', [PrescriptionController::class, 'update'])->name('prescriptions.update');
        Route::delete('prescriptions/{prescription}', [PrescriptionController::class, 'destroy'])->name('prescriptions.destroy');
        Route::get('prescriptions/{prescription}/print', [PrescriptionController::class, 'print'])->name('prescriptions.print');

        // Templates
        Route::post('templates/{template}/duplicate', [PrescriptionTemplateController::class, 'duplicate'])->name('templates.duplicate');
        Route::patch('templates/{template}/favorite', [PrescriptionTemplateController::class, 'toggleFavorite'])->name('templates.favorite');
        Route::resource('templates', PrescriptionTemplateController::class);

        // Reports
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('daily', [PrescriptionReportController::class, 'daily'])->name('daily');
            Route::get('doctor-wise', [PrescriptionReportController::class, 'doctorWise'])->name('doctor-wise');
            Route::get('diagnosis-stats', [PrescriptionReportController::class, 'diagnosisStats'])->name('diagnosis-stats');
            Route::get('investigation-stats', [PrescriptionReportController::class, 'investigationStats'])->name('investigation-stats');
        });
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
