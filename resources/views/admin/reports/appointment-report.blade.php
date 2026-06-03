@extends('admin.layouts.app')

@section('title', 'Appointment Report')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="page-title mb-0">Appointment Report</h5>
    </div>

    <div class="card mb-4">
        <div class="card-header">Filter Appointments</div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.appointments') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="from_date" class="form-label">From Date</label>
                    <input type="date" id="from_date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="to_date" class="form-label">To Date</label>
                    <input type="date" id="to_date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="doctor_id" class="form-label">Doctor</label>
                    <select id="doctor_id" name="doctor_id" class="form-select select2">
                        <option value="">All Doctors</option>
                        @foreach ($doctors ?? [] as $doctor)
                            <option value="{{ $doctor->id }}" @selected(request('doctor_id') == $doctor->id)>
                                {{ $doctor->name ?? $doctor->doctor_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="Booked" @selected(request('status') == 'Booked')>Booked</option>
                        <option value="Confirmed" @selected(request('status') == 'Confirmed')>Confirmed</option>
                        <option value="Completed" @selected(request('status') == 'Completed')>Completed</option>
                        <option value="Cancelled" @selected(request('status') == 'Cancelled')>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Appointment Report</span>
            <small class="text-muted">
                @if (request('from_date') || request('to_date'))
                    {{ request('from_date') ?? 'Start' }} to {{ request('to_date') ?? 'End' }}
                @endif
            </small>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0" id="dataTable">
                    <thead>
                        <tr>
                            <th>SL#</th>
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
                        @forelse ($appointments ?? [] as $key => $appointment)
                            <tr>
                                <td>{{ $key + 1 }}</td>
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
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badgeClass }}">{{ $status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-3">No appointments found</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if (($appointments ?? []) && (request('from_date') || request('to_date') || request('doctor_id') || request('status')))
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="6" class="text-end">Total</td>
                                <td class="text-end">{{ number_format($totalFee ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($totalDoctorAmt ?? 0, 2) }}</td>
                                <td class="text-end">{{ number_format($totalHospitalAmt ?? 0, 2) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('scripts')
    @parent
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            var table = $('#dataTable').DataTable({
                order: [[2, 'desc']],
                pageLength: 25,
                language: { emptyTable: 'No data available' },
                dom: 'Bfrtip',
                buttons: [
                    { extend: 'copy', className: 'btn btn-sm btn-outline-secondary' },
                    { extend: 'csv', className: 'btn btn-sm btn-outline-secondary' },
                    { extend: 'excel', className: 'btn btn-sm btn-outline-secondary' },
                    { extend: 'pdf', className: 'btn btn-sm btn-outline-secondary' },
                    { extend: 'print', className: 'btn btn-sm btn-outline-secondary' }
                ]
            });
            $('.select2').select2({ width: '100%' });
        });
    </script>
@endpush
