@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('page-header', 'Dashboard')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card bg-white rounded-3 shadow-sm p-4 h-100 border-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-calendar-check fs-4 text-primary"></i>
                    </div>
                    <div>
                        <h2 class="mb-0 fw-bold">{{ number_format($todayAppointments) }}</h2>
                        <small class="text-muted">Today's Appointments</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-white rounded-3 shadow-sm p-4 h-100 border-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-person-check fs-4 text-success"></i>
                    </div>
                    <div>
                        <h2 class="mb-0 fw-bold">{{ number_format($confirmedAppointments) }}</h2>
                        <small class="text-muted">Confirmed Appointments</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-white rounded-3 shadow-sm p-4 h-100 border-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-clock fs-4 text-warning"></i>
                    </div>
                    <div>
                        <h2 class="mb-0 fw-bold">{{ number_format($pendingAppointments) }}</h2>
                        <small class="text-muted">Pending Appointments</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-white rounded-3 shadow-sm p-4 h-100 border-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-info bg-opacity-10 rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-cash-coin fs-4 text-info"></i>
                    </div>
                    <div>
                        <h2 class="mb-0 fw-bold">BDT {{ number_format($todayIncome, 2) }}</h2>
                        <small class="text-muted">Today's Collection</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-8">
            <div class="card border-0 rounded-3 shadow-sm h-100">
                <div class="card-header bg-white border-bottom pb-3 pt-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-graph-up me-2 text-primary"></i>Monthly Income Overview
                    </h5>
                    <small class="text-muted">Last 6 months income vs expense</small>
                </div>
                <div class="card-body">
                    <canvas id="monthlyIncomeChart" height="280"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 rounded-3 shadow-sm h-100">
                <div class="card-header bg-white border-bottom pb-3 pt-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-pie-chart me-2 text-success"></i>Today's Collection
                    </h5>
                    <small class="text-muted">Doctor vs Hospital Share</small>
                </div>
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    <canvas id="collectionBreakdownChart" height="240"></canvas>
                    <div class="d-flex justify-content-center gap-4 mt-3 w-100">
                        <div class="text-center">
                            <div class="d-flex align-items-center gap-1 justify-content-center mb-1">
                                <span class="d-inline-block rounded-circle" style="width: 10px; height: 10px; background: rgba(37, 99, 235, 0.8);"></span>
                                <small class="text-muted">Doctor</small>
                            </div>
                            <h6 class="mb-0 fw-bold">BDT {{ number_format($todayDoctorShare, 2) }}</h6>
                        </div>
                        <div class="text-center">
                            <div class="d-flex align-items-center gap-1 justify-content-center mb-1">
                                <span class="d-inline-block rounded-circle" style="width: 10px; height: 10px; background: rgba(16, 185, 129, 0.8);"></span>
                                <small class="text-muted">Hospital</small>
                            </div>
                            <h6 class="mb-0 fw-bold">BDT {{ number_format($todayHospitalShare, 2) }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 rounded-3 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom pb-3 pt-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-person-badge me-2 text-primary"></i>Doctor Wise Collection (Today)
            </h5>
            <small class="text-muted">Breakdown of today's collections by doctor</small>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Doctor Name</th>
                            <th class="text-center">Appointments</th>
                            <th class="text-end">Total Fee</th>
                            <th class="text-end">Doctor Amount</th>
                            <th class="text-end">Hospital Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($doctorCollections as $doctor)
                            <tr>
                                <td class="fw-medium">{{ $doctor->doctor_name }}</td>
                                <td class="text-center">{{ number_format($doctor->appointments_count) }}</td>
                                <td class="text-end">BDT {{ number_format($doctor->total_fee, 2) }}</td>
                                <td class="text-end">BDT {{ number_format($doctor->doctor_amount, 2) }}</td>
                                <td class="text-end">BDT {{ number_format($doctor->hospital_amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No collections recorded today.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 rounded-3 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom pb-3 pt-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-clock-history me-2 text-primary"></i>Recent Appointments
                </h5>
                <small class="text-muted">Latest 10 appointments <span class="badge bg-light text-muted ms-1" id="refreshIndicator"><i class="bi bi-arrow-repeat me-1"></i>Auto-refresh</span></small>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" id="recentAppointmentsTable" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Appointment No</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentAppointments as $appointment)
                            <tr>
                                <td class="fw-medium">{{ $appointment->appointment_no }}</td>
                                <td>{{ $appointment->patient->name ?? 'N/A' }}</td>
                                <td>{{ $appointment->doctor->name ?? 'N/A' }}</td>
                                <td>{{ $appointment->appointment_date ? $appointment->appointment_date->format('d M Y') : 'N/A' }}</td>
                                <td>{{ $appointment->appointment_time ? date('h:i A', strtotime($appointment->appointment_time)) : 'N/A' }}</td>
                                <td>
                                    @php
                                        $badgeClass = match($appointment->status) {
                                            'Booked' => 'warning',
                                            'Confirmed' => 'info',
                                            'Completed' => 'success',
                                            'Cancelled' => 'danger',
                                            'Refunded' => 'secondary',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badgeClass }}">{{ $appointment->status }}</span>
                                </td>
                                <td class="text-end">BDT {{ number_format($appointment->total_fee ?? 0, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No recent appointments.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <a href="{{ route('admin.appointments.create') }}" class="btn btn-primary d-flex align-items-center justify-content-center gap-2 w-100 py-3 shadow-sm">
                <i class="bi bi-plus-circle fs-5"></i>
                <span class="fw-medium">New Appointment</span>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.patients.create') }}" class="btn btn-success d-flex align-items-center justify-content-center gap-2 w-100 py-3 shadow-sm">
                <i class="bi bi-person-plus fs-5"></i>
                <span class="fw-medium">Register Patient</span>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.expenses.create') }}" class="btn btn-warning d-flex align-items-center justify-content-center gap-2 w-100 py-3 shadow-sm">
                <i class="bi bi-receipt fs-5"></i>
                <span class="fw-medium">Add Expense</span>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.reports.appointments') }}" class="btn btn-info text-white d-flex align-items-center justify-content-center gap-2 w-100 py-3 shadow-sm">
                <i class="bi bi-bar-chart-line fs-5"></i>
                <span class="fw-medium">View Reports</span>
            </a>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function () {
            var ctx = document.getElementById('monthlyIncomeChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [
                        @foreach ($monthlyIncome as $m)
                            '{{ $m['month'] }}',
                        @endforeach
                    ],
                    datasets: [
                        {
                            label: 'Income',
                            data: [
                                @foreach ($monthlyIncome as $m)
                                    {{ $m['income'] }},
                                @endforeach
                            ],
                            backgroundColor: 'rgba(37, 99, 235, 0.7)',
                            borderColor: 'rgba(37, 99, 235, 1)',
                            borderWidth: 1,
                            borderRadius: 4,
                            barPercentage: 0.6,
                        },
                        {
                            label: 'Expense',
                            data: [
                                @foreach ($monthlyIncome as $m)
                                    {{ $m['expense'] }},
                                @endforeach
                            ],
                            backgroundColor: 'rgba(239, 68, 68, 0.7)',
                            borderColor: 'rgba(239, 68, 68, 1)',
                            borderWidth: 1,
                            borderRadius: 4,
                            barPercentage: 0.6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 16,
                                font: { size: 12 }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return context.dataset.label + ': BDT ' + context.parsed.y.toLocaleString(undefined, {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    });
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return 'BDT ' + value.toLocaleString();
                                }
                            },
                            grid: {
                                color: 'rgba(0,0,0,0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            var ctx2 = document.getElementById('collectionBreakdownChart').getContext('2d');
            var doctorShare = {{ $todayDoctorShare }};
            var hospitalShare = {{ $todayHospitalShare }};
            var total = doctorShare + hospitalShare;

            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: ['Doctor Share', 'Hospital Share'],
                    datasets: [{
                        data: [doctorShare, hospitalShare],
                        backgroundColor: ['rgba(37, 99, 235, 0.8)', 'rgba(16, 185, 129, 0.8)'],
                        borderColor: ['rgba(37, 99, 235, 1)', 'rgba(16, 185, 129, 1)'],
                        borderWidth: 2,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    var value = context.parsed;
                                    var percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    return context.label + ': BDT ' + value.toLocaleString(undefined, {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }) + ' (' + percentage + '%)';
                                }
                            }
                        }
                    }
                }
            });

            var recentTable = $('#recentAppointmentsTable').DataTable({
                order: [[3, 'desc']],
                pageLength: 10,
                lengthChange: false,
                searching: true,
                info: true,
                language: {
                    emptyTable: 'No recent appointments found.',
                    search: '',
                    searchPlaceholder: 'Search appointments...'
                },
                dom: '<"d-flex justify-content-between align-items-center mb-2"f>t<"d-flex justify-content-between align-items-center mt-2"ip>',
            });

            setInterval(function () {
                $.ajax({
                    url: '{{ route("admin.appointments.recent-json") }}',
                    type: 'GET',
                    dataType: 'json',
                    beforeSend: function () {
                        $('#refreshIndicator').html('<i class="bi bi-arrow-repeat me-1 spinner"></i>Refreshing...');
                    },
                    success: function (data) {
                        recentTable.clear();
                        if (data.length > 0) {
                            $.each(data, function (i, row) {
                                var badgeClass = 'secondary';
                                var statusMap = {
                                    'Booked': 'warning',
                                    'Confirmed': 'info',
                                    'Completed': 'success',
                                    'Cancelled': 'danger',
                                    'Refunded': 'secondary'
                                };
                                if (statusMap[row.status]) {
                                    badgeClass = statusMap[row.status];
                                }
                                var statusBadge = '<span class="badge bg-' + badgeClass + '">' + (row.status || '') + '</span>';
                                var amount = parseFloat(row.total_fee || 0).toLocaleString(undefined, {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });
                                recentTable.row.add([
                                    row.appointment_no || 'N/A',
                                    row.patient_name || 'N/A',
                                    row.doctor_name || 'N/A',
                                    row.appointment_date || 'N/A',
                                    row.appointment_time || 'N/A',
                                    statusBadge,
                                    'BDT ' + amount
                                ]);
                            });
                        }
                        recentTable.draw();
                        $('#refreshIndicator').html('<i class="bi bi-arrow-repeat me-1"></i>Auto-refresh');
                    },
                    error: function () {
                        $('#refreshIndicator').html('<i class="bi bi-exclamation-circle me-1 text-danger"></i>Refresh failed');
                        setTimeout(function () {
                            $('#refreshIndicator').html('<i class="bi bi-arrow-repeat me-1"></i>Auto-refresh');
                        }, 3000);
                    }
                });
            }, 30000);
        });
    </script>

    <style>
        .spinner {
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        #recentAppointmentsTable_wrapper .dataTables_filter input {
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            min-width: 200px;
        }
        #recentAppointmentsTable_wrapper .dataTables_filter input:focus {
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            outline: none;
        }
        #recentAppointmentsTable_wrapper .dataTables_info {
            font-size: 0.8125rem;
            color: #64748b;
        }
        #recentAppointmentsTable_wrapper .dataTables_paginate .paginate_button {
            padding: 0.25rem 0.75rem;
            font-size: 0.8125rem;
            border-radius: 0.375rem;
        }
        #recentAppointmentsTable_wrapper .dataTables_paginate .paginate_button.current {
            background: #2563EB;
            border-color: #2563EB;
            color: #fff !important;
        }
    </style>
@endsection
