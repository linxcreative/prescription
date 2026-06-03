@php
    $prescriptionCreateActive = request()->routeIs('admin.prescription.prescriptions.create', 'admin.prescription.prescriptions.store');
    $prescriptionListActive = request()->routeIs(
        'admin.prescription.prescriptions.index',
        'admin.prescription.prescriptions.show',
        'admin.prescription.prescriptions.edit',
        'admin.prescription.prescriptions.update',
        'admin.prescription.prescriptions.destroy',
        'admin.prescription.prescriptions.print'
    );
    $prescriptionsMenuOpen = $prescriptionCreateActive
        || $prescriptionListActive
        || request()->is('admin/prescription/prescriptions', 'admin/prescription/prescriptions/*');

    $appointmentCreateActive = request()->routeIs('admin.appointments.create', 'admin.appointments.store');
    $appointmentListActive = request()->routeIs(
        'admin.appointments.index',
        'admin.appointments.show',
        'admin.appointments.edit',
        'admin.appointments.update',
        'admin.appointments.destroy',
        'admin.appointments.confirm',
        'admin.appointments.complete',
        'admin.appointments.cancel'
    );
    $appointmentsMenuOpen = $appointmentCreateActive
        || $appointmentListActive
        || request()->is('admin/appointments', 'admin/appointments/*');
@endphp

<nav id="sidebar-wrapper">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        <i class="bi bi-eyedropper"></i>
        <span>Eye Hospital</span>
    </a>

    <div class="sidebar-divider"></div>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span class="menu-text">Dashboard</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-divider"></div>
    <div class="sidebar-heading">Prescription</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <button class="nav-link {{ $prescriptionsMenuOpen ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#prescriptionsMenu" aria-expanded="{{ $prescriptionsMenuOpen ? 'true' : 'false' }}" aria-controls="prescriptionsMenu" type="button">
                <i class="bi bi-file-text"></i>
                <span class="menu-text">Prescriptions</span>
                <i class="bi bi-chevron-right menu-arrow"></i>
            </button>
            <div class="collapse sub-menu {{ $prescriptionsMenuOpen ? 'show' : '' }}" id="prescriptionsMenu">
                <a href="{{ route('admin.prescription.prescriptions.index') }}" class="nav-link {{ $prescriptionListActive ? 'active' : '' }}">
                    <i class="bi bi-list-ul"></i>
                    <span class="menu-text">All Prescriptions</span>
                </a>
                <a href="{{ route('admin.prescription.prescriptions.create') }}" class="nav-link {{ $prescriptionCreateActive ? 'active' : '' }}">
                    <i class="bi bi-plus-circle"></i>
                    <span class="menu-text">New Prescription</span>
                </a>
            </div>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.prescription.templates.index') }}" class="nav-link {{ request()->routeIs('admin.prescription.templates.*') ? 'active' : '' }}">
                <i class="bi bi-files"></i>
                <span class="menu-text">Templates</span>
            </a>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ request()->routeIs('admin.prescription.diagnoses.*') || request()->routeIs('admin.prescription.investigations.*') || request()->routeIs('admin.prescription.procedures.*') || request()->routeIs('admin.prescription.medicines.*') || request()->routeIs('admin.prescription.advices.*') || request()->routeIs('admin.prescription.follow-ups.*') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#mastersMenu" aria-expanded="{{ request()->routeIs('admin.prescription.diagnoses.*') || request()->routeIs('admin.prescription.investigations.*') || request()->routeIs('admin.prescription.procedures.*') || request()->routeIs('admin.prescription.medicines.*') || request()->routeIs('admin.prescription.advices.*') || request()->routeIs('admin.prescription.follow-ups.*') ? 'true' : 'false' }}" type="button">
                <i class="bi bi-database"></i>
                <span class="menu-text">Masters</span>
                <i class="bi bi-chevron-right menu-arrow"></i>
            </button>
            <div class="collapse sub-menu {{ request()->routeIs('admin.prescription.diagnoses.*') || request()->routeIs('admin.prescription.investigations.*') || request()->routeIs('admin.prescription.procedures.*') || request()->routeIs('admin.prescription.medicines.*') || request()->routeIs('admin.prescription.advices.*') || request()->routeIs('admin.prescription.follow-ups.*') ? 'show' : '' }}" id="mastersMenu">
                <a href="{{ route('admin.prescription.diagnoses.index') }}" class="nav-link {{ request()->routeIs('admin.prescription.diagnoses.*') ? 'active' : '' }}">
                    <i class="bi bi-bookmark-check"></i>
                    <span class="menu-text">Diagnoses</span>
                </a>
                <a href="{{ route('admin.prescription.investigations.index') }}" class="nav-link {{ request()->routeIs('admin.prescription.investigations.*') ? 'active' : '' }}">
                    <i class="bi bi-search"></i>
                    <span class="menu-text">Investigations</span>
                </a>
                <a href="{{ route('admin.prescription.procedures.index') }}" class="nav-link {{ request()->routeIs('admin.prescription.procedures.*') ? 'active' : '' }}">
                    <i class="bi bi-activity"></i>
                    <span class="menu-text">Procedures</span>
                </a>
                <a href="{{ route('admin.prescription.medicines.index') }}" class="nav-link {{ request()->routeIs('admin.prescription.medicines.*') ? 'active' : '' }}">
                    <i class="bi bi-capsule"></i>
                    <span class="menu-text">Medicines</span>
                </a>
                <a href="{{ route('admin.prescription.advices.index') }}" class="nav-link {{ request()->routeIs('admin.prescription.advices.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-dots"></i>
                    <span class="menu-text">Advices</span>
                </a>
                <a href="{{ route('admin.prescription.follow-ups.index') }}" class="nav-link {{ request()->routeIs('admin.prescription.follow-ups.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-plus"></i>
                    <span class="menu-text">Follow Ups</span>
                </a>
            </div>
        </li>
    </ul>

    <div class="sidebar-divider"></div>
    <div class="sidebar-heading">Management</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <button class="nav-link {{ $appointmentsMenuOpen ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#appointmentsMenu" aria-expanded="{{ $appointmentsMenuOpen ? 'true' : 'false' }}" aria-controls="appointmentsMenu" type="button">
                <i class="bi bi-calendar-check"></i>
                <span class="menu-text">Appointments</span>
                <i class="bi bi-chevron-right menu-arrow"></i>
            </button>
            <div class="collapse sub-menu {{ $appointmentsMenuOpen ? 'show' : '' }}" id="appointmentsMenu">
                <a href="{{ route('admin.appointments.index') }}" class="nav-link {{ $appointmentListActive ? 'active' : '' }}">
                    <i class="bi bi-list-ul"></i>
                    <span class="menu-text">All Appointments</span>
                </a>
                <a href="{{ route('admin.appointments.create') }}" class="nav-link {{ $appointmentCreateActive ? 'active' : '' }}">
                    <i class="bi bi-plus-circle"></i>
                    <span class="menu-text">New Appointment</span>
                </a>
            </div>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.patients.index') }}" class="nav-link {{ request()->routeIs('admin.patients.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span class="menu-text">Patients</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.doctors.index') }}" class="nav-link {{ request()->routeIs('admin.doctors.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i>
                <span class="menu-text">Doctors</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-divider"></div>
    <div class="sidebar-heading">Finance</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="{{ route('admin.income-heads.index') }}" class="nav-link {{ request()->routeIs('admin.income-heads.*') ? 'active' : '' }}">
                <i class="bi bi-cash-stack"></i>
                <span class="menu-text">Income Heads</span>
            </a>
        </li>

        <li class="nav-item">
            <button class="nav-link {{ request()->routeIs('admin.expense-heads.*') || request()->routeIs('admin.expenses.*') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#expensesMenu" aria-expanded="{{ request()->routeIs('admin.expense-heads.*') || request()->routeIs('admin.expenses.*') ? 'true' : 'false' }}" type="button">
                <i class="bi bi-cash"></i>
                <span class="menu-text">Expenses</span>
                <i class="bi bi-chevron-right menu-arrow"></i>
            </button>
            <div class="collapse sub-menu {{ request()->routeIs('admin.expense-heads.*') || request()->routeIs('admin.expenses.*') ? 'show' : '' }}" id="expensesMenu">
                <a href="{{ route('admin.expense-heads.index') }}" class="nav-link {{ request()->routeIs('admin.expense-heads.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    <span class="menu-text">Expense Heads</span>
                </a>
                <a href="{{ route('admin.expenses.index') }}" class="nav-link {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>
                    <span class="menu-text">Expenses</span>
                </a>
            </div>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.accounting.journals') }}" class="nav-link {{ request()->routeIs('admin.accounting.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                <span class="menu-text">Journal Entries</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-divider"></div>
    <div class="sidebar-heading">Reports</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <button class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" data-bs-toggle="collapse" data-bs-target="#reportsMenu" aria-expanded="{{ request()->routeIs('admin.reports.*') ? 'true' : 'false' }}" type="button">
                <i class="bi bi-graph-up"></i>
                <span class="menu-text">Reports</span>
                <i class="bi bi-chevron-right menu-arrow"></i>
            </button>
            <div class="collapse sub-menu {{ request()->routeIs('admin.reports.*') ? 'show' : '' }}" id="reportsMenu">
                <a href="{{ route('admin.reports.appointments') }}" class="nav-link {{ request()->routeIs('admin.reports.appointments') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i>
                    <span class="menu-text">Appointments</span>
                </a>
                <a href="{{ route('admin.reports.patients') }}" class="nav-link {{ request()->routeIs('admin.reports.patients') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span class="menu-text">Patients</span>
                </a>
                <a href="{{ route('admin.reports.income') }}" class="nav-link {{ request()->routeIs('admin.reports.income') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack"></i>
                    <span class="menu-text">Income</span>
                </a>
                <a href="{{ route('admin.reports.expense') }}" class="nav-link {{ request()->routeIs('admin.reports.expense') ? 'active' : '' }}">
                    <i class="bi bi-cash"></i>
                    <span class="menu-text">Expense</span>
                </a>
                <a href="{{ route('admin.reports.doctor-earnings') }}" class="nav-link {{ request()->routeIs('admin.reports.doctor-earnings') ? 'active' : '' }}">
                    <i class="bi bi-person-badge"></i>
                    <span class="menu-text">Doctor Earnings</span>
                </a>
                <a href="{{ route('admin.reports.cash-book') }}" class="nav-link {{ request()->routeIs('admin.reports.cash-book') ? 'active' : '' }}">
                    <i class="bi bi-book"></i>
                    <span class="menu-text">Cash Book</span>
                </a>
                <a href="{{ route('admin.reports.journals') }}" class="nav-link {{ request()->routeIs('admin.reports.journals') ? 'active' : '' }}">
                    <i class="bi bi-journal"></i>
                    <span class="menu-text">Journal Report</span>
                </a>
            </div>
        </li>
    </ul>
</nav>
