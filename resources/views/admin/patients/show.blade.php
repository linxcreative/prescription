@extends('admin.layouts.app')

@section('title', 'Patient Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="page-title mb-0">Patient Details</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.patients.edit', $patient->id) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('admin.patients.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-person-badge me-1"></i> Patient Summary
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-3">
                <small class="text-muted d-block text-uppercase fw-semibold">Patient Code</small>
                <strong class="fs-5">{{ $patient->patient_code }}</strong>
            </div>
            <div class="col-md-3 mb-3">
                <small class="text-muted d-block text-uppercase fw-semibold">Name</small>
                <strong class="fs-5">{{ $patient->name }}</strong>
            </div>
            <div class="col-md-3 mb-3">
                <small class="text-muted d-block text-uppercase fw-semibold">Mobile</small>
                <strong class="fs-5">{{ $patient->mobile }}</strong>
            </div>
            <div class="col-md-3 mb-3">
                <small class="text-muted d-block text-uppercase fw-semibold">Status</small>
                <div>
                    @if ($patient->status)
                        <span class="badge bg-success fs-6">Active</span>
                    @else
                        <span class="badge bg-danger fs-6">Inactive</span>
                    @endif
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <small class="text-muted d-block text-uppercase fw-semibold">Age</small>
                <strong>{{ $patient->age ?? 'N/A' }}</strong>
            </div>
            <div class="col-md-3 mb-3">
                <small class="text-muted d-block text-uppercase fw-semibold">Gender</small>
                <strong>{{ $patient->gender ?? 'N/A' }}</strong>
            </div>
            <div class="col-md-3 mb-3">
                <small class="text-muted d-block text-uppercase fw-semibold">Blood Group</small>
                <strong>{{ $patient->blood_group ?? 'N/A' }}</strong>
            </div>
            <div class="col-md-3 mb-3">
                <small class="text-muted d-block text-uppercase fw-semibold">Reference</small>
                <strong>{{ $patient->reference ?? 'N/A' }}</strong>
            </div>
            <div class="col-md-3 mb-3">
                <small class="text-muted d-block text-uppercase fw-semibold">Date of Birth</small>
                <strong>{{ $patient->date_of_birth ? $patient->date_of_birth->format('d M Y') : 'N/A' }}</strong>
            </div>
            <div class="col-md-3 mb-3">
                <small class="text-muted d-block text-uppercase fw-semibold">Occupation</small>
                <strong>{{ $patient->occupation ?? 'N/A' }}</strong>
            </div>
            <div class="col-12 mb-3">
                <small class="text-muted d-block text-uppercase fw-semibold">Address</small>
                <strong>{{ $patient->address ?? 'N/A' }}</strong>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-calendar-check me-1"></i> Appointment History</span>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">From Date</label>
                <input type="date" id="filterFrom" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">To Date</label>
                <input type="date" id="filterTo" class="form-control">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="button" class="btn btn-primary me-2" onclick="applyDateFilter()">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <button type="button" class="btn btn-outline-secondary" onclick="resetDateFilter()">
                    <i class="bi bi-x-circle"></i> Reset
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover" id="appointmentsTable">
                <thead>
                    <tr>
                        <th>SL#</th>
                        <th>Appointment No</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Doctor</th>
                        <th>Income Head</th>
                        <th>Fee</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($patient->appointments as $key => $appointment)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $appointment->appointment_no }}</td>
                            <td data-order="{{ $appointment->appointment_date ? $appointment->appointment_date->format('Y-m-d') : '' }}">
                                {{ $appointment->appointment_date ? $appointment->appointment_date->format('d M Y') : 'N/A' }}
                            </td>
                            <td>{{ $appointment->appointment_time ? date('h:i A', strtotime($appointment->appointment_time)) : 'N/A' }}</td>
                            <td>{{ $appointment->doctor->name ?? 'N/A' }}</td>
                            <td>{{ $appointment->incomeHead->name ?? 'N/A' }}</td>
                            <td>{{ number_format($appointment->total_fee ?? 0, 2) }}</td>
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
                            <td>
                                <a href="{{ route('admin.appointments.show', $appointment->id) }}" class="btn btn-sm btn-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-3">No appointments found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        window.appointmentsTable = $('#appointmentsTable').DataTable({
            pageLength: 10,
            language: { emptyTable: 'No appointments found' },
            order: [[2, 'desc']]
        });
    });

    function applyDateFilter() {
        var from = $('#filterFrom').val();
        var to = $('#filterTo').val();
        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
            var date = data[2];
            if (!date) return false;
            if (from && date < from) return false;
            if (to && date > to) return false;
            return true;
        });
        appointmentsTable.draw();
        $.fn.dataTable.ext.search.pop();
    }

    function resetDateFilter() {
        $('#filterFrom').val('');
        $('#filterTo').val('');
        appointmentsTable.search('').columns().search('').draw();
    }
</script>
@endpush
