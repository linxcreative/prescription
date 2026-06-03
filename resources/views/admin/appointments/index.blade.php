@extends('admin.layouts.app')

@section('title', 'Appointments')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Appointments</h5>
        <a href="{{ route('admin.appointments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> New Appointment
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.appointments.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="date_from" class="form-label">Date From</label>
                    <input type="date" id="date_from" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label for="date_to" class="form-label">Date To</label>
                    <input type="date" id="date_to" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3">
                    <label for="doctor_id" class="form-label">Doctor</label>
                    <select id="doctor_id" name="doctor_id" class="form-select select2">
                        <option value="">All Doctors</option>
                        @foreach ($doctors ?? [] as $doctor)
                            <option value="{{ $doctor->id }}" {{ request('doctor_id') == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="Booked" {{ request('status') == 'Booked' ? 'selected' : '' }}>Booked</option>
                        <option value="Confirmed" {{ request('status') == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                        <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="Refunded" {{ request('status') == 'Refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                </div>
                <div class="col-md-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="appointmentsTable">
                    <thead>
                        <tr>
                            <th>SL#</th>
                            <th>Appointment No</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Income Head</th>
                            <th>Fee</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($appointments as $key => $appointment)
                            <tr>
                                <td>{{ $appointments->firstItem() + $key }}</td>
                                <td>{{ $appointment->appointment_no }}</td>
                                <td>{{ $appointment->appointment_date ? $appointment->appointment_date->format('d M Y') : 'N/A' }}</td>
                                <td>{{ $appointment->appointment_time ? date('h:i A', strtotime($appointment->appointment_time)) : 'N/A' }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $appointment->patient->name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $appointment->patient->mobile ?? '' }}</small>
                                </td>
                                <td>{{ $appointment->doctor->name ?? 'N/A' }}</td>
                                <td>{{ $appointment->incomeHead->name ?? 'N/A' }}</td>
                                <td>{{ number_format($appointment->total_fee ?? 0, 2) }}</td>
                                <td>@include('partials._status_badge', ['status' => $appointment->status])</td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="{{ route('admin.appointments.show', $appointment->id) }}" class="btn btn-sm btn-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.appointments.edit', $appointment->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @if ($appointment->status == 'Booked')
                                            <form action="{{ route('admin.appointments.confirm', $appointment->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Confirm" onclick="return confirm('Confirm this appointment?')">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if ($appointment->status == 'Confirmed')
                                            <form action="{{ route('admin.appointments.complete', $appointment->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary" title="Complete" onclick="return confirm('Complete this appointment?')">
                                                    <i class="bi bi-check-all"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if (!in_array($appointment->status, ['Cancelled', 'Refunded']))
                                            <form action="{{ route('admin.appointments.cancel', $appointment->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger" title="Cancel" onclick="return confirm('Cancel this appointment?')">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if (in_array($appointment->status, ['Confirmed', 'Completed']))
                                            <a href="{{ route('admin.prescription.prescriptions.create', ['appointment_id' => $appointment->id]) }}" class="btn btn-sm btn-success" title="Create Prescription">
                                                <i class="bi bi-file-text"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">No appointments found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($appointments->hasPages())
                <div class="mt-3">
                    {{ $appointments->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            $('.select2').select2({ theme: 'bootstrap-5', width: '100%' });

            $('#appointmentsTable').DataTable({
                pageLength: 10,
                language: { emptyTable: 'No data available' },
                order: [[0, 'asc']],
                columnDefs: [{ orderable: false, targets: [9] }]
            });
        });
    </script>
@endpush
