@extends('admin.layouts.app')

@section('title', 'Appointment Details')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Appointment Details</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.appointments.edit', $appointment->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Appointment Summary</span>
            <span class="badge bg-{{ strtolower($appointment->status) == 'booked' ? 'warning' : (strtolower($appointment->status) == 'confirmed' ? 'info' : (strtolower($appointment->status) == 'completed' ? 'success' : (strtolower($appointment->status) == 'cancelled' ? 'danger' : 'secondary'))) }} fs-6">
                {{ $appointment->status }}
            </span>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Appointment No</small>
                    <strong class="fs-5">{{ $appointment->appointment_no }}</strong>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Date</small>
                    <strong>{{ $appointment->appointment_date ? $appointment->appointment_date->format('l, d M Y') : 'N/A' }}</strong>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Time</small>
                    <strong>{{ $appointment->appointment_time ? date('h:i A', strtotime($appointment->appointment_time)) : 'N/A' }}</strong>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Status</small>
                    @include('partials._status_badge', ['status' => $appointment->status])
                </div>
            </div>
            @if ($appointment->notes)
                <div class="mt-2 p-3 bg-light rounded">
                    <small class="text-muted d-block mb-1">Notes</small>
                    <p class="mb-0">{{ $appointment->notes }}</p>
                </div>
            @endif
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-person me-1"></i> Patient Information
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar-sm bg-primary text-white d-flex align-items-center justify-content-center rounded-circle me-3" style="width:48px;height:48px;font-size:1.25rem;">
                            {{ strtoupper(substr($appointment->patient->name ?? 'N/A', 0, 1)) }}
                        </div>
                        <div>
                            <h6 class="mb-0">{{ $appointment->patient->name ?? 'N/A' }}</h6>
                            <small class="text-muted">Patient</small>
                        </div>
                    </div>
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted" style="width: 120px;">Mobile</td>
                            <td><strong>{{ $appointment->patient->mobile ?? 'N/A' }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Age / Gender</td>
                            <td><strong>{{ $appointment->patient->age ?? 'N/A' }} / {{ $appointment->patient->gender ?? 'N/A' }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Patient Code</td>
                            <td><strong>{{ $appointment->patient->patient_code ?? 'N/A' }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Address</td>
                            <td><strong>{{ $appointment->patient->address ?? 'N/A' }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-person-badge me-1"></i> Doctor Information
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar-sm bg-info text-white d-flex align-items-center justify-content-center rounded-circle me-3" style="width:48px;height:48px;font-size:1.25rem;">
                            {{ strtoupper(substr($appointment->doctor->name ?? 'N/A', 0, 1)) }}
                        </div>
                        <div>
                            <h6 class="mb-0">{{ $appointment->doctor->name ?? 'N/A' }}</h6>
                            <small class="text-muted">{{ $appointment->doctor->specialization ?? 'Doctor' }}</small>
                        </div>
                    </div>
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted" style="width: 120px;">Degree</td>
                            <td><strong>{{ $appointment->doctor->degree ?? 'N/A' }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Mobile</td>
                            <td><strong>{{ $appointment->doctor->mobile ?? 'N/A' }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Email</td>
                            <td><strong>{{ $appointment->doctor->email ?? 'N/A' }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-cash-stack me-1"></i> Fee Details
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Income Head</small>
                    <strong>{{ $appointment->incomeHead->name ?? 'N/A' }}</strong>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Total Fee</small>
                    <h4 class="text-primary mb-0">${{ number_format($appointment->total_fee ?? 0, 2) }}</h4>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Doctor Share</small>
                    <h5 class="text-success mb-0">${{ number_format($appointment->doctor_amount ?? 0, 2) }}</h5>
                </div>
                <div class="col-md-3 mb-3">
                    <small class="text-muted d-block">Hospital Share</small>
                    <h5 class="text-info mb-0">${{ number_format($appointment->hospital_amount ?? 0, 2) }}</h5>
                </div>
            </div>
            @if ($appointment->doctor_amount > 0 || $appointment->hospital_amount > 0)
                <div class="mt-3">
                    <div class="progress" style="height: 24px;">
                        @php
                            $total = $appointment->total_fee > 0 ? $appointment->total_fee : 1;
                            $doctorPct = round(($appointment->doctor_amount / $total) * 100);
                            $hospitalPct = round(($appointment->hospital_amount / $total) * 100);
                        @endphp
                        <div class="progress-bar bg-success" style="width: {{ $doctorPct }}%;" title="Doctor: {{ $doctorPct }}%">
                            Dr. {{ $doctorPct }}%
                        </div>
                        <div class="progress-bar bg-info" style="width: {{ $hospitalPct }}%;" title="Hospital: {{ $hospitalPct }}%">
                            Hosp. {{ $hospitalPct }}%
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @php
        $journalEntries = $journalEntries ?? ($appointment->journals ?? null);
    @endphp
    @if (isset($journalEntries) && count($journalEntries) > 0)
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-journal-text me-1"></i> Journal Entries
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Voucher No</th>
                                <th>Date</th>
                                <th>Account Head</th>
                                <th>Debit</th>
                                <th>Credit</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($journalEntries as $key => $entry)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $entry->voucher_no ?? 'N/A' }}</td>
                                    <td>{{ isset($entry->voucher_date) ? $entry->voucher_date->format('d M Y') : (isset($entry->date) ? $entry->date->format('d M Y') : 'N/A') }}</td>
                                    <td>{{ $entry->account_head ?? 'N/A' }}</td>
                                    <td>${{ number_format($entry->debit_amount ?? $entry->debit ?? 0, 2) }}</td>
                                    <td>${{ number_format($entry->credit_amount ?? $entry->credit ?? 0, 2) }}</td>
                                    <td>{{ $entry->remarks ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <i class="bi bi-gear me-1"></i> Actions
        </div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                @if ($appointment->status == 'Booked')
                    <form action="{{ route('admin.appointments.confirm', $appointment->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success" onclick="return confirm('Confirm this appointment?')">
                            <i class="bi bi-check-lg"></i> Confirm Appointment
                        </button>
                    </form>
                @endif

                @if ($appointment->status == 'Confirmed')
                    <form action="{{ route('admin.appointments.complete', $appointment->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary" onclick="return confirm('Mark this appointment as completed?')">
                            <i class="bi bi-check-all"></i> Complete Appointment
                        </button>
                    </form>
                @endif

                @if (!in_array($appointment->status, ['Cancelled', 'Refunded', 'Completed']))
                    <form action="{{ route('admin.appointments.cancel', $appointment->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Cancel this appointment?')">
                            <i class="bi bi-x-lg"></i> Cancel Appointment
                        </button>
                    </form>
                @endif

                <a href="{{ route('admin.appointments.edit', $appointment->id) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit Appointment
                </a>

                @if (in_array($appointment->status, ['Confirmed', 'Completed']))
                    <a href="{{ route('admin.prescription.prescriptions.create', ['appointment_id' => $appointment->id]) }}" class="btn btn-success">
                        <i class="bi bi-file-text"></i> Create Prescription
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection
