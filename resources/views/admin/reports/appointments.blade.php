@extends('admin.layouts.app')

@section('content')
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Filter Appointments</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.appointments') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Doctor</label>
                    <select name="doctor_id" class="form-select select2">
                        <option value="">All Doctors</option>
                        @foreach ($doctors ?? [] as $doctor)
                            <option value="{{ $doctor->id }}" @selected(request('doctor_id') == $doctor->id)>
                                {{ $doctor->name ?? $doctor->doctor_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="Booked" @selected(request('status') == 'Booked')>Booked</option>
                        <option value="Confirmed" @selected(request('status') == 'Confirmed')>Confirmed</option>
                        <option value="Completed" @selected(request('status') == 'Completed')>Completed</option>
                        <option value="Cancelled" @selected(request('status') == 'Cancelled')>Cancelled</option>
                        <option value="Refunded" @selected(request('status') == 'Refunded')>Refunded</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-filter"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Appointments Report</h5>
            <div>
                <button class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</button>
                <button class="btn btn-success btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
                <button class="btn btn-success btn-sm"><i class="bi bi-printer"></i> Print</button>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0" id="dataTable">
                    <thead>
                        <tr>
                            <th>Appointment No</th>
                            <th>Date</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Income Head</th>
                            <th class="text-end">Fee</th>
                            <th class="text-end">Doctor Amt</th>
                            <th class="text-end">Hospital Amt</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($appointments ?? [] as $appointment)
                            <tr>
                                <td>{{ $appointment->appointment_no ?? $appointment['appointment_no'] ?? 'N/A' }}</td>
                                <td>{{ $appointment->appointment_date ?? $appointment['appointment_date'] ?? 'N/A' }}</td>
                                <td>{{ $appointment->patient_name ?? $appointment['patient_name'] ?? 'N/A' }}</td>
                                <td>{{ $appointment->doctor_name ?? $appointment['doctor_name'] ?? 'N/A' }}</td>
                                <td>{{ $appointment->income_head ?? $appointment['income_head'] ?? 'N/A' }}</td>
                                <td class="text-end">{{ number_format($appointment->fee ?? $appointment['fee'] ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($appointment->doctor_amt ?? $appointment['doctor_amt'] ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($appointment->hospital_amt ?? $appointment['hospital_amt'] ?? 0, 2) }}</td>
                                <td>
                                    @php
                                        $status = $appointment->status ?? $appointment['status'] ?? '';
                                        $badgeClass = match($status) {
                                            'Booked' => 'warning',
                                            'Confirmed' => 'info',
                                            'Completed' => 'success',
                                            'Cancelled' => 'danger',
                                            'Refunded' => 'secondary',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badgeClass }}">{{ $status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-3">No appointments found for the selected filters</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('scripts')
    @parent
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                order: [[1, 'desc']],
                pageLength: 25,
                language: { emptyTable: 'No data available' }
            });
            $('.select2').select2({ width: '100%' });
        });
    </script>
@endpush
