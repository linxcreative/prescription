<?php

namespace App\Providers;

use App\Interfaces\AppointmentRepositoryInterface;
use App\Interfaces\DoctorCalendarRepositoryInterface;
use App\Interfaces\DoctorRepositoryInterface;
use App\Interfaces\DoctorScheduleRepositoryInterface;
use App\Interfaces\ExpenseHeadRepositoryInterface;
use App\Interfaces\ExpenseRepositoryInterface;
use App\Interfaces\IncomeHeadDetailRepositoryInterface;
use App\Interfaces\IncomeHeadRepositoryInterface;
use App\Interfaces\JournalRepositoryInterface;
use App\Interfaces\PatientRepositoryInterface;
use App\Repositories\AppointmentRepository;
use App\Repositories\DoctorCalendarRepository;
use App\Repositories\DoctorRepository;
use App\Repositories\DoctorScheduleRepository;
use App\Repositories\ExpenseHeadRepository;
use App\Repositories\ExpenseRepository;
use App\Repositories\IncomeHeadDetailRepository;
use App\Repositories\IncomeHeadRepository;
use App\Repositories\JournalRepository;
use App\Repositories\PatientRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DoctorRepositoryInterface::class, DoctorRepository::class);
        $this->app->bind(DoctorScheduleRepositoryInterface::class, DoctorScheduleRepository::class);
        $this->app->bind(DoctorCalendarRepositoryInterface::class, DoctorCalendarRepository::class);
        $this->app->bind(PatientRepositoryInterface::class, PatientRepository::class);
        $this->app->bind(IncomeHeadRepositoryInterface::class, IncomeHeadRepository::class);
        $this->app->bind(IncomeHeadDetailRepositoryInterface::class, IncomeHeadDetailRepository::class);
        $this->app->bind(ExpenseHeadRepositoryInterface::class, ExpenseHeadRepository::class);
        $this->app->bind(AppointmentRepositoryInterface::class, AppointmentRepository::class);
        $this->app->bind(ExpenseRepositoryInterface::class, ExpenseRepository::class);
        $this->app->bind(JournalRepositoryInterface::class, JournalRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
